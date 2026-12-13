@props(['step', 'title', 'description'])

<div class="rounded-2xl border border-white/10 bg-white/5 backdrop-blur-sm p-6 transition hover:border-sky-500/40">
    <div class="mb-5 flex h-10 w-10 items-center justify-center rounded-lg border border-sky-500/20 bg-sky-500/10 text-sky-400">
        {{ $slot }}
    </div>
    <span class="block text-xs sm:text-base font-medium text-sky-400">{{ $step }}</span>
    <h3 class="mt-1 text-base sm:text-xl font-semibold text-white">{{ $title }}</h3>
    <p class="mt-2 text-xs sm:text-base leading-relaxed text-slate-400">
        {{ $description }}
    </p>
</div>