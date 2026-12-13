@extends('layouts.admin')
@section('title', $judul)

@section('content')
@php
    $kelasInput = 'mt-2 w-full rounded-lg border border-white/10 bg-ink-900 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-accent-400 focus:outline-none focus:ring-1 focus:ring-accent-400';
@endphp

<p class="max-w-2xl text-sm text-slate-400">
    Yang tampil di sini adalah teks yang sedang dipakai di situs. Mengosongkan satu kolom mengembalikannya ke teks bawaan.
</p>

<form method="POST" action="{{ $aksi }}" enctype="multipart/form-data" class="mt-6 max-w-2xl space-y-5 rounded-2xl border border-white/5 bg-ink-800/80 p-4">
    @csrf
    @method('PUT')

    @foreach ($fields as $f)
        @php $nama = $f['name']; @endphp
        <div>
            <label class="block text-xs font-medium text-slate-300" for="f-{{ $nama }}">{{ $f['label'] }}</label>
            @if (($f['type'] ?? 'text') === 'textarea')
                <textarea id="f-{{ $nama }}" name="{{ $nama }}" rows="4" class="{{ $kelasInput }}">{{ old($nama, $nilai[$nama] ?? '') }}</textarea>
            @elseif (($f['type'] ?? 'text') === 'image')
                @if (! empty($nilai[$nama]))
                    <img src="{{ asset('storage/' . $nilai[$nama]) }}" alt="Gambar saat ini" class="mt-2 size-32 rounded-xl object-cover">
                @endif
                <input id="f-{{ $nama }}" type="file" name="{{ $nama }}" accept="image/jpeg,image/png,image/webp"
                       class="mt-2 block w-full text-sm text-slate-300 file:mr-4 file:rounded-full file:border-0 file:bg-ink-700 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-slate-100 hover:file:bg-ink-600">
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
            class="rounded-xl bg-blue-700 hover:bg-blue-500 px-6 py-2 text-sm font-semibold text-white shadow-lg transition">
        Simpan
    </button>
</form>
@endsection