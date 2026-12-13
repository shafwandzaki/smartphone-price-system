<?php

namespace App\Services;

use App\Models\CaraKerja;
use App\Models\Faq;
use App\Models\Fitur;
use App\Models\Merek;
use App\Models\Misi;
use App\Models\Pendiri;
use App\Models\PengaturanSitus;
use App\Models\Prediksi;
use App\Models\Statistik;
use App\Services\Ai\AiServiceException;
use App\Services\Ai\RandomForestClient;
use Illuminate\Support\Facades\Cache;

/**
 * Membaca konten situs yang dikelola lewat CMS, lengkap dengan nilai bawaan dan cache.
 * Bentuk data keluarannya sama dengan array di config/resale.php versi awal, jadi komponen publik tidak perlu diubah banyak.
 */
class SiteContent
{
    /** Teks bawaan: dipakai bila belum ada nilai tersimpan. */
    public const DEFAULT_TEKS = [
        'beranda' => [
            'hero_badge' => 'Didukung Random Forest, CNN & Fuzzy Mamdani',
            'hero_title' => 'Prediksi Harga Smartphone Bekas',
            'hero_highlight' => 'Lebih Cerdas & Akurat',
            'hero_text' => 'Ketahui estimasi nilai jual smartphone Anda secara objektif berdasarkan data tren pasar dan analisis kecerdasan visual kondisi fisik perangkat.',
            'hero_button' => 'Mulai Prediksi',
            'cta_title' => 'Cek Harga HP Kamu Sekarang',
            'cta_button' => 'Mulai Prediksi',
        ],
        'tentang' => [
            'hero_title' => 'Menstandarkan Nilai Wajar',
            'hero_highlight' => 'Smartphone Bekas',
            'hero_text' => 'Resale adalah platform penaksir harga smartphone bekas berbasis kecerdasan buatan terpadu. Kami hadir untuk mengatasi masalah disparitas harga, ketidakpastian kondisi fisik, serta proses negosiasi yang tidak transparan di pasar gadget seken di Indonesia.',
            'story_title' => 'Lahir dari Obrolan Santai di Kelas',
            'story_text' => 'Bermula dari pengalaman kesulitan menentukan harga wajar saat menjual smartphone bekas secara online, antara takut kemurahan atau justru tak kunjung laku karena kemahalan. Tim kami yang terdiri dari praktisi data science dan antusias teknologi gadget berinisiatif merancang algoritma prediktif cerdas yang menggabungkan analitik harga pasar dengan inspeksi visual digital.',
            'story_image' => null,      // path foto "Kisah Kami" di disk public (diunggah lewat admin)
            'vision_title' => 'Menjadi Standar Prediksi Harga Smartphone Bekas di Indonesia',
            'vision_text' => 'Menjadi standar rujukan untuk prediksi harga berbagai merek dan model smartphone bekas yang paling transparan, objektif, dan tepercaya di Indonesia.',
        ],
    ];

    private const KUNCI = 'site.content';
    private const SUMBER_OTOMATIS = ['catalog_models', 'dataset_rows', 'avg_duration'];

    public function __construct(private readonly RandomForestClient $rf)
    {
    }

    /** Dipanggil setiap kali admin menyimpan perubahan, agar situs langsung menampilkan data terbaru. */
    public static function lupakan(): void
    {
        Cache::forget(self::KUNCI);
        Cache::forget('site.rf-mati');
        foreach (self::SUMBER_OTOMATIS as $sumber) {
            Cache::forget("site.auto.{$sumber}");
        }
    }

    /** Teks satu bagian: nilai tersimpan, atau bawaan jika kosong. */
    public function teks(string $section): array
    {
        $tersimpan = array_filter($this->muat()['teks'][$section] ?? [], fn ($v) => $v !== null && $v !== '');

        return array_merge(self::DEFAULT_TEKS[$section] ?? [], $tersimpan);
    }

    /** @return array<int, array{icon: string, value: string, label: string}> */
    public function statistik(): array
    {
        return array_map(fn (array $r) => [
            'icon' => $r['icon'],
            'value' => $r['value_source'] === 'manual' ? ($r['manual_value'] ?: '—') : $this->nilaiOtomatis($r['value_source']),
            'label' => $r['label'],
        ], $this->muat()['statistik']);
    }

    /** @return array<int, array{icon: string, no: string, title: string, text: string}> */
    public function caraKerja(): array
    {
        return array_map(fn (array $r, int $i) => [
            'icon' => $r['icon'], 'no' => self::nomor($i), 'title' => $r['title'], 'text' => $r['description'],
        ], $this->muat()['cara_kerja'], array_keys($this->muat()['cara_kerja']));
    }

    /** @return array<int, array{icon: string, title: string, text: string}> */
    public function fitur(): array
    {
        return array_map(fn (array $r) => [
            'icon' => $r['icon'], 'title' => $r['title'], 'text' => $r['description'],
        ], $this->muat()['fitur']);
    }

    /** @return array<int, array{q: string, a: string}> */
    public function faq(): array
    {
        return array_map(fn (array $r) => ['q' => $r['question'], 'a' => $r['answer']], $this->muat()['faq']);
    }

