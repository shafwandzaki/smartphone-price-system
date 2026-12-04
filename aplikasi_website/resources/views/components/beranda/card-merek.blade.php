@props(['nama'])

<div class="flex items-center gap-3 rounded-xl border border-slate-800/80 bg-[#0d1629] px-4 py-3 transition hover:border-sky-500/40 hover:bg-[#111c33]">
    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-sky-500/20 bg-sky-500/10 text-sky-400">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3" />
        </svg>
    </div>
    <span class="text-sm font-medium text-slate-200">{{ $nama }}</span>
</div>