@extends('layouts.admin')
@section('title', $judul)

@section('content')
@php
    $kelasInput = 'mt-2 w-full rounded-lg border border-white/10 bg-ink-900 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-accent-400 focus:outline-none focus:ring-1 focus:ring-accent-400';
@endphp

<p class="max-w-2xl text-sm text-slate-400">
    Yang tampil di sini adalah teks yang sedang dipakai di situs. Mengosongkan satu kolom mengembalikannya ke teks bawaan.
</p>

<form method="POST" action="{{ $aksi }}" class="mt-6 max-w-2xl space-y-5 rounded-2xl border border-white/5 bg-ink-800/80 p-6">
    @csrf
    @method('PUT')

    @foreach ($fields as $f)
        @php $nama = $f['name']; @endphp
        <div>
            <label class="block text-xs font-medium text-slate-300" for="f-{{ $nama }}">{{ $f['label'] }}</label>
            @if (($f['type'] ?? 'text') === 'textarea')
                <textarea id="f-{{ $nama }}" name="{{ $nama }}" rows="4" class="{{ $kelasInput }}">{{ old($nama, $nilai[$nama] ?? '') }}</textarea>
            @else
                <input id="f-{{ $nama }}" type="text" name="{{ $nama }}" value="{{ old($nama, $nilai[$nama] ?? '') }}" class="{{ $kelasInput }}">
            @endif
            @if (! empty($f['help']))
                <p class="mt-1.5 text-xs text-slate-500">{{ $f['help'] }}</p>
            @endif
            @error($nama)
                <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>
    @endforeach

    <button type="submit"
            class="rounded-full bg-linear-to-b from-accent-400 to-accent-500 px-6 py-2.5 text-sm font-semibold text-ink-950 shadow-lg shadow-accent-500/25 transition hover:brightness-110">
        Simpan
    </button>
</form>
@endsection