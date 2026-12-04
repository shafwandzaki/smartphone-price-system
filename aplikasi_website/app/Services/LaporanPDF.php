<?php

namespace App\Services;

use App\Models\Prediksi;
use App\Models\PrediksiFoto;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Storage;

/** Membuat laporan valuasi PDF dari satu prediksi yang sudah selesai. */
class LaporanPdf
{
    private const SISI = ['front' => 'Layar depan', 'back' => 'Bagian belakang', 'other' => 'Lainnya'];
    private const MAKS_FOTO = 3;

    /** Mengembalikan isi file PDF (biner). */
    public function buat(Prediksi $prediksi): string
    {
        $prediksi->loadMissing('foto');

        $html = view('prediksi.pdf', [
            'p' => $prediksi,
            'foto' => $this->fotoLaporan($prediksi),
            'aturan' => $this->aturanTerbaca($prediksi),
            'rp' => fn ($v) => $v === null ? '-' : 'Rp' . number_format($v, 0, ',', '.'),
            'tanggal' => $prediksi->created_at->format('d/m/Y H:i'),
        ])->render();

        $opsi = new Options();
        $opsi->set('defaultFont', 'DejaVu Sans');
        $opsi->set('isRemoteEnabled', false);   // jangan pernah mengambil sumber dari internet
        $opsi->set('isPhpEnabled', false);

        $dompdf = new Dompdf($opsi);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    /** Foto layar depan yang dinilai CNN (maksimal 3), lengkap dengan skornya. */
    private function fotoLaporan(Prediksi $p): array
    {
        return $p->foto->where('side', 'front')->sortBy('upload_order')->take(self::MAKS_FOTO)->values()
            ->map(fn (PrediksiFoto $f, int $i) => [
                'label' => 'Foto ' . ($i + 1) . ' · ' . self::SISI[$f->side],
                'skor' => $f->condition_score !== null ? number_format((float) $f->condition_score, 2, ',', '.') : '-',
                'gambar' => $this->thumbnail($f),
            ])->all();
    }

    /** Aturan fuzzy dalam kalimat yang mudah dibaca. */
    private function aturanTerbaca(Prediksi $p): array
    {
        $pisah = fn (string $s) => preg_replace('/(?<!^)([A-Z])/', ' $1', $s);
        $hasil = [];

        foreach ($p->active_rules ?? [] as $r) {
            if (preg_match('/kondisi=(\w+) AND harga=(\w+) THEN rasio=(\w+)/', $r['aturan'] ?? '', $m)) {
                $hasil[] = [
                    'teks' => 'Kondisi ' . $pisah($m[1]) . ' dan harga ' . $pisah($m[2]) . ' → rasio ' . $pisah($m[3]),
                    'kuat' => (int) round(($r['kekuatan'] ?? 0) * 100),
                ];
            }
        }

        return $hasil;
    }

    /** Pratinjau foto ukuran kecil sebagai data URI (menjaga ukuran PDF tetap ringan). Null jika GD tidak tersedia. */
    private function thumbnail(PrediksiFoto $f, int $lebar = 520): ?string
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }
        $isi = Storage::disk('local')->get($f->path);
        $gambar = $isi ? @imagecreatefromstring($isi) : false;
        if (! $gambar) {
            return null;
        }

        // Koreksi orientasi EXIF (foto dari kamera ponsel sering tersimpan miring)
        if ($f->mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $s = fopen('php://memory', 'r+');
            fwrite($s, $isi);
            rewind($s);
            $exif = @exif_read_data($s);
            fclose($s);
            $sudut = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
            if ($sudut) {
                $putar = imagerotate($gambar, $sudut, 0);
                if ($putar) {
                    $gambar = $putar;
                }
            }
        }

        if (imagesx($gambar) > $lebar) {
            $kecil = imagescale($gambar, $lebar);
            if ($kecil) {
                $gambar = $kecil;
            }
        }

        ob_start();
        imagejpeg($gambar, null, 80);
        $jpg = ob_get_clean();

        return 'data:image/jpeg;base64,' . base64_encode($jpg);
    }
}