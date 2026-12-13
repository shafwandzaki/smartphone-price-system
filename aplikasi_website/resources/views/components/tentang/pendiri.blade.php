@props(['team' => []])

<section class="py-20 lg:px-24">
    <div class="mx-auto w-full">
        <div>
            <span class="inline-block rounded-full border border-sky-500/30 bg-sky-500/10 px-3 py-1 text-[8px] sm:text-[11px] md:text-sm font-semibold tracking-wider text-sky-400 uppercase">
                Profil Pendiri
            </span>
            <h2 class="mt-3 text-2xl font-bold text-white sm:text-3xl md:text-4xl">Arsitek di Balik Presisi Algoritma</h2>
            <p class="mt-2 text-xs leading-relaxed text-slate-400 sm:text-sm md:text-base">
                Tim multidisiplin yang berdedikasi di bidang Rekayasa Perangkat Lunak dan Kecerdasan Artifisial.
            </p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @forelse ($team as $orang)
                <x-tentang.card-pendiri
                    :nama="$orang['name']"
                    :role="$orang['role']"
                    :foto="$orang['photo']"
                    :keahlian="$orang['focus']"
                />
            @empty
                <p class="text-xs text-slate-500 md:col-span-3">Belum ada data pendiri.</p>
            @endforelse
        </div>
    </div>
</section>