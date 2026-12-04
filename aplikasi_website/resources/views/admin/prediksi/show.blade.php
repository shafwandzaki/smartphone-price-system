@extends('layouts.admin')
@section('title', 'Detail Prediksi')

@section('content')
@php
    $rp = fn ($v) => $v === null ? '-' : 'Rp' . number_format($v, 0, ',', '.');
    $ya = fn ($v) => $v ? 'Ya' : 'Tidak';
    $badge = ['completed' => 'bg-emerald-400/10 text-emerald-300', 'failed' => 'bg-red-500/10 text-red-300', 'processing' => 'bg-amber-400/10 text-amber-200'];
    $labelStatus = ['completed' => 'Selesai', 'failed' => 'Gagal', 'processing' => 'Diproses'];
    $layanan = ['rf' => 'Random Forest', 'cnn' => 'CNN', 'fuzzy' => 'Fuzzy Mamdani'];
    $sisi = ['front' => 'Layar depan', 'back' => 'Belakang', 'other' => 'Lainnya'];
    $skor = $p->condition_score !== null ? (float) $p->condition_score : null;
    $json = fn ($v) => json_encode($v, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
@endphp

<a href="{{ route('admin.prediksi.index') }}" class="text-sm text-slate-400 hover:text-white">&larr; Riwayat Prediksi</a>

<div class="mt-4 flex flex-wrap items-start justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-white">{{ $p->brand }} {{ $p->model }} <span class="text-accent-400">{{ $p->ram_gb }}/{{ $p->storage_gb }} GB</span></h2>
        <p class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
            <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $badge[$p->status] ?? '' }}">{{ $labelStatus[$p->status] ?? $p->status }}</span>
            <span>{{ $p->created_at->format('d/m/Y H:i:s') }}</span>
            <span>Durasi {{ $p->duration_ms ? number_format($p->duration_ms / 1000, 1, ',', '.') . ' dtk' : '-' }}</span>
            <span class="font-mono">{{ $p->uuid }}</span>
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2" x-data="{ buka: false }">
        <a href="{{ route('prediksi.show', $p) }}" target="_blank" class="rounded-full bg-ink-700 px-4 py-2 text-xs font-semibold text-slate-200 hover:bg-ink-600">Lihat halaman pengguna</a>
        <form method="POST" action="{{ route('admin.prediksi.ulang', $p) }}">
            @csrf
            <button type="submit" class="rounded-full bg-ink-700 px-4 py-2 text-xs font-semibold text-slate-200 hover:bg-ink-600">Proses ulang</button>
        </form>
        <button type="button" @click="buka = true" class="rounded-full bg-red-500/15 px-4 py-2 text-xs font-semibold text-red-300 hover:bg-red-500/25">Hapus</button>

        <div x-show="buka" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4" @keydown.escape.window="buka = false">
            <div class="w-full max-w-md rounded-2xl border border-white/10 bg-ink-800 p-6" @click.outside="buka = false">
                <h3 class="text-lg font-semibold text-white">Hapus prediksi ini?</h3>
                <p class="mt-2 text-sm text-slate-400">Data prediksi, foto di penyimpanan, dan log API-nya akan dihapus permanen.</p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="buka = false" class="rounded-full bg-ink-700 px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-ink-600">Batal</button>
                    <form method="POST" action="{{ route('admin.prediksi.destroy', $p) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-400">Ya, hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($p->status === 'failed' && $p->error_message)
    <p class="mt-6 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">{{ $p->error_message }}</p>
@endif

{{-- ============================== HASIL ============================== --}}
<div class="mt-8 grid gap-4 md:grid-cols-3">
    <div class="rounded-2xl border border-white/5 bg-ink-800/80 p-5">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Harga pasar (Random Forest)</p>
        <p class="mt-2 text-2xl font-extrabold text-white">{{ $rp($p->market_price) }}</p>
        <p class="mt-1 text-xs text-slate-500">Kisaran {{ $rp($p->market_price_min) }} - {{ $rp($p->market_price_max) }}</p>
    </div>
    <div class="rounded-2xl border border-white/5 bg-ink-800/80 p-5">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Kondisi fisik (CNN)</p>
        <p class="mt-2 text-2xl font-extrabold text-white">{{ $skor !== null ? number_format($skor, 2, ',', '.') . ' / 100' : '-' }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $p->condition_category ?? '-' }}{{ $p->detected_damage ? ' · ' . implode(', ', $p->detected_damage) : '' }}</p>
    </div>
    <div class="rounded-2xl border border-white/5 bg-ink-800/80 p-5">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Rekomendasi (Fuzzy)</p>
        <p class="mt-2 text-2xl font-extrabold text-accent-400">{{ $rp($p->recommended_price) }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $p->fuzzy_ratio !== null ? $p->fuzzy_ratio . '% dari harga pasar' : '-' }} &middot; kisaran {{ $rp($p->recommended_price_min) }} - {{ $rp($p->recommended_price_max) }}</p>
    </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    {{-- Input --}}
    <section class="rounded-2xl border border-white/5 bg-ink-800/80 p-5">
        <h3 class="font-semibold text-white">Spesifikasi input</h3>
        <dl class="mt-4 space-y-2 text-sm">
            @foreach ([
                'Merek / model' => $p->brand . ' ' . $p->model,
                'RAM / memori' => $p->ram_gb . ' GB / ' . $p->storage_gb . ' GB',
                'Lama pemakaian' => $p->service_life_months . ' bulan',
                'Battery health' => $p->battery_health ? $p->battery_health . '%' : '-',
                'Garansi resmi' => $ya($p->has_warranty),
                'Kotak asli' => $ya($p->has_box),
                'Aksesoris bawaan' => $ya($p->has_accessories),
                'Sesi' => \Illuminate\Support\Str::limit($p->session_id, 12, '…'),
            ] as $label => $nilai)
                <div class="flex justify-between gap-3"><dt class="text-slate-400">{{ $label }}</dt><dd class="text-right font-medium text-white">{{ $nilai }}</dd></div>
            @endforeach
        </dl>
        <p class="mt-4 border-t border-white/5 pt-3 text-[11px] leading-relaxed text-slate-500">
            RF {{ $p->rf_version ?? '-' }}<br>CNN {{ $p->cnn_version ?? '-' }}<br>Fuzzy {{ $p->fuzzy_version ?? '-' }}
        </p>
    </section>

    {{-- Foto --}}
    <section class="rounded-2xl border border-white/5 bg-ink-800/80 p-5 lg:col-span-2">
        <h3 class="font-semibold text-white">Foto ({{ $p->foto->count() }})</h3>
        <div class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-3">
            @forelse ($p->foto as $f)
                <figure class="overflow-hidden rounded-xl border border-white/5 bg-ink-900">
                    <a href="{{ route('admin.prediksi.foto', [$p, $f]) }}" target="_blank">
                        <img src="{{ route('admin.prediksi.foto', [$p, $f]) }}" alt="Foto {{ $f->upload_order + 1 }}" loading="lazy" class="aspect-4/3 w-full object-cover">
                    </a>
                    <figcaption class="space-y-1 p-3 text-xs">
                        <p class="flex items-center justify-between">
                            <span class="font-semibold text-white">{{ $sisi[$f->side] ?? $f->side }}</span>
                            <span class="{{ $f->used_in_score ? 'text-emerald-300' : 'text-slate-500' }}">{{ $f->used_in_score ? 'dinilai' : 'tidak dinilai' }}</span>
                        </p>
                        <p class="text-slate-400">Skor: {{ $f->condition_score !== null ? number_format((float) $f->condition_score, 2, ',', '.') : '-' }}</p>
                        @if ($f->cnn_probabilities)
                            <p class="text-[11px] leading-relaxed text-slate-500">
                                @foreach ($f->cnn_probabilities as $kelas => $prob)
                                    {{ $kelas }} {{ round($prob * 100) }}%@if (! $loop->last) · @endif
                                @endforeach
                            </p>
                        @endif
                        <p class="truncate text-[11px] text-slate-600" title="{{ $f->original_name }}">{{ $f->original_name }}</p>
                    </figcaption>
                </figure>
            @empty
                <p class="col-span-full text-sm text-slate-500">Tidak ada foto.</p>
            @endforelse
        </div>
    </section>
