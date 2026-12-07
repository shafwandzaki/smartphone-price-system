@extends('layouts.admin')
@section('title', $judul)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-slate-400">{{ $baris->count() }} data. Urutan tampil di situs mengikuti kolom "Urutan".</p>
    <a href="{{ route($rute . '.create') }}"
       class="rounded-full bg-linear-to-b from-accent-400 to-accent-500 px-5 py-2 text-sm font-semibold text-ink-950 shadow-lg shadow-accent-500/25 transition hover:brightness-110">
        + Tambah
    </a>
</div>

<div class="mt-6 overflow-x-auto rounded-2xl border border-white/5 bg-ink-800/80">
    <table class="w-full min-w-[40rem] text-left text-sm">
        <thead class="border-b border-white/5 text-[11px] uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-4 py-3 font-semibold">Urutan</th>
                @foreach ($kolom as $k)
                    <th class="px-4 py-3 font-semibold">{{ $k['label'] }}</th>
                @endforeach
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse ($baris as $row)
                <tr class="hover:bg-ink-700/30">
                    <td class="px-4 py-3 text-slate-500">{{ $row->sort_order }}</td>
                    @foreach ($kolom as $k)
                        @php
                            $nilai = data_get($row, $k['nama']);
                            $jenis = $k['jenis'] ?? 'teks';
                        @endphp
                        <td class="px-4 py-3 text-slate-200">
                            @if ($jenis === 'bool')
                                <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $nilai ? 'bg-emerald-400/10 text-emerald-300' : 'bg-ink-700 text-slate-400' }}">{{ $nilai ? 'Ya' : 'Tidak' }}</span>
                            @elseif ($jenis === 'ikon')
                                <span class="inline-flex items-center gap-2"><x-icon :name="$nilai" size="size-4 text-accent-400" /> <span class="text-xs text-slate-400">{{ $nilai }}</span></span>
                            @elseif ($jenis === 'peta')
                                {{ $k['peta'][$nilai] ?? $nilai }}
                            @elseif ($jenis === 'tags')
                                {{ is_array($nilai) ? \Illuminate\Support\Str::limit(implode(', ', $nilai), $k['batas'] ?? 60) : '' }}
                            @else
                                {{ \Illuminate\Support\Str::limit((string) $nilai, $k['batas'] ?? 90) }}
                            @endif
                        </td>
                    @endforeach
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <a href="{{ route($rute . '.edit', $row->id) }}" class="text-xs font-semibold text-accent-400 hover:underline">Ubah</a>
                        <form method="POST" action="{{ route($rute . '.destroy', $row->id) }}" class="ml-3 inline"
                              onsubmit="return confirm('Hapus data ini? Tindakan ini tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-300 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($kolom) + 2 }}" class="px-4 py-12 text-center text-slate-500">Belum ada data. Klik "+ Tambah" untuk membuat yang pertama.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection