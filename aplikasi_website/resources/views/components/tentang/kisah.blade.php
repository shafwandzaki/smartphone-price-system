@props(['teks'])

<section class="md:mb-16 py-20 lg:px-24">
    <div class="mx-auto grid items-center gap-10 md:grid-cols-12 md:gap-14">

        {{-- Foto dari admin (Tentang > Hero, Kisah & Visi). Belum diunggah = kotak abu-abu --}}
        @php $fotoKisah = filled($teks['story_image'] ?? null) ? 'storage/' . $teks['story_image'] : null; @endphp
        <div class="md:col-span-5">
            <div class="aspect-square w-full overflow-hidden rounded-3xl bg-linear-to-br from-slate-200 to-slate-300 shadow-2xl shadow-black/30">
                @if ($fotoKisah && file_exists(public_path($fotoKisah)))
                    <img src="{{ asset($fotoKisah) }}" alt="{{ $teks['story_title'] }}" class="size-full object-cover">
                @endif
            </div>
        </div>

        <div class="md:col-span-7">
            <span class="inline-block rounded-full border border-sky-500/30 bg-sky-500/10 px-4 py-1 text-[8px] sm:text-[11px] md:text-sm font-semibold tracking-wider text-sky-400 uppercase">
            Kisah Kami
        </span>

            <h2 class="mt-5 text-2xl font-bold tracking-tight text-white md:text-3xl">
                {{ $teks['story_title'] }}
            </h2>

            {{-- Satu field teks dari CMS; baris baru dijadikan paragraf terpisah --}}
            <div class="mt-5 space-y-4 text-sm leading-relaxed text-slate-300 md:text-base">
                @foreach (preg_split('/\R+/', trim($teks['story_text'])) as $paragraf)
                    <p>{{ $paragraf }}</p>
                @endforeach
            </div>

            <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-3 text-sm font-medium text-slate-200">
                @foreach (['Bebas Bias Subjektif', 'Berbasis Fakta Empiris'] as $poin)
                    <li class="flex items-center gap-2">
                        <x-icon name="check-circle" size="size-4" class="text-sky-400" />
                        {{ $poin }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
