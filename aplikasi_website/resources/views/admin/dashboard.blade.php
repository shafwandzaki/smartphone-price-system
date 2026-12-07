@extends('layouts.admin')
@section('title', 'Dasbor')

@section('content')
@php
    $detail = \Illuminate\Support\Facades\Route::has('admin.prediksi.show');
    $badge = ['completed' => 'bg-emerald-400/10 text-emerald-300', 'failed' => 'bg-red-500/10 text-red-300', 'processing' => 'bg-amber-400/10 text-amber-200'];
    $labelStatus = ['completed' => 'Selesai', 'failed' => 'Gagal', 'processing' => 'Diproses'];
    $nama = ['rf' => 'Random Forest', 'cnn' => 'CNN', 'fuzzy' => 'Fuzzy Mamdani'];
@endphp

<div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
    @foreach ([
        ['Total prediksi', number_format($total, 0, ',', '.'), 'text-white'],
        ['Hari ini', number_format($hariIni, 0, ',', '.'), 'text-white'],
        ['Selesai', number_format($selesai, 0, ',', '.'), 'text-emerald-300'],
        ['Gagal', number_format($gagal, 0, ',', '.'), $gagal ? 'text-red-300' : 'text-white'],
        ['Rata-rata waktu proses', $rataDurasiMs ? number_format($rataDurasiMs / 1000, 1, ',', '.') . ' dtk' : '-', 'text-accent-400 : text-white'],
    ] as [$label, $nilai, $warna])
        <div class="rounded-2xl border border-white/5 bg-white/5 p-4 lg:p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ $label }}</p>
            <p class="mt-2 text-2xl font-extrabold {{ $warna }}">{{ $nilai }}</p>
        </div>
    @endforeach
</div>

<div class="mt-8 grid gap-6 xl:grid-cols-3">
    {{-- Kinerja layanan AI --}}
    <section class="rounded-2xl border border-white/10 bg-white/5 p-5 xl:col-span-1">
        <h2 class="font-semibold text-white">Kinerja Layanan AI</h2>
        <p class="mt-1 text-xs text-slate-500">Dari log panggilan API</p>
        <div class="mt-4 space-y-2">
            @foreach ($nama as $kunci => $label)
                @php $l = $layanan[$kunci] ?? null; @endphp
                <div class="rounded-lg bg-white/5 p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-white">{{ $label }}</span>
                        <span class="text-xs text-slate-400">{{ $l ? number_format($l->total, 0, ',', '.') . ' panggilan' : 'belum ada data' }}</span>
                    </div>
                    @if ($l)
                        <div class="mt-2 flex gap-6 text-xs text-slate-400">
                            <span>Sukses <span class="font-semibold text-white">{{ $l->total ? round($l->sukses / $l->total * 100) : 0 }}%</span></span>
                            <span>Rata-rata <span class="font-semibold text-white">{{ number_format($l->rata_ms, 0, ',', '.') }} ms</span></span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- Prediksi terbaru --}}
    <section class="min-w-0 rounded-2xl border border-white/10 bg-white/5 p-5 xl:col-span-2">
        <h2 class="font-semibold text-white">Prediksi Terbaru</h2>
        <div class="mt-4 overflow-x-auto custom-scrollbar">
            <table class="w-full  text-left text-sm">
                <thead class="text-[11px] uppercase tracking-wider text-slate-500">
                    <tr><th class="pb-3 pr-4 font-semibold">Waktu</th><th class="pb-3 pr-4 font-semibold">Perangkat</th><th class="pb-3 pr-4 font-semibold">Status</th><th class="pb-3 pr-4 text-right font-semibold">Rekomendasi</th><th></th></tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse ($terbaru as $p)
                        <tr>
                            <td class="py-3 pr-4 text-slate-400">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 pr-4 text-white">{{ $p->brand }} {{ $p->model }} <span class="text-slate-500">{{ $p->storage_gb }} GB</span></td>
                            <td class="py-3 pr-4"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $badge[$p->status] ?? '' }}">{{ $labelStatus[$p->status] ?? $p->status }}</span></td>
                            <td class="py-3 pr-4 text-right text-white">{{ $p->recommended_price ? 'Rp' . number_format($p->recommended_price, 0, ',', '.') : '-' }}</td>
                            <td class="py-3 text-right">
                                @if ($detail)
                                    <a href="{{ route('admin.prediksi.show', $p) }}" class="text-sm text-slate-500 text-accent-400 hover:underline">Detail</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-slate-500">Belum ada prediksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection