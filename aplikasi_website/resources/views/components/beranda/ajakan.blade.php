@props(['teks'])

<section class="py-16 lg:px-24">
    <div class="mx-auto">
        <div class="flex flex-col items-center justify-between gap-6 rounded-2xl border border-slate-800/90 bg-linear-to-r from-[#0d1629] via-[#111e38] to-[#0d1629] px-8 py-7 shadow-2xl sm:flex-row">
            <h2 class="text-center text-lg font-semibold text-white sm:text-left sm:text-2xl">
                {{ $teks['cta_title'] }}
            </h2>
            <a href="{{ route('prediksi.create') }}"
               class="inline-flex shrink-0 items-center gap-2 rounded-full bg-sky-400 px-6 py-2.5 text-sm font-semibold text-slate-950 shadow-lg shadow-sky-400/20 transition hover:bg-sky-300">
                <span>{{ $teks['cta_button'] }}</span>
                <x-icon name="arrow-right" size="size-4" />
            </a>
        </div>
    </div>
</section>