@php
    $faqs = [
        [
            'q' => 'Seberapa akurat prediksi harga yang dihasilkan?',
            'a' => 'Model prediksi kami dilatih menggunakan ribuan data transaksi pasar smartphone bekas terbaru dan dikombinasikan dengan penilaian kondisi fisik berbasis citra untuk memberikan estimasi rentang harga yang realistis.',
        ],
        [
            'q' => 'Mengapa saya perlu mengunggah foto smartphone saat melakukan prediksi?',
            'a' => 'Kondisi fisik layar dan bodi sangat memengaruhi harga jual kembali. Unggahan foto membantu sistem mendeteksi ada tidaknya goresan atau retakan secara objektif sehingga estimasi harga lebih presisi.',
        ],
        [
            'q' => 'Apakah layanan prediksi ini berbayar?',
            'a' => 'Tidak, Anda dapat menggunakan fitur prediksi harga smartphone bekas maupun mengunduh laporan hasil analisisnya secara gratis.',
        ],
    ];
@endphp

<section class="bg-[#080f1e] py-20">
    <div class="mx-auto max-w-3xl px-6">
        <div class="text-center">
            <h2 class="text-2xl font-bold text-white sm:text-3xl">Pertanyaan Umum (FAQ)</h2>
            <p class="mt-2.5 text-xs leading-relaxed text-slate-400 sm:text-sm">
                Beberapa pertanyaan yang paling sering diajukan seputar cara kerja dan akurasi layanan kami.
            </p>
        </div>

        <div class="mt-10 space-y-3">
            @foreach ($faqs as $faq)
                <x-beranda.card-faq :question="$faq['q']" :answer="$faq['a']" />
            @endforeach
        </div>
    </div>
</section>