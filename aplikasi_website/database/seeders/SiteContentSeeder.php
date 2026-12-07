<?php

namespace Database\Seeders;

use App\Models\CaraKerja;
use App\Models\Faq;
use App\Models\Fitur;
use App\Models\Merek;
use App\Models\Misi;
use App\Models\Pendiri;
use App\Models\PengaturanSitus;
use App\Models\Statistik;
use App\Services\SiteContent;
use Illuminate\Database\Seeder;

/** Mengisi konten awal situs. Aman dijalankan ulang: daftar hanya diisi bila tabelnya masih kosong, teks tidak ditimpa. */
class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SiteContent::DEFAULT_TEKS as $section => $teks) {
            foreach ($teks as $name => $value) {
                PengaturanSitus::firstOrCreate(['section' => $section, 'name' => $name], ['value' => $value]);
            }
        }

        $this->isi(Statistik::class, [
            ['icon' => 'cpu', 'label' => 'Metode AI (RF · CNN · Fuzzy)', 'value_source' => 'manual', 'manual_value' => '3'],
            ['icon' => 'sliders', 'label' => 'Parameter Input', 'value_source' => 'manual', 'manual_value' => '9'],
            ['icon' => 'smartphone', 'label' => 'Model Tersedia', 'value_source' => 'catalog_models'],
            ['icon' => 'clock', 'label' => 'Waktu Proses Rata-rata', 'value_source' => 'avg_duration'],
        ]);

        $this->isi(CaraKerja::class, [
            ['icon' => 'sliders', 'title' => 'Input Spesifikasi', 'description' => 'Isi data merek, model, RAM, penyimpanan internal, umur pemakaian, dan status garansi/kelengkapan.'],
            ['icon' => 'camera', 'title' => 'Foto Kondisi Fisik', 'description' => 'Unggah foto layar depan perangkat untuk klasifikasi kecacatan fisik melalui CNN vision.'],
            ['icon' => 'tag', 'title' => 'Dapatkan Rekomendasi', 'description' => 'Sistem fuzzy logic mengombinasikan prediksi pasar Random Forest dan skor visual untuk harga jual yang wajar.'],
        ]);

        $this->isi(Fitur::class, [
            ['icon' => 'eye', 'title' => 'Penjelasan Hasil', 'description' => 'Menjelaskan hasil prediksi berdasarkan spesifikasi dan klasifikasi fisik, termasuk aturan fuzzy yang digunakan.'],
            ['icon' => 'cpu', 'title' => 'Prediksi Berdasarkan Spesifikasi', 'description' => 'Menghitung serta memprediksi harga smartphone bekas berdasarkan spesifikasi dan kondisi pemakaian.'],
            ['icon' => 'zap', 'title' => 'Klasifikasi Fisik Berdasarkan Citra', 'description' => 'Pemrosesan fisik smartphone bekas berdasarkan citra untuk melakukan klasifikasi kondisi fisik.'],
            ['icon' => 'file-text', 'title' => 'Laporan PDF Siap Unduh', 'description' => 'Cetak ringkasan hasil valuasi sebagai lampiran saat menjual perangkat di marketplace atau COD.'],
        ]);

        $this->isi(Faq::class, [
            ['question' => 'Seberapa akurat prediksi harga yang dihasilkan?', 'answer' => 'Estimasi dihitung dari data harga pasar sekunder dan bersifat indikatif, bukan harga pasti. Setiap hasil disertai kisaran harga agar Anda melihat rentang kewajarannya. Akurasi sangat bergantung pada kelengkapan data model yang tersedia.'],
            ['question' => 'Mengapa saya perlu mengunggah foto smartphone?', 'answer' => 'Kondisi fisik, terutama retak atau benturan pada layar, memengaruhi harga jual. Sistem menganalisis foto layar depan untuk menilai kondisi tersebut. Sistem hanya menilai kerusakan yang terlihat pada foto, bukan kondisi internal seperti baterai atau fungsi komponen.'],
            ['question' => 'Apakah layanan prediksi ini berbayar?', 'answer' => 'Layanan ini dikembangkan sebagai proyek penelitian akademik dan dapat dicoba tanpa biaya.'],
        ]);

        $this->isi(Merek::class, array_map(fn ($n) => ['name' => $n], ['Samsung', 'Xiaomi', 'Oppo', 'Vivo', 'Realme', 'Infinix', 'Tecno']));

        $this->isi(Misi::class, [
            ['icon' => 'cpu', 'tag' => 'Machine Intelligence', 'description' => 'Mengembangkan teknologi valuasi harga yang adil dengan memanfaatkan integrasi machine learning dan visual analysis.'],
            ['icon' => 'users', 'tag' => 'Pemberdayaan Publik', 'description' => 'Memberdayakan konsumen dan penjual individu agar memiliki acuan harga yang valid saat bertransaksi.'],
            ['icon' => 'refresh-cw', 'tag' => 'Ekonomi Sirkular', 'description' => 'Mendorong ekosistem sirkular gadget yang berkelanjutan dengan memperpanjang usia pakai smartphone bekas layak pakai.'],
            ['icon' => 'zap', 'tag' => 'Aksesibilitas Bersih', 'description' => 'Memberikan pengalaman pengguna yang sangat cepat, bersih, aman, dan tanpa biaya tersembunyi.'],
        ]);

        $this->isi(Pendiri::class, [
            ['name' => 'Muhamad Shafwan Dzaki', 'role' => 'Machine Learning Engineer', 'focus' => ['Random Forest Regression', 'Product Manager', 'Frontend Development', 'DevOps Engineer', 'Data Scientist', 'API Engineer', 'UI/UX Design']],
            ['name' => 'Naufal Makhlufi Hernanto', 'role' => 'Deep Learning Engineer', 'focus' => ['Convolutional Neural Network', 'Database', 'Backend Development', 'Data Engineer', 'Data Scientist', 'Data Analyst']],
            ['name' => 'Muhammad Daffa Aravi', 'role' => 'Intelligent Systems Engineer', 'focus' => ['Fuzzy Mamdani', 'QA Engineer', 'Data Engineer', 'Data Scientist', 'Data Analyst', 'Tech Entrepreneurship']],
        ]);

        SiteContent::lupakan();
        $this->command?->info('Konten awal situs siap.');
    }

    /** Mengisi tabel dengan urutan 1..n, hanya jika masih kosong. */
    private function isi(string $model, array $baris): void
    {
        if ($model::query()->exists()) {
            return;
        }
        foreach ($baris as $i => $data) {
            $model::create($data + ['sort_order' => $i + 1, 'is_active' => true]);
        }
    }
}