    /** @return array<int, array{icon: string, no: string, tag: ?string, text: string}> */
    public function misi(): array
    {
        return array_map(fn (array $r, int $i) => [
            'icon' => $r['icon'], 'no' => self::nomor($i), 'tag' => $r['tag'], 'text' => $r['description'],
        ], $this->muat()['misi'], array_keys($this->muat()['misi']));
    }

    /**
     * 'photo' berisi path relatif terhadap folder public (siap untuk file_exists(public_path(...)) dan asset(...)).
     * Tanpa foto diisi path yang tidak ada, sehingga komponen menampilkan inisial.
     *
     * @return array<int, array{name: string, role: string, photo: string, focus: array, instagram: ?string, linkedin: ?string, github: ?string}>
     */
    public function pendiri(): array
    {
        return array_map(fn (array $r) => [
            'name' => $r['name'],
            'role' => $r['role'],
            'photo' => $r['photo_path'] ? 'storage/' . $r['photo_path'] : 'images/team/_tanpa-foto.jpg',
            'focus' => $r['focus'] ?? [],
            'instagram' => $r['instagram_url'] ?: null,
            'linkedin' => $r['linkedin_url'] ?: null,
            'github' => $r['github_url'] ?: null,
        ], $this->muat()['pendiri']);
    }

    /**
     * Merek "tersedia" diambil dari katalog Random Forest (satu sumber kebenaran);
     * merek "segera" dari CMS, tanpa yang sudah tersedia.
     *
     * @return array{available: string[], coming: string[]}
     */
    public function merek(): array
    {
        $tersedia = [];

        if (! Cache::has('site.rf-mati')) {
            try {
                foreach ($this->rf->catalogCached()['brands'] ?? [] as $b) {
                    $tersedia[] = $b['brand'];
                }
            } catch (AiServiceException) {
                Cache::put('site.rf-mati', true, 60);   // jangan menunggu layanan yang mati di setiap kunjungan
            }
        }

        return ['available' => $tersedia, 'coming' => self::saring($this->muat()['merek'], $tersedia)];
    }

    // ------------------------------------------------------------------ pembantu (statis, mudah diuji)

    /** Merek "segera" yang belum ada di daftar tersedia (tanpa peduli huruf besar/kecil). */
    public static function saring(array $segera, array $tersedia): array
    {
        $abaikan = array_map('mb_strtolower', $tersedia);

        return array_values(array_filter($segera, fn ($nama) => ! in_array(mb_strtolower($nama), $abaikan, true)));
    }

    /** Nomor urut dua digit: 0 -> "01". */
    public static function nomor(int $indeks): string
    {
        return str_pad((string) ($indeks + 1), 2, '0', STR_PAD_LEFT);
    }

    /** Jumlah model di katalog Random Forest. */
    public static function hitungModel(array $katalog): int
    {
        return array_sum(array_map(fn ($b) => count($b['models'] ?? []), $katalog['brands'] ?? []));
    }

    // ------------------------------------------------------------------ internal

    private function nilaiOtomatis(string $sumber): string
    {
        return Cache::remember("site.auto.{$sumber}", now()->addMinutes(10), fn () => match ($sumber) {
            'catalog_models' => $this->dariRf(fn () => (string) self::hitungModel($this->rf->catalogCached())),
            'dataset_rows' => $this->dariRf(fn () => number_format((int) ($this->rf->health()['n_rows'] ?? 0), 0, ',', '.')),
            'avg_duration' => $this->rataDurasi(),
            default => '—',
        });
    }

    private function dariRf(callable $ambil): string
    {
        if (Cache::has('site.rf-mati')) {
            return '—';
        }

        try {
            return $ambil();
        } catch (AiServiceException) {
            Cache::put('site.rf-mati', true, 60);

            return '—';
        }
    }

    private function rataDurasi(): string
    {
        $ms = Prediksi::where('status', 'completed')->avg('duration_ms');

        return $ms ? number_format($ms / 1000, 1, ',', '.') . ' dtk' : '—';
    }

    /** Semua konten dari database dalam satu cache; dihapus oleh lupakan(). */
    private function muat(): array
    {
        return Cache::rememberForever(self::KUNCI, fn () => [
            'teks' => PengaturanSitus::all()->groupBy('section')->map(fn ($g) => $g->pluck('value', 'name')->all())->all(),
            'statistik' => Statistik::aktif()->get(['icon', 'label', 'manual_value', 'value_source'])->toArray(),
            'cara_kerja' => CaraKerja::aktif()->get(['icon', 'title', 'description'])->toArray(),
            'fitur' => Fitur::aktif()->get(['icon', 'title', 'description'])->toArray(),
            'faq' => Faq::aktif()->get(['question', 'answer'])->toArray(),
            'merek' => Merek::aktif()->pluck('name')->all(),
            'misi' => Misi::aktif()->get(['icon', 'tag', 'description'])->toArray(),
            'pendiri' => Pendiri::aktif()->get(['name', 'role', 'photo_path', 'focus', 'instagram_url', 'linkedin_url', 'github_url'])->toArray(),
        ]);
    }
}