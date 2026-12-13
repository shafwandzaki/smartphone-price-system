@props(['nomor', 'deskripsi', 'tag'])

<div class="w-full flex flex-col justify-between rounded-2xl border border-white/10 bg-white/5 backdrop-blur-sm p-6 transition hover:border-sky-500/40">
    <div>
        <div class="mb-5 flex h-9 w-9 items-center justify-center rounded-lg border border-sky-500/20 bg-sky-500/10 text-sky-400">
            {{ $slot }}
        </div>
        <span class="block text-[11px] md:text-base font-semibold tracking-wider text-sky-400 uppercase">
            {{ $nomor }}
        </span>
        <p class="mt-2.5 text-xs md:text-base leading-relaxed text-slate-300">
            {{ $deskripsi }}
        </p>
    </div>

    <div class="mt-2 md:mt-4 border-t border-slate-800/70 pt-2">
        <span class="text-[11px] md:text-sm font-medium text-slate-500">{{ $tag }}</span>
    </div>
</div>