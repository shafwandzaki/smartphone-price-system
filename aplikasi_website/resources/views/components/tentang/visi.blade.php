@props(['teks'])

<section class="md:mb-16 py-20 lg:px-24">
    <div class="h-full w-full">
        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 backdrop-blur-sm p-8 shadow-2 xl sm:p-10 md:p-12 lg:p-14">
            <span class="inline-block rounded-full border border-sky-500/30 bg-sky-500/10 px-3 py-1 text-[8px] sm:text-[11px] md:text-sm font-semibold tracking-wider text-sky-400 uppercase">
                Visi
            </span>

            <h2 class="mt-4 text-2xl font-bold text-white sm:text-3xl">
                {{ $teks['vision_title'] }}
            </h2>

            <p class="mt-3 text-xs leading-relaxed text-slate-300 sm:text-sm lg:text-base">
                “{{ $teks['vision_text'] }}”
            </p>
        </div>
    </div>
</section>