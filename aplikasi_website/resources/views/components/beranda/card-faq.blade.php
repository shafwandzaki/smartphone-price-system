@props(['question', 'answer'])

<details class="group rounded-xl border border-white/10 bg-white/5 backdrop-blur-sm transition hover:border-slate-700">
    <summary class="flex cursor-pointer list-none items-center justify-between px-6 py-4 text-sm lg:text-lg font-medium text-slate-200 select-none">
        <span>{{ $question }}</span>
        <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200 group-open:rotate-180"
             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
        </svg>
    </summary>
    <div class="border-t border-slate-800/60 px-6 pt-3 pb-4 text-xs lg:text-base leading-relaxed text-slate-400">
        {{ $answer }}
    </div>
</details>