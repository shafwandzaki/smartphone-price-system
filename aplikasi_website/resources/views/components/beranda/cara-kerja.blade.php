@props(['steps' => []])

<section class="md:mb-16 py-20 lg:px-24">
    <div class="mx-auto">
        <div class="mx-auto max-w-xl text-center">
            <h2 class="text-2xl font-bold text-white sm:text-3xl md:text-4xl">Cara Kerja</h2>
            <p class="mt-2.5 text-xs leading-relaxed text-slate-400 sm:text-sm md:text-base">
                Tiga tahapan sederhana yang menghubungkan data spesifikasi faktual dan kondisi fisik ril smartphone Anda.
            </p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @forelse ($steps as $step)
                <x-beranda.card-cara-kerja
                    :step="'Langkah ' . $step['no']"
                    :title="$step['title']"
                    :description="$step['text']">
                    <x-icon :name="$step['icon']" />
                </x-beranda.card-cara-kerja>
            @empty
                <p class="text-center text-xs text-slate-500 md:col-span-3">Belum ada data cara kerja.</p>
            @endforelse
        </div>
    </div>
</section>
