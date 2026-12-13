{{-- $brands = ['available' => [...nama merek dari katalog RF], 'coming' => [...merek segera hadir dari CMS]] --}}
@props(['brands' => ['available' => [], 'coming' => []]])

@php
    $tersedia = $brands['available'] ?? [];
    $segera = $brands['coming'] ?? [];
@endphp

<section class="md:mb-16 py-20 lg:px-24">
    <div class="mx-auto">
        <div class="mx-auto max-w-4xl text-center">
            <h2 class="text-2xl font-bold text-white sm:text-3xl md:text-4xl">Merek Smartphone Tersedia</h2>
            <p class="mt-2.5 text-xs leading-relaxed text-slate-400 sm:text-sm md:text-base">
                Beberapa merek smartphone resmi diindonesia yang tersedia di aplikasi kami
            </p>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-5">
            @forelse ($tersedia as $nama)
                <x-beranda.card-merek :nama="$nama" />
            @empty
                <p class="col-span-full text-center text-xs text-slate-500">Daftar merek belum dapat dimuat.</p>
            @endforelse
        </div>

        @if (count($segera))
            <h3 class="mt-10 text-center text-sm font-semibold text-slate-400">Segera Hadir</h3>
            <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-5">
                @foreach ($segera as $nama)
                    <x-beranda.card-merek :nama="$nama" :segera="true" />
                @endforeach
            </div>
        @endif
    </div>
</section>
