@props(['nama', 'segera' => false])

<div @class([
    'flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 backdrop-blur-sm px-4 py-3 transition hover:border-sky-500/40 hover:bg-[#111c33]',
    'opacity-60' => $segera,
])>
    <div class="flex h-8 w-8 lg:h-10 lg:w-10 shrink-0 items-center justify-center rounded-md border border-sky-500/20 bg-sky-500/10 text-sky-400">
        <x-icon name="smartphone" size="size-4" />
    </div>
    <span class="text-sm md:text-base lg:text-lg font-medium text-slate-200">{{ $nama }}</span>
</div>
