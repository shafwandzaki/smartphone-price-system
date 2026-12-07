@extends('layouts.admin')
@section('title', 'Log API')

@section('content')
@php
    $nama = ['rf' => 'Random Forest', 'cnn' => 'CNN', 'fuzzy' => 'Fuzzy Mamdani'];
    $inputKelas = 'mt-1.5 rounded-lg border border-white/10 bg-ink-900 px-3 py-2 text-sm text-white focus:border-accent-400 focus:outline-none focus:ring-1 focus:ring-accent-400';
    $json = fn ($v) => json_encode($v, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
@endphp

<div class="grid gap-4 md:grid-cols-3">
    @foreach ($nama as $kunci => $label)
        @php $r = $ringkasan[$kunci] ?? null; @endphp
        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <p class="text-sm font-semibold text-white">{{ $label }}</p>
            @if ($r)
                <p class="mt-3 text-2xl font-extrabold text-white">{{ number_format($r->total, 0, ',', '.') }} <span class="text-sm font-medium text-slate-400">panggilan</span></p>
                <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-400">
                    <span>Sukses <span class="font-semibold text-white">{{ $r->total ? round($r->sukses / $r->total * 100) : 0 }}%</span></span>
                    <span>Rata-rata <span class="font-semibold text-white">{{ number_format($r->rata_ms, 0, ',', '.') }} ms</span></span>
                    <span>Terlama <span class="font-semibold text-white">{{ number_format($r->maks_ms, 0, ',', '.') }} ms</span></span>
                </div>
            @else
                <p class="mt-3 text-sm text-slate-500">Belum ada data.</p>
            @endif
        </div>
    @endforeach
</div>

<form method="GET" action="{{ route('admin.api-log.index') }}" class="mt-8 flex flex-wrap items-end gap-3">
    <div>
        <label class="block text-xs font-medium text-slate-400" for="service">Layanan</label>
        <select id="service" name="service" class="{{ $inputKelas }}">
            <option value="">Semua</option>
            @foreach ($nama as $kunci => $label)
                <option value="{{ $kunci }}" @selected(($filter['service'] ?? '') === $kunci)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-slate-400" for="hasil">Hasil</label>
        <select id="hasil" name="hasil" class="{{ $inputKelas }}">
            <option value="">Semua</option>
            <option value="sukses" @selected(($filter['hasil'] ?? '') === 'sukses')>Sukses</option>
            <option value="gagal" @selected(($filter['hasil'] ?? '') === 'gagal')>Gagal</option>
        </select>
    </div>
    <button type="submit" class="rounded-xl bg-white px-6 py-2 text-sm font-semibold text-black hover:bg-white/50">Cek</button>
    @if (filled($filter['service'] ?? null) || filled($filter['hasil'] ?? null))
        <a href="{{ route('admin.api-log.index') }}" class="py-2 text-sm font-semibold text-white hover:text-slate-400">Reset</a>
    @endif
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-white/5 bg-ink-800/80 custom-scrollbar">
    <table class="w-full min-w-208 text-left text-sm">
        <thead class="border-b border-white/5 text-[11px] uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-4 py-3 font-semibold">Waktu</th>
                <th class="px-4 py-3 font-semibold">Layanan</th>
                <th class="px-4 py-3 font-semibold">Hasil</th>
                <th class="px-4 py-3 text-right font-semibold">Durasi</th>
                <th class="px-4 py-3 font-semibold">Prediksi</th>
                <th class="px-4 py-3 font-semibold">Keterangan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5 align-top">
            @forelse ($log as $l)
                <tr class="hover:bg-ink-700/30">
                    <td class="whitespace-nowrap px-4 py-3 text-slate-400">{{ $l->created_at->format('d/m/Y H:i:s') }}</td>
                    <td class="px-4 py-3 text-white">{{ $nama[$l->service] ?? $l->service }}</td>
                    <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $l->success ? 'bg-emerald-400/10 text-emerald-300' : 'bg-red-500/10 text-red-300' }}">{{ $l->success ? 'Sukses' : 'Gagal' }}{{ $l->status_code ? ' · ' . $l->status_code : '' }}</span></td>
                    <td class="whitespace-nowrap px-4 py-3 text-right text-slate-300">{{ $l->duration_ms !== null ? number_format($l->duration_ms, 0, ',', '.') . ' ms' : '-' }}</td>
                    <td class="px-4 py-3 text-xs">
                        @if ($l->prediksi)
                            <a href="{{ route('admin.prediksi.show', $l->prediksi) }}" class="text-white hover:text-blue-400 hover:underline">{{ $l->prediksi->brand }} {{ $l->prediksi->model }}</a>
                        @else
                            <span class="text-slate-600">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-400">
                        @if ($l->error)<p class="mb-1 text-red-300">{{ $l->error }}</p>@endif
                        <details>
                            <summary class="cursor-pointer text-accent-400 hover:text-blue-400">Lihat payload</summary>
                            <p class="mt-2 font-semibold text-slate-300">Request</p>
                            <pre class="mt-1 max-h-60 overflow-auto rounded-lg bg-ink-900 p-3 text-[11px] text-slate-300">{{ $json($l->request_payload) }}</pre>
                            <p class="mt-2 font-semibold text-slate-300">Response</p>
                            <pre class="mt-1 max-h-60 overflow-auto rounded-lg bg-ink-900 p-3 text-[11px] text-slate-300">{{ $json($l->response_payload) }}</pre>
                        </details>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-12 text-center text-slate-500">Tidak ada log yang cocok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<x-pager :paginator="$log" />
@endsection