@extends('layouts.admin')
@section('title', 'Status Layanan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-slate-400">Diperiksa pada {{ $diperiksa->format('d/m/Y H:i:s') }}. Pemeriksaan memanggil <code class="text-slate-300">/health</code> tiap layanan.</p>
    <a href="{{ route('admin.status-layanan') }}" class="inline-flex items-center gap-2 rounded-full bg-ink-700 px-4 py-2 text-xs font-semibold text-slate-200 hover:bg-ink-600">
        <x-icon name="refresh-cw" size="size-3.5" /> Periksa ulang
    </a>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    @foreach ($layanan as $l)
        @php $h = $l['health']; @endphp
        <section class="rounded-2xl border bg-ink-800/80 p-6 {{ $l['hidup'] ? 'border-emerald-400/20' : 'border-red-500/30' }}">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-white">{{ $l['nama'] }}</h2>
                    <p class="text-xs text-slate-500">{{ $l['peran'] }}</p>
                </div>
                <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $l['hidup'] ? 'bg-emerald-400/10 text-emerald-300' : 'bg-red-500/10 text-red-300' }}">
                    <span class="size-2 rounded-full {{ $l['hidup'] ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                    {{ $l['hidup'] ? 'Aktif' : 'Mati' }}
                </span>
            </div>
            <p class="mt-3 break-all text-xs text-slate-500">{{ $l['url'] }}</p>

            @if (! $l['hidup'])
                <p class="mt-4 rounded-lg border border-red-500/30 bg-red-500/10 px-3 py-2 text-xs text-red-300">{{ $l['error'] }}</p>
            @else
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-slate-400">Model dimuat</dt>
                        <dd class="font-medium {{ ($h['model_loaded'] ?? true) ? 'text-white' : 'text-red-300' }}">{{ array_key_exists('model_loaded', $h) ? ($h['model_loaded'] ? 'Ya' : 'Belum') : '-' }}</dd></div>
                    @if (! empty($h['model_version']))
                        <div class="flex justify-between gap-3"><dt class="text-slate-400">Versi</dt><dd class="break-all text-right font-medium text-white">{{ $h['model_version'] }}</dd></div>
                    @endif
                    @if (! empty($h['trained_at']))
                        <div class="flex justify-between gap-3"><dt class="text-slate-400">Dilatih</dt><dd class="font-medium text-white">{{ $h['trained_at'] }}</dd></div>
                    @endif
                    @if (isset($h['n_rows']))
                        <div class="flex justify-between gap-3"><dt class="text-slate-400">Baris data latih</dt><dd class="font-medium text-white">{{ number_format($h['n_rows'], 0, ',', '.') }}</dd></div>
                    @endif
                    @if (! empty($h['device']))
                        <div class="flex justify-between gap-3"><dt class="text-slate-400">Perangkat</dt><dd class="font-medium text-white">{{ $h['device'] }}</dd></div>
                    @endif
                    @if (isset($h['n_rules']))
                        <div class="flex justify-between gap-3"><dt class="text-slate-400">Jumlah aturan</dt><dd class="font-medium text-white">{{ $h['n_rules'] }}</dd></div>
                    @endif
                </dl>

                @if (! empty($h['peringatan_model']))
                    <div class="mt-4 rounded-lg border border-amber-400/30 bg-amber-400/10 px-3 py-3 text-xs text-amber-200">
                        <p class="font-semibold">Peringatan model</p>
                        <ul class="mt-1 list-inside list-disc space-y-1">
                            @foreach ($h['peringatan_model'] as $w)
                                <li>{{ $w }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endif
        </section>
    @endforeach
</div>
@endsection