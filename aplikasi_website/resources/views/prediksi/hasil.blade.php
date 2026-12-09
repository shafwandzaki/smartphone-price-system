@extends('layouts.app')
@section('title', 'Hasil Rekomendasi')

@section('content')
@php
    $rp = fn ($v) => $v === null ? '-' : 'Rp' . number_format($v, 0, ',', '.');
    $ya = fn ($v) => $v ? 'Ya' : 'Tidak';
    $pisah = fn ($s) => preg_replace('/(?<!^)([A-Z])/', ' $1', $s);
    $skor = $prediksi->condition_score !== null ? (float) $prediksi->condition_score : null;
    $warna = $skor === null ? 'text-slate-300' : ($skor >= 75 ? 'text-emerald-400' : ($skor >= 50 ? 'text-amber-300' : 'text-red-400'));
    $kerusakan = $prediksi->detected_damage ?? [];
    $aturan = collect($prediksi->active_rules ?? [])->map(function ($r) use ($pisah) {
        preg_match('/kondisi=(\w+) AND harga=(\w+) THEN rasio=(\w+)/', $r['aturan'] ?? '', $m);

        return $m ? ['teks' => 'Kondisi ' . $pisah($m[1]) . ' dan harga ' . $pisah($m[2]) . ' → rasio ' . $pisah($m[3]),
                     'kuat' => (int) round(($r['kekuatan'] ?? 0) * 100)] : null;
    })->filter()->values();
@endphp

