@props(['teks'])

<section class="mb-16 py-20 lg:px-24">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/5 bg-white/5 px-3 py-1 text-[11px] md:text-sm text-slate-300">
                <span class="size-1.5 rounded-full bg-sky-400"></span>
                {{ $teks['hero_badge'] }}
            </span>

            <h1 class="text-3xl leading-tight font-bold tracking-tight text-white sm:text-5xl">
                {{ $teks['hero_title'] }}
                <span class="block text-sky-400">{{ $teks['hero_highlight'] }}</span>
            </h1>

            <p class="mt-5 text-sm leading-relaxed text-slate-400 sm:text-base">
                {{ $teks['hero_text'] }}
            </p>

            <div class="mt-8">
                <a href="{{ route('prediksi.create') }}"
                   class="inline-flex items-center justify-center rounded-2xl bg-sky-400 px-4.5 py-2.5 md:px-7 md:py-3 text-sm md:text-sm font-medium md:font-semibold text-slate-950 shadow-lg shadow-sky-400/20 transition hover:bg-sky-300">
                    {{ $teks['hero_button'] }}
                </a>
            </div>
        </div>
</section>