</div>

{{-- Aturan fuzzy + peringatan --}}
<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <section class="rounded-2xl border border-white/5 bg-ink-800/80 p-5">
        <h3 class="font-semibold text-white">Aturan fuzzy aktif</h3>
        <ul class="mt-4 space-y-2 text-sm">
            @forelse ($p->active_rules ?? [] as $a)
                <li class="flex items-center justify-between gap-4 rounded-lg bg-ink-900/60 px-4 py-2.5">
                    <span class="font-mono text-xs text-slate-300">{{ $a['aturan'] ?? '-' }}</span>
                    <span class="shrink-0 text-xs text-slate-400">{{ number_format((float) ($a['kekuatan'] ?? 0), 3, ',', '.') }}</span>
                </li>
            @empty
                <li class="text-slate-500">Tidak ada.</li>
            @endforelse
        </ul>
    </section>
    <section class="rounded-2xl border border-white/5 bg-ink-800/80 p-5">
        <h3 class="font-semibold text-white">Peringatan</h3>
        <ul class="mt-4 list-inside list-disc space-y-1 text-sm text-amber-200">
            @forelse ($p->warnings ?? [] as $w)
                <li>{{ $w }}</li>
            @empty
                <li class="list-none text-slate-500">Tidak ada.</li>
            @endforelse
        </ul>
    </section>
</div>

{{-- Panggilan API --}}
<section class="mt-6 rounded-2xl border border-white/5 bg-ink-800/80 p-5">
    <h3 class="font-semibold text-white">Panggilan API</h3>
    <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[40rem] text-left text-sm">
            <thead class="text-[11px] uppercase tracking-wider text-slate-500">
                <tr><th class="pb-3 pr-4 font-semibold">Waktu</th><th class="pb-3 pr-4 font-semibold">Layanan</th><th class="pb-3 pr-4 font-semibold">Hasil</th><th class="pb-3 pr-4 text-right font-semibold">Durasi</th><th class="pb-3 font-semibold">Keterangan</th></tr>
            </thead>
            <tbody class="divide-y divide-white/5 align-top">
                @forelse ($p->apiLogs as $l)
                    <tr>
                        <td class="whitespace-nowrap py-3 pr-4 text-slate-400">{{ $l->created_at->format('H:i:s') }}</td>
                        <td class="py-3 pr-4 text-white">{{ $layanan[$l->service] ?? $l->service }}</td>
                        <td class="py-3 pr-4"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $l->success ? 'bg-emerald-400/10 text-emerald-300' : 'bg-red-500/10 text-red-300' }}">{{ $l->success ? 'Sukses' : 'Gagal' }}{{ $l->status_code ? ' · ' . $l->status_code : '' }}</span></td>
                        <td class="whitespace-nowrap py-3 pr-4 text-right text-slate-300">{{ $l->duration_ms !== null ? number_format($l->duration_ms, 0, ',', '.') . ' ms' : '-' }}</td>
                        <td class="py-3 text-xs text-slate-400">
                            @if ($l->error)<p class="mb-1 text-red-300">{{ $l->error }}</p>@endif
                            <details>
                                <summary class="cursor-pointer text-accent-400">Lihat payload</summary>
                                <p class="mt-2 font-semibold text-slate-300">Request</p>
                                <pre class="mt-1 max-h-60 overflow-auto rounded-lg bg-ink-900 p-3 text-[11px] text-slate-300">{{ $json($l->request_payload) }}</pre>
                                <p class="mt-2 font-semibold text-slate-300">Response</p>
                                <pre class="mt-1 max-h-60 overflow-auto rounded-lg bg-ink-900 p-3 text-[11px] text-slate-300">{{ $json($l->response_payload) }}</pre>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-slate-500">Belum ada log.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection