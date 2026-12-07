@php
    // Tiap item: [label, nama rute, ikon]. Item yang rutenya belum dibuat tampil redup ("Segera")
    // dan otomatis aktif begitu rutenya ada.
    $menu = [
        ['label' => null, 'items' => [
            ['Dasbor', 'admin.dashboard', 'layers'],
        ]],
        ['label' => 'Beranda', 'items' => [
            ['Teks Hero & Ajakan', 'admin.beranda.hero.edit', 'sliders'],
            ['Statistik', 'admin.beranda.statistik.index', 'cpu'],
            ['Cara Kerja', 'admin.beranda.cara-kerja.index', 'check-circle'],
            ['Merek', 'admin.beranda.merek.index', 'tag'],
            ['Fitur Unggulan', 'admin.beranda.fitur.index', 'zap'],
            ['FAQ', 'admin.beranda.faq.index', 'file-text'],
        ]],
        ['label' => 'Tentang', 'items' => [
            ['Hero, Kisah & Visi', 'admin.tentang.hero.edit', 'sliders'],
            ['Misi', 'admin.tentang.misi.index', 'refresh-cw'],
            ['Profil Pendiri', 'admin.tentang.pendiri.index', 'users'],
        ]],
        ['label' => 'Operasional', 'items' => [
            ['Riwayat Prediksi', 'admin.prediksi.index', 'smartphone'],
            ['Log API', 'admin.api-log.index', 'clock'],
            ['Status Layanan', 'admin.status-layanan', 'eye'],
        ]],
    ];
@endphp

<div class="flex h-16 items-center justify-between border-b border-white/5 px-5">
    <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold tracking-tight text-white">
        Re<span class="text-accent-400">sale</span> <span class="text-xs font-medium text-slate-500">Admin</span>
    </a>
    <button type="button" class="text-slate-400 md:hidden" @click="sidebar = false" aria-label="Tutup menu"><x-icon name="x" /></button>
</div>

<nav class="space-y-6 px-3 py-5 text-sm">
    @foreach ($menu as $grup)
        <div>
            @if ($grup['label'])
                <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">{{ $grup['label'] }}</p>
            @endif
            <ul class="space-y-1">
                @foreach ($grup['items'] as [$label, $rute, $ikon])
                    @php
                        $ada = \Illuminate\Support\Facades\Route::has($rute);
                        $induk = \Illuminate\Support\Str::beforeLast($rute, '.');
                        $pola  = substr_count($rute, '.') >= 2 ? $induk . '.*' : $rute;
                        $aktif = $ada && request()->routeIs($pola);
                    @endphp
                    <li>
                        @if ($ada)
                            <a href="{{ route($rute) }}"
                               class="flex items-center gap-3 rounded-lg px-3 py-2 transition {{ $aktif ? 'bg-white/10 font-semibold text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                                <x-icon :name="$ikon" size="size-4 {{ $aktif ? 'text-accent-400' : 'text-slate-500' }}" />
                                {{ $label }}
                            </a>
                        @else
                            <span class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2 text-slate-600" title="Segera tersedia">
                                <x-icon :name="$ikon" size="size-4" />
                                {{ $label }}
                                <span class="ml-auto text-[9px] uppercase tracking-wider">Segera</span>
                            </span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</nav>

<div class="border-t border-white/5 px-5 py-4 text-sm text-slate-400">
    <a href="{{ url('/') }}" target="_blank" class="hover:text-slate-200">Lihat situs &rarr;</a>
</div>