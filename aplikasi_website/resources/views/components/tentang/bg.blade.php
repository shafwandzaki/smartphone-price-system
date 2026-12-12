{{--
    Latar belakang SELURUH halaman Tentang, dipanggil sekali saja di pages/tentang.blade.php.
    Hanya background (warna dasar + efek cahaya): tanpa padding/margin/layout, tidak bisa diklik,
    dan tidak menambah tinggi halaman. Letakkan di dalam wrapper yang "relative isolate".

    Mau ubah warna / posisi cahaya? Edit langsung di bawah ini.
--}}
<div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden bg-linear-to-b from-[#0b1220] via-[#0a0f1d] to-[#0A0C18]">

    {{-- Cahaya atas tengah (area hero) --}}
    <div class="absolute -top-32 left-1/2 h-105 w-180 max-w-full -translate-x-1/2 rounded-full bg-sky-500/15 blur-[120px]"></div>

    {{-- Cahaya kanan, sekitar area visi --}}
    <div class="absolute top-[38%] -right-32 h-95 w-95 rounded-full bg-sky-500/10 blur-[120px]"></div>

    {{-- Cahaya kiri bawah, sekitar area misi/pendiri --}}
    <div class="absolute top-[68%] -left-32 h-95 w-95 rounded-full bg-sky-500/10 blur-[120px]"></div>
</div>
