@php
    // Tiap item: [label, URL]. Sesuaikan dengan rute situs publik kamu.
    $tautan = [
        ['Beranda', url('/')],
        ['Tentang', url('/tentang')],
        ['Prediksi', url('/prediksi')],
    ];
@endphp

<footer {{ $attributes->merge(['class' => 'border-t border-white/5 bg-[#070D19]/70']) }}>
    <div class="mx-auto max-w-6xl px-6 py-10 sm:py-12">

        {{-- Baris atas --}}
        <div class="flex items-center justify-between gap-6">
            <div class="max-w-xs sm:max-w-xl">
                <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white">{{ config('app.name') }}</a>
                <p class="mt-2 text-xs leading-relaxed text-slate-400 sm:text-sm">
                    Sistem Prediksi Harga Smartphone Berbasis AI (Random Forest &amp; CNN).
                    Menghadirkan transparansi dan akurasi nilai pasar sekunder secara cerdas dan real-time.
                </p>
            </div>

            <nav class="flex shrink-0 items-center gap-4 text-xs text-slate-300 sm:gap-6 sm:text-sm" aria-label="Footer">
                @foreach ($tautan as [$label, $href])
                    <a href="{{ $href }}" class="transition hover:text-white">{{ $label }}</a>
                @endforeach
            </nav>
        </div>

        {{-- Baris bawah --}}
        <div class="mt-8 flex items-center justify-between gap-4 border-t border-white/5 pt-6 text-xs">
            <p class="text-slate-500">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p class="text-right font-semibold text-slate-400">Platform Estimasi Harga Gadget Bekas</p>
        </div>

    </div>
</footer>