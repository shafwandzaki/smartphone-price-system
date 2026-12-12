@props(['teks'])

<section class="mb-16 md:px-24 py-24">
    <div class="h-full w-full">
        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-white/2 backdrop-blur-sm p-8 shadow-2xl sm:p-16">
            <span class="inline-block rounded-full border border-sky-500/30 bg-sky-500/10 px-3 py-1 text-[8px] sm:text-[11px] font-semibold tracking-wider text-sky-400 uppercase">
                Visi
            </span>

            <h2 class="mt-4 text-xl font-bold text-white sm:text-2xl">
                {{ $teks['vision_title'] }}
            </h2>

            <p class="mt-3 text-xs leading-relaxed text-slate-300 sm:text-sm">
                “{{ $teks['vision_text'] }}”
            </p>
        </div>
    </div>
</section>