@props(['faqs' => []])

<section class="md:mb-16 py-20 lg:px-24">
    <div class="mx-auto">
        <div class="text-center">
            <h2 class="text-2xl font-bold text-white sm:text-3xl md:text-4xl">Pertanyaan (FAQ)</h2>
            <p class="mt-2.5 text-xs leading-relaxed text-slate-400 sm:text-sm md:text-base">
                Temukan jawaban seputar metode kalkulasi, keamanan data, dan keandalan sistem estimasi {{ config('app.name') }}.
            </p>
        </div>

        <div class="mt-10 space-y-3">
            @forelse ($faqs as $faq)
                <x-beranda.card-faq :question="$faq['q']" :answer="$faq['a']" />
            @empty
                <p class="text-center text-xs text-slate-500">Belum ada pertanyaan umum.</p>
            @endforelse
        </div>
    </div>
</section>
