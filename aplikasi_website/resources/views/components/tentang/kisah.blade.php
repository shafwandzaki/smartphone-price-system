@props(['teks'])

<section class="md:mb-16 py-20 lg:px-24">
    <div class="h-full w-full">
        <div class="flex flex-col md:flex-row gap-10">

            <div class="aspect-square max-w-sm md:min-w-md h-full w-full overflow-hidden rounded-2xl border border-slate-800/80 bg-slate-200/90 shadow-xl">
                {{-- Ganti dengan tag <img> jika sudah memiliki foto/ilustrasi tim --}}
                {{-- <img src="{{ asset('images/kisah-kami.jpg') }}" alt="Kisah Kami" class="h-full w-full object-cover"> --}}
            </div>

            <div>
                <span class="inline-block rounded-full border border-sky-500/30 bg-sky-500/10 px-3 py-1 text-[8px] sm:text-[11px] md:text-sm font-semibold tracking-wider text-sky-400 uppercase">
                    Kisah Kami
                </span>

                <h2 class="mt-4 text-2xl font-bold text-white sm:text-3xl md:text-4xl">
                    {{ $teks['story_title'] }}
                </h2>

                <div class="mt-4 space-y-4 text-xs leading-relaxed text-slate-400 sm:text-sm lg:text-base">
                    {{-- Satu field teks dari CMS; baris baru dijadikan paragraf terpisah --}}
                    @foreach (preg_split('/\R+/', trim($teks['story_text'])) as $paragraf)
                        <p>{{ $paragraf }}</p>
                    @endforeach
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-6 border-t border-slate-800/80 pt-5 text-xs font-medium text-slate-300">
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Bebas Bias Subjektif</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Berbasis Fakta Empiris</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>