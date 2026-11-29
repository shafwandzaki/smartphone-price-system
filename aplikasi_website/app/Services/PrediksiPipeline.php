<?php

namespace App\Services;

use App\Models\ApiCallLog;
use App\Models\Prediksi;
use App\Services\Ai\AiServiceException;
use App\Services\Ai\CnnClient;
use App\Services\Ai\FuzzyClient;
use App\Services\Ai\RandomForestClient;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/**
 * Menjalankan alur: Random Forest (harga pasar) -> CNN (kondisi foto layar depan) -> Fuzzy (harga rekomendasi),
 * mencatat tiap panggilan ke api_call_logs, dan menyimpan hasilnya ke tabel prediksi.
 */
class PrediksiPipeline
{
    private const LABEL = ['rf' => 'Random Forest', 'cnn' => 'CNN', 'fuzzy' => 'Fuzzy Mamdani'];

    public function __construct(
        private readonly RandomForestClient $rf,
        private readonly CnnClient $cnn,
        private readonly FuzzyClient $fuzzy,
    ) {
    }

    /** Selalu mengembalikan prediksi dengan status completed atau failed; tidak melempar error layanan AI. */
    public function jalankan(Prediksi $prediksi): Prediksi
    {
        $mulai = hrtime(true);

        try {
            $hasil = $this->proses($prediksi);
            $prediksi->update($hasil + [
                'status' => 'completed',
                'error_message' => null,
                'duration_ms' => $this->ms($mulai),
            ]);
        } catch (AiServiceException $e) {
            $prediksi->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'duration_ms' => $this->ms($mulai),
            ]);
        } catch (Throwable $e) {
            report($e);
            $prediksi->update([
                'status' => 'failed',
                'error_message' => 'Terjadi kesalahan tak terduga saat memproses. Silakan coba lagi.',
                'duration_ms' => $this->ms($mulai),
            ]);
        }

        return $prediksi->refresh();
    }

    private function proses(Prediksi $prediksi): array
    {
        // 1) Random Forest: estimasi harga pasar dari spesifikasi
        $spec = $this->spesifikasi($prediksi);
        $rf = $this->panggil($prediksi, 'rf', $spec, fn () => $this->rf->predict($spec));

        // 2) CNN: hanya foto layar depan yang dinilai; skor keseluruhan = skor terburuk
        $foto = $prediksi->foto->where('side', 'front')->sortBy('upload_order')->values();
        if ($foto->isEmpty()) {
            throw new RuntimeException('Tidak ada foto layar depan untuk dinilai.');
        }
        $berkas = $foto->map(function ($f) {
            $isi = Storage::disk('local')->get($f->path);
            if ($isi === null) {
                throw new RuntimeException("File foto tidak ditemukan: {$f->path}");
            }

            return [
                'name' => 'foto-' . $f->id . '.' . pathinfo($f->path, PATHINFO_EXTENSION),
                'contents' => $isi,
                'mime' => $f->mime,
            ];
        })->all();

        $cnn = $this->panggil(
            $prediksi,
            'cnn',
            ['jumlah_foto' => count($berkas), 'nama_file' => array_column($berkas, 'name')],   // tanpa isi gambar
            fn () => $this->cnn->predictImages($berkas),
        );

        foreach ($cnn['detail_per_foto'] ?? [] as $detail) {       // "index" = urutan foto yang dikirim
            $f = $foto[$detail['index']] ?? null;
            $f?->update([
                'condition_score' => $detail['skor_kondisi'],
                'cnn_probabilities' => $detail['probabilitas'] ?? null,
                'used_in_score' => true,
            ]);
        }

        // 3) Fuzzy: harga rekomendasi dari estimasi pasar dan skor kondisi
        $rentang = $rf['rentang_estimasi'] ?? null;
        $fz = $this->panggil(
            $prediksi,
            'fuzzy',
            ['estimasi_harga_pasar' => $rf['estimasi_harga_pasar'], 'skor_kondisi' => $cnn['skor_kondisi'], 'rentang_estimasi' => $rentang],
            fn () => $this->fuzzy->recommend($rf['estimasi_harga_pasar'], $cnn['skor_kondisi'], $rentang),
        );

        return [
            'market_price' => (int) round($rf['estimasi_harga_pasar']),
            'market_price_min' => isset($rentang['bawah']) ? (int) round($rentang['bawah']) : null,
            'market_price_max' => isset($rentang['atas']) ? (int) round($rentang['atas']) : null,
            'condition_score' => $cnn['skor_kondisi'],
            'condition_category' => $cnn['kategori_kualitas'] ?? null,
            'detected_damage' => $cnn['kerusakan_terdeteksi'] ?? [],
            'fuzzy_ratio' => $fz['faktor_harga_persen'] ?? null,
            'recommended_price' => (int) $fz['harga_rekomendasi'],
            'recommended_price_min' => $fz['rentang_rekomendasi']['bawah'] ?? null,
            'recommended_price_max' => $fz['rentang_rekomendasi']['atas'] ?? null,
            'active_rules' => $fz['aturan_aktif'] ?? [],
            'warnings' => $this->gabungPeringatan(['RF' => $rf, 'CNN' => $cnn, 'Fuzzy' => $fz]),
            'rf_version' => $rf['model_version'] ?? null,
            'cnn_version' => $cnn['model_version'] ?? null,
            'fuzzy_version' => $fz['model_version'] ?? null,
        ];
    }

    /** Spesifikasi dalam format yang diterima API Random Forest. */
    private function spesifikasi(Prediksi $p): array
    {
        $spec = [
            'brand' => $p->brand,
            'model' => $p->model,
            'storage' => $p->storage_gb,
            'service_life' => $p->service_life_months,
            'garansi' => $p->has_warranty ? 'Ya' : 'Tidak',
            'completeness' => $p->has_box ? 'Ya' : 'Tidak',
            'accessories' => $p->has_accessories ? 'Ya' : 'Tidak',
        ];
        if ($p->battery_health !== null) {
            $spec['battery_health'] = $p->battery_health;
        }

        return $spec;
    }

    /** Menjalankan satu panggilan AI, mencatat durasi dan hasilnya ke api_call_logs. */
    private function panggil(Prediksi $prediksi, string $service, array $request, callable $call): array
    {
        $mulai = hrtime(true);

        try {
            $response = $call();
        } catch (AiServiceException $e) {
            $this->catat($prediksi, $service, false, $e->status, $mulai, $request, null, $e->getMessage());

            throw new AiServiceException('[' . self::LABEL[$service] . '] ' . $e->getMessage(), $service, $e->status, $e);
        }

        $this->catat($prediksi, $service, true, 200, $mulai, $request, $response, null);

        return $response;
    }

    private function catat(Prediksi $prediksi, string $service, bool $sukses, ?int $status, int $mulai, array $request, ?array $response, ?string $error): void
    {
        ApiCallLog::create([
            'prediksi_id' => $prediksi->id,
            'service' => $service,
            'success' => $sukses,
            'status_code' => $status,
            'duration_ms' => $this->ms($mulai),
            'request_payload' => $request,
            'response_payload' => $response,
            'error' => $error,
        ]);
    }

    /** @param array<string, array> $hasil label => respons layanan */
    private function gabungPeringatan(array $hasil): array
    {
        $semua = [];
        foreach ($hasil as $label => $respons) {
            foreach ($respons['peringatan'] ?? [] as $pesan) {
                $semua[] = "[{$label}] {$pesan}";
            }
        }

        return $semua;
    }

    private function ms(int $mulai): int
    {
        return (int) round((hrtime(true) - $mulai) / 1_000_000);
    }
}