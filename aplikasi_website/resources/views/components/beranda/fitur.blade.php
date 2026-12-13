@props(['features' => []])

<section class="md:mb-16 py-20 lg:px-24">
    <div class="mx-auto">
        <div class="max-w-xl">
            <h2 class="text-2xl font-bold text-white sm:text-3xl md:text-4xl">Fitur Unggulan</h2>
            <p class="mt-2.5 text-xs leading-relaxed text-slate-400 sm:text-sm md:text-base">
                Fondasi komputasi cerdas yang dirancang untuk menghilangkan bias subjektif dan menghasilkan nilai pasar transparan.
            </p>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-2">
            @forelse ($features as $fitur)
                <x-beranda.card-fitur :title="$fitur['title']" :description="$fitur['text']">
                    <x-icon :name="$fitur['icon']" />
                </x-beranda.card-fitur>
            @empty
                <p class="text-xs text-slate-500 md:col-span-2">Belum ada data fitur.</p>
            @endforelse
        </div>
    </div>
</section>
