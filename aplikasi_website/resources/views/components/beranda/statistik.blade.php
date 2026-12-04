@php
    $stats = [
        ['angka' => '95.8%', 'label' => 'Tingkat Akurasi Model'],
        ['angka' => '< 5 Detik', 'label' => 'Waktu Estimasi'],
        ['angka' => '1500+', 'label' => 'Dataset Terlatih'],
        ['angka' => '5000+', 'label' => 'Prediksi Selesai'],
    ];
@endphp

<section class="bg-[#080f1e] py-6">
    <div class="mx-auto max-w-5xl px-6">
        <div class="grid grid-cols-2 gap-4 rounded-2xl border border-slate-800/80 bg-[#0d1629]/90 p-5 shadow-xl sm:grid-cols-4 sm:gap-6 sm:px-8">
            @foreach ($stats as $stat)
                <div class="flex items-center gap-3.5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-sky-500/20 bg-sky-500/10 text-sky-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-base font-bold text-white sm:text-lg">{{ $stat['angka'] }}</div>
                        <div class="text-xs text-slate-400">{{ $stat['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>