<section class="mx-auto max-w-5xl py-8">
    <div class="text-center">
        <h1 class="text-xl font-extrabold tracking-tight text-white md:text-4xl">Hasil Rekomendasi Harga</h1>
        <p class="mt-2 inline-flex items-center gap-2 rounded-full bg-white/5 border border-white/10 px-4 py-2 text-sm text-white">
            {{ $prediksi->brand }} {{ $prediksi->model }}
            <span class="font-semibold text-accent-400">{{ $prediksi->ram_gb }}/{{ $prediksi->storage_gb }} GB</span>
        </p>
    </div>

    {{-- ============================== GAGAL ============================== --}}
    @if ($prediksi->status === 'failed')
        <div class="card mx-auto mt-12 max-w-2xl p-8 text-center">
            <h2 class="text-xl font-semibold text-white">Pemrosesan belum berhasil</h2>
            <p class="mt-3 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">{{ $prediksi->error_message }}</p>
            <p class="mt-4 text-sm text-slate-400">Data dan foto Anda sudah tersimpan, jadi tidak perlu mengisi ulang.</p>
            <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <form method="POST" action="{{ route('prediksi.ulang', $prediksi) }}">
                    @csrf
                    <button type="submit" class="btn-primary"><x-icon name="refresh-cw" size="size-4" /> Coba proses lagi</button>
                </form>
                <a href="{{ route('prediksi.create') }}" class="inline-flex items-center gap-2 rounded-full bg-ink-800 px-6 py-2.5 text-sm font-semibold text-white hover:bg-ink-700">Kembali Prediksi</a>
            </div>
        </div>

    {{-- ============================== BELUM SELESAI ============================== --}}
    @elseif ($prediksi->status !== 'completed')
        <div class="card mx-auto mt-12 max-w-2xl p-8 text-center">
            <h2 class="text-xl font-semibold text-white">Hasil belum tersedia</h2>
            <p class="mt-3 text-sm text-slate-400">Prediksi ini belum selesai diproses. Silakan ulangi dari formulir.</p>
            <a href="{{ route('prediksi.create') }}" class="btn-primary mt-6">Kembali Prediksi</a>
        </div>

    {{-- ============================== SELESAI ============================== --}}
    @else
        <div class="mt-12 grid gap-4 md:grid-cols-3">
            <div class="card p-4 md:p-6 bg-blue-700/30 border border-white/10 rounded-xl">
                <p class="text-[10px] lg:text-xs font-semibold uppercase tracking-wider text-slate-400">Rekomendasi Harga Jual</p>
                <p class="mt-3 text-2xl lg:text-3xl font-extrabold text-accent-400">{{ $rp($prediksi->recommended_price) }}</p>
                @if ($prediksi->recommended_price_min && $prediksi->recommended_price_max)
                    <p class="mt-2 text-xs text-slate-400">Kisaran harga: {{ $rp($prediksi->recommended_price_min) }} - {{ $rp($prediksi->recommended_price_max) }}</p>
                @endif
            </div>
            <div class="card p-4 md:p-6 bg-white/5 border border-white/10 rounded-xl">
                <p class="text-[10px] lg:text-xs font-semibold uppercase tracking-wider text-slate-400">Harga Pasar</p>
                <p class="mt-3 text-2xl lg:text-3xl font-extrabold text-white">{{ $rp($prediksi->market_price) }}</p>
                <p class="mt-2 text-xs text-slate-400">
                    Estimasi berdasarkan spesifikasi
                    @if ($prediksi->market_price_min && $prediksi->market_price_max)
                        (kisaran {{ $rp($prediksi->market_price_min) }} - {{ $rp($prediksi->market_price_max) }})
                    @endif
                </p>
            </div>
            <div class="card p-4 md:p-6 bg-white/5 border border-white/10 rounded-xl">
                <p class="text-[10px] lg:text-xs font-semibold uppercase tracking-wider text-slate-400">Kondisi Fisik</p>
                <p class="mt-3 text-2xl lg:text-3xl font-extrabold {{ $warna }}">
                    {{ $prediksi->condition_category }}
                    <span class="text-lg font-semibold">{{ number_format($skor, 0) }}/100</span>
                </p>
                <p class="mt-2 text-xs text-slate-400">
                    {{ $kerusakan ? implode(', ', $kerusakan) : 'Tidak ada kerusakan layar terdeteksi' }}
                </p>
            </div>
        </div>

        <h2 class="mt-12 text-xl font-semibold text-white">Spesifikasi Smartphone</h2>
        <div class="card mt-5 grid grid-cols-2 gap-px overflow-hidden bg-white/5 md:grid-cols-4 rounded-xl border border-white/10">
            @foreach ([
                'Merek & Model' => $prediksi->brand . ' ' . $prediksi->model,
                'Kapasitas RAM' => $prediksi->ram_gb . ' GB',
                'Penyimpanan Internal' => $prediksi->storage_gb . ' GB',
                'Battery Health' => $prediksi->battery_health ? $prediksi->battery_health . '%' : '-',
                'Lama Pemakaian' => $prediksi->service_life_months . ' Bulan',
                'Status Garansi Resmi' => $ya($prediksi->has_warranty),
                'Kelengkapan Kotak / Box' => $ya($prediksi->has_box),
                'Aksesoris Bawaan' => $ya($prediksi->has_accessories),
            ] as $label => $value)
                <div class="bg-ink-800 p-5">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</p>
                    <p class="mt-2 text-base font-semibold text-white">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <h2 class="mt-12 text-xl font-semibold text-white">Penjelasan Hasil</h2>
        <div class="card mt-4 md:mt-2 md:p-6 text-sm leading-relaxed text-slate-300">
            <p>
                Harga rekomendasi dihitung sebagai
                <span class="font-semibold text-white">{{ $prediksi->fuzzy_ratio }}%</span> dari estimasi harga pasar,
                berdasarkan skor kondisi fisik <span class="font-semibold text-white">{{ number_format($skor, 0) }}/100</span>
                (100 = kondisi terbaik). Penyesuaian ini memakai aturan fuzzy berikut:
            </p>
            @if ($aturan->isNotEmpty())
                <ul class="mt-4 space-y-2">
                    @foreach ($aturan as $a)
                        <li class="flex items-center justify-between gap-4 rounded-lg bg-white/5 px-4 py-2.5">
                            <span>{{ $a['teks'] }}</span>
                            <span class="shrink-0 text-xs text-slate-400">pengaruh {{ $a['kuat'] }}%</span>
                        </li>
                    @endforeach
                </ul>
            @endif
            <p class="mt-4 text-xs text-slate-400">
                Penilaian kondisi hanya mencakup retak atau benturan pada layar yang tampak di foto layar depan.
                Kondisi internal (baterai, fungsi komponen) tidak dinilai. Hasil ini adalah estimasi indikatif, bukan harga pasti.
            </p>
        </div>

        @if (! empty($prediksi->warnings))
            <div class="mt-6 rounded-xl border border-amber-400/30 bg-amber-400/10 p-4 text-sm text-amber-200">
                <p class="font-semibold">Catatan</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($prediksi->warnings as $w)
                        <li>{{ $w }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p class="mt-8 text-center text-[11px] text-slate-500">
            Versi model: Random Forest {{ $prediksi->rf_version }} &middot; CNN {{ $prediksi->cnn_version }} &middot; Fuzzy {{ $prediksi->fuzzy_version }}
        </p>

        <div class="mt-8 flex items-center justify-center gap-4 md:gap-8 sm:flex-row">
            <a href="{{ route('prediksi.pdf', $prediksi) }}" class="inline-flex items-center gap-2 rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white">
                <x-icon name="file-text" size="size-4" /> Unduh PDF
            </a>
            <a href="{{ route('prediksi.create') }}" class="inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 bg-white hover:bg-white/50 text-sm text-black font-semibold"><x-icon name="refresh-cw" size="size-4" /> Kembali Prediksi</a>
        </div>
    @endif
</section>
@endsection