@props(['missions' => []])

<section class="mb-16 md:px-24 py-24">
    <div class="h-full w-full">
        <div class="mx-auto max-w-xl text-center">
            <span class="inline-block rounded-md border border-sky-500/30 bg-sky-500/10 px-3 py-1 text-[11px] font-semibold tracking-wider text-sky-400 uppercase">
                Misi
            </span>
            <h2 class="mt-3 text-2xl font-bold text-white sm:text-3xl">Pilar Fundamental Resale</h2>
            <p class="mt-2 text-xs leading-relaxed text-slate-400 sm:text-sm">
                Prinsip utama yang kami pegang untuk membangun ekosistem transaksi gadget bekas yang sehat dan berkelanjutan.
            </p>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($missions as $misi)
                <x-tentang.card-misi
                    :nomor="'Misi ' . $misi['no']"
                    :deskripsi="$misi['text']"
                    :tag="$misi['tag']">
                    <x-icon :name="$misi['icon']" size="size-4" />
                </x-tentang.card-misi>
            @empty
                <p class="text-center text-xs text-slate-500 sm:col-span-2 lg:col-span-4">Belum ada data misi.</p>
            @endforelse
        </div>
    </div>
</section>
