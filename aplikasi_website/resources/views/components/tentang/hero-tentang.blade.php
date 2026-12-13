@props(['teks'])

<section class="mb-16 py-24">

    <div class="mx-auto max-w-4xl text-center">
        <span class="inline-block rounded-full border border-sky-500/30 bg-sky-500/10 px-4 py-1 text-[8px] sm:text-[11px] md:text-sm font-semibold tracking-wider text-sky-400 uppercase">
            Tentang Kami
        </span>

        <h1 class="mt-5 text-3xl leading-tight font-bold tracking-tight text-white sm:text-5xl">
            {{ $teks['hero_title'] }} <br>
            <span class="text-sky-400">{{ $teks['hero_highlight'] }}</span>
        </h1>

        <p class="mx-auto mt-5 max-w-2xl text-sm leading-relaxed text-slate-400 sm:text-base">
            {{ $teks['hero_text'] }}
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-6 text-xs text-slate-300 sm:gap-8">
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-sky-400"></span>
                <span>Algoritma AI</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-sky-400"></span>
                <span>Data Pasar</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-sky-400"></span>
                <span>100% Transparan</span>
            </div>
        </div>
    </div>
</section>