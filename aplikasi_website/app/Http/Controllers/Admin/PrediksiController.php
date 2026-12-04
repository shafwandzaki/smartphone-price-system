<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prediksi;
use App\Models\PrediksiFoto;
use App\Services\PrediksiPipeline;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Riwayat prediksi untuk admin: daftar, detail, lihat foto, proses ulang, dan hapus. */
class PrediksiController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'status' => ['nullable', Rule::in(['completed', 'failed', 'processing'])],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $prediksi = Prediksi::query()
            ->withCount('foto')
            ->when($filter['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filter['q'] ?? null, fn ($q, $kata) => $q->where(
                fn ($w) => $w->where('brand', 'like', "%{$kata}%")->orWhere('model', 'like', "%{$kata}%")
            ))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.prediksi.index', ['prediksi' => $prediksi, 'filter' => $filter]);
    }

    public function show(Prediksi $prediksi): View
    {
        $prediksi->load([
            'foto' => fn ($q) => $q->orderBy('upload_order'),
            'apiLogs' => fn ($q) => $q->orderBy('id'),
        ]);

        return view('admin.prediksi.show', ['p' => $prediksi]);
    }

    /** Menampilkan foto dari penyimpanan privat (hanya untuk admin yang login). */
    public function foto(Prediksi $prediksi, PrediksiFoto $foto): StreamedResponse
    {
        abort_unless($foto->prediksi_id === $prediksi->id, 404);
        abort_unless(Storage::disk('local')->exists($foto->path), 404);

        return Storage::disk('local')->response($foto->path, null, ['Cache-Control' => 'private, max-age=3600']);
    }


    /** Menjalankan ulang pipeline (berguna setelah model diperbarui atau layanan sempat mati). */
    public function ulang(Prediksi $prediksi, PrediksiPipeline $pipeline): RedirectResponse
    {
        $hasil = $pipeline->jalankan($prediksi);

        return redirect()->route('admin.prediksi.show', $hasil)
            ->with('status', 'Prediksi diproses ulang. Status sekarang: ' . $hasil->status . '.');
    }

    /** Menghapus prediksi beserta foto di disk (baris foto dan log ikut terhapus lewat cascade). */
    public function destroy(Prediksi $prediksi): RedirectResponse
    {
        Storage::disk('local')->deleteDirectory('prediksi-foto/' . $prediksi->uuid);
        $prediksi->delete();

        return redirect()->route('admin.prediksi.index')->with('status', 'Prediksi dan fotonya telah dihapus.');
    }
}