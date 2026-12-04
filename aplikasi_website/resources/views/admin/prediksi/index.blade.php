@extends('layouts.admin')
@section('title', 'Riwayat Prediksi')

@section('content')
@php
    $badge = ['completed' => 'bg-emerald-400/10 text-emerald-300', 'failed' => 'bg-red-500/10 text-red-300', 'processing' => 'bg-amber-400/10 text-amber-200'];
    $labelStatus = ['completed' => 'Selesai', 'failed' => 'Gagal', 'processing' => 'Diproses'];
    $inputKelas = 'mt-1.5 rounded-lg border border-white/10 bg-ink-900 px-3 py-2 text-sm text-white focus:border-accent-400 focus:outline-none focus:ring-1 focus:ring-accent-400';
@endphp

<form method="GET" action="{{ route('admin.prediksi.index') }}" class="flex flex-wrap items-end gap-3">
    <div>
        <label class="block text-xs font-medium text-slate-400" for="q">Cari perangkat</label>
        <input id="q" type="text" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="mis. iPhone 15" class="{{ $inputKelas }} w-56">
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-400" for="status">Status</label>
        <select id="status" name="status" class="{{ $inputKelas }}">
            <option value="">Semua</option>
            @foreach ($labelStatus as $nilai => $label)
                <option value="{{ $nilai }}" @selected(($filter['status'] ?? '') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="rounded-full bg-ink-700 px-5 py-2 text-sm font-semibold text-slate-100 hover:bg-ink-600">Terapkan</button>
    @if (filled($filter['q'] ?? null) || filled($filter['status'] ?? null))
        <a href="{{ route('admin.prediksi.index') }}" class="py-2 text-sm text-slate-400 hover:text-white">Reset</a>
    @endif
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-white/5 bg-ink-800/80">
    <table class="w-full min-w-[56rem] text-left text-sm">
        <thead class="border-b border-white/5 text-[11px] uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-4 py-3 font-semibold">Waktu</th>
                <th class="px-4 py-3 font-semibold">Perangkat</th>
                <th class="px-4 py-3 font-semibold">Status</th>
                <th class="px-4 py-3 font-semibold">Kondisi</th>
                <th class="px-4 py-3 text-right font-semibold">Harga pasar</th>
                <th class="px-4 py-3 text-right font-semibold">Rekomendasi</th>
                <th class="px-4 py-3 text-right font-semibold">Durasi</th>
                <th class="px-4 py-3 text-center font-semibold">Foto</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse ($prediksi as $p)
                <tr class="hover:bg-ink-700/30">
                    <td class="whitespace-nowrap px-4 py-3 text-slate-400">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-white">{{ $p->brand }} {{ $p->model }} <span class="text-slate-500">{{ $p->storage_gb }} GB</span></td>
                    <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $badge[$p->status] ?? '' }}">{{ $labelStatus[$p->status] ?? $p->status }}</span></td>
                    <td class="px-4 py-3 text-slate-300">{{ $p->condition_score !== null ? $p->condition_category . ' · ' . number_format((float) $p->condition_score, 0) : '-' }}</td>
                    <td class="px-4 py-3 text-right text-slate-300">{{ $p->market_price ? 'Rp' . number_format($p->market_price, 0, ',', '.') : '-' }}</td>
                    <td class="px-4 py-3 text-right font-medium text-white">{{ $p->recommended_price ? 'Rp' . number_format($p->recommended_price, 0, ',', '.') : '-' }}</td>
                    <td class="px-4 py-3 text-right text-slate-400">{{ $p->duration_ms ? number_format($p->duration_ms / 1000, 1, ',', '.') . ' dtk' : '-' }}</td>
                    <td class="px-4 py-3 text-center text-slate-400">{{ $p->foto_count }}</td>
                    <td class="px-4 py-3 text-right"><a href="{{ route('admin.prediksi.show', $p) }}" class="text-xs font-semibold text-accent-400 hover:underline">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="px-4 py-12 text-center text-slate-500">Tidak ada prediksi yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<x-pager :paginator="$prediksi" />
@endsection