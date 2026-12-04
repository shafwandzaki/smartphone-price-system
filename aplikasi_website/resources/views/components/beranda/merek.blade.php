@php
    $brands = ['Apple', 'Samsung', 'Xiaomi', 'Oppo', 'Vivo', 'Realme', 'Infinix', 'Poco'];
@endphp

<section class="bg-[#080f1e] py-20">
    <div class="mx-auto max-w-5xl px-6">
        <div class="mx-auto max-w-xl text-center">
            <h2 class="text-2xl font-bold text-white sm:text-3xl">Merek Smartphone Tersedia</h2>
            <p class="mt-2.5 text-xs leading-relaxed text-slate-400 sm:text-sm">
                Mendukung berbagai merek smartphone populer yang beredar di pasar Indonesia.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-5">
            @foreach ($brands as $brand)
                <x-beranda.card-merek :nama="$brand" />
            @endforeach
        </div>
    </div>
</section>