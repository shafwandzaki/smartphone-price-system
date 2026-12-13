{{--
    Latar belakang halaman Beranda: menempel di layar (fixed), tidak ikut ter-scroll,
    tidak terpengaruh padding/margin, dan tidak menambah tinggi halaman.
    Dipanggil sekali di pages/beranda.blade.php:  <x-beranda.latar />
--}}
<div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden bg-linear-to-b from-[#0b1220] via-[#0a0f1d] to-[#0A0C18]">

    {{-- Cahaya kanan atas (area hero) --}}
    <div class="absolute -top-24 -right-24 h-125 w-125 rounded-full bg-sky-500/15 blur-[120px]"></div>

    {{-- Cahaya kiri tengah --}}
    <div class="absolute top-1/3 -left-32 h-95 w-95 rounded-full bg-sky-500/10 blur-[120px]"></div>

    {{-- Cahaya Bawah tengah --}}
    <div class="absolute -bottom-60 left-250 transform -translate-x-1/2 h-95 w-95 rounded-full bg-sky-500/15 blur-[120px]"></div>
</div>
