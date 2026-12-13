@props(['stats' => []])

<section class="md:mb-16 py-6 lg:px-24">
    <div class="mx-auto max-w-5xl">
        <div class="grid grid-cols-2 gap-4 rounded-2xl border border-white/10 bg-white/5 backdrop-blur-sm p-4 md:p-6 shadow-xl sm:grid-cols-4 sm:gap-6 sm:px-8">
            @forelse ($stats as $stat)
                <div class="flex items-center gap-3.5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-sky-500/20 bg-sky-500/10 text-sky-400">
                        <x-icon :name="$stat['icon']" />
                    </div>
                    <div>
                        <div class="text-base font-bold text-white sm:text-lg">{{ $stat['value'] }}</div>
                        <div class="text-xs text-slate-400">{{ $stat['label'] }}</div>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-xs text-slate-500">Belum ada data statistik.</p>
            @endforelse
        </div>
    </div>
</section>
