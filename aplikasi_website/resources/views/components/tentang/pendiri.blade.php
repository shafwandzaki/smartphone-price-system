@props(['team' => []])

<section class="py-20 lg:px-24">
    <div class="mx-auto">
        <div class="max-w-2xl">
            <span class="inline-block rounded-full border border-sky-500/30 bg-sky-500/10 px-4 py-1 text-[8px] sm:text-[11px] md:text-sm font-semibold tracking-wider text-sky-400 uppercase">
            Profil Pendiri
        </span>
            <h2 class="mt-5 text-2xl font-bold tracking-tight text-white md:text-3xl">Arsitek di Balik Presisi Algoritma</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-400 md:text-base">
                Dipimpin oleh talenta berdedikasi di bidang Rekayasa Perangkat Lunak dan Kecerdasan Artifisial.
            </p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($team as $orang)
                <x-tentang.card-pendiri
                    :nama="$orang['name']"
                    :role="$orang['role']"
                    :foto="$orang['photo']"
                    :keahlian="$orang['focus']"
                    :instagram="$orang['instagram'] ?? null"
                    :linkedin="$orang['linkedin'] ?? null"
                    :github="$orang['github'] ?? null"
                />
            @empty
                <p class="text-sm text-slate-500 md:col-span-2 lg:col-span-3">Belum ada data pendiri.</p>
            @endforelse
        </div>
    </div>
</section>
