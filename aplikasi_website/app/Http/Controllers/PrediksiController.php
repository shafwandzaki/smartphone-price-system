<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePredictionRequest;
use App\Models\Prediksi;
use App\Services\PrediksiPipeline;
use App\Services\LaporanPdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Response;

class PrediksiController extends Controller
{
    public function create(): View
    {
        return view('prediksi.prediksi');
    }

    public function store(StorePredictionRequest $request, PrediksiPipeline $pipeline): RedirectResponse
    {
        $data = $request->validated();
        $spec = $request->resolvedSpec();
        $sides = array_values($data['sides']);

        $prediksi = DB::transaction(function () use ($request, $data, $spec, $sides) {
            $prediksi = Prediksi::create([
                'session_id' => $request->session()->getId(),
                'brand' => $spec['brand'],                     // nama kanonis dari katalog
                'model' => $spec['model'],
                'storage_gb' => $spec['storage'],
                'ram_gb' => $spec['ram'] ?? 0,                 // dari katalog, bukan dari form
                'service_life_months' => $data['service_life_months'],
                'battery_health' => $data['battery_health'] ?? null,
                'has_warranty' => $data['has_warranty'] === 'ya',
                'has_box' => $data['has_box'] === 'ya',
                'has_accessories' => $data['has_accessories'] === 'ya',
            ]);

            foreach (array_values($request->file('photos')) as $i => $file) {
                $path = $file->storeAs(
                    'prediksi-foto/' . $prediksi->uuid,
                    Str::uuid() . '.' . $file->extension(),
                    'local',                                   // privat: storage/app/private
                );

                $prediksi->foto()->create([
                    'upload_order' => $i,
                    'side' => $sides[$i],
                    'path' => $path,
                    'original_name' => Str::limit($file->getClientOriginalName(), 240, ''),
                    'mime' => $file->getMimeType() ?? 'image/jpeg',
                    'size_bytes' => $file->getSize(),
                    'delete_after' => now()->addDays(30),
                ]);
            }

            return $prediksi;
        });

        $pipeline->jalankan($prediksi);   // RF -> CNN -> Fuzzy; hasil dan status tersimpan di $prediksi

        return redirect()->route('prediksi.show', $prediksi);
    }

    public function show(Prediksi $prediksi): View
    {
        return view('prediksi.hasil', ['prediksi' => $prediksi->load('foto')]);
    }

    /** Memproses ulang prediksi yang gagal (foto sudah tersimpan, tidak perlu diunggah lagi). */
    public function ulang(Prediksi $prediksi, PrediksiPipeline $pipeline): RedirectResponse
    {
        abort_unless($prediksi->status === 'failed', 404);

        $pipeline->jalankan($prediksi);

        return redirect()->route('prediksi.show', $prediksi);
    }

    public function pdf(Prediksi $prediksi, LaporanPdf $laporan): Response
    {
        abort_unless($prediksi->status === 'completed', 404);

        $nama = 'laporan-valuasi-' . Str::slug($prediksi->brand . ' ' . $prediksi->model) . '-' . substr($prediksi->uuid, 0, 8) . '.pdf';

        return response($laporan->buat($prediksi), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $nama . '"',
        ]);
    }
}