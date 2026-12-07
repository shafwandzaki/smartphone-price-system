@extends('layouts.admin')
@section('title', ($item ? 'Ubah ' : 'Tambah ') . $judul)

@section('content')
@php
    $mengubah = $item !== null;
    $aksi = $mengubah ? route($rute . '.update', $item->id) : route($rute . '.store');
    $kelasInput = 'mt-2 w-full rounded-lg border border-white/10 bg-ink-900 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-accent-400 focus:outline-none focus:ring-1 focus:ring-accent-400';
@endphp

<a href="{{ route($rute . '.index') }}" class="text-sm text-slate-400 hover:text-white">&larr; Kembali ke daftar</a>

<form method="POST" action="{{ $aksi }}" enctype="multipart/form-data"
      class="mt-4 max-w-2xl space-y-5 rounded-2xl border border-white/5 bg-ink-800/80 p-6">
    @csrf
    @if ($mengubah)
        @method('PUT')
    @endif

    @foreach ($fields as $f)
        @php
            $nama = $f['name'];
            $jenis = $f['type'] ?? 'text';
            $nilai = old($nama, $item?->{$nama});
        @endphp
        <div>
            @if ($jenis === 'checkbox')
                <label class="flex items-center gap-3 text-sm text-slate-200">
                    <input type="checkbox" name="{{ $nama }}" value="1" @checked(old($nama, $item?->{$nama} ?? true))
                           class="size-4 rounded border-white/20 bg-ink-900">
                    {{ $f['label'] }}
                </label>
            @else
                <label class="block text-xs font-medium text-slate-300" for="f-{{ $nama }}">
                    {{ $f['label'] }}@if (in_array('required', $f['rules'] ?? [], true)) <span class="text-red-400">*</span>@endif
                </label>

                @if ($jenis === 'textarea')
                    <textarea id="f-{{ $nama }}" name="{{ $nama }}" rows="4" class="{{ $kelasInput }}">{{ $nilai }}</textarea>
                @elseif ($jenis === 'select')
                    <select id="f-{{ $nama }}" name="{{ $nama }}" class="{{ $kelasInput }}">
                        @foreach ($f['options'] as $nilaiOpsi => $labelOpsi)
                            <option value="{{ $nilaiOpsi }}" @selected((string) $nilai === (string) $nilaiOpsi)>{{ $labelOpsi }}</option>
                        @endforeach
                    </select>
                @elseif ($jenis === 'icon')
                    <select id="f-{{ $nama }}" name="{{ $nama }}" class="{{ $kelasInput }}">
                        <option value="">Pilih ikon</option>
                        @foreach ($ikon as $kode => $labelIkon)
                            <option value="{{ $kode }}" @selected($nilai === $kode)>{{ $labelIkon }} ({{ $kode }})</option>
                        @endforeach
                    </select>
                @elseif ($jenis === 'number')
                    <input id="f-{{ $nama }}" type="number" name="{{ $nama }}" min="0" value="{{ $nilai }}" class="{{ $kelasInput }}">
                @elseif ($jenis === 'tags')
                    <input id="f-{{ $nama }}" type="text" name="{{ $nama }}" value="{{ is_array($nilai) ? implode(', ', $nilai) : $nilai }}" class="{{ $kelasInput }}">
                @elseif ($jenis === 'image')
                    @if ($item && $item->{$nama})
                        <img src="{{ asset('storage/' . $item->{$nama}) }}" alt="Foto saat ini" class="mt-2 size-24 rounded-xl object-cover">
                    @endif
                    <input id="f-{{ $nama }}" type="file" name="{{ $nama }}" accept="image/jpeg,image/png,image/webp"
                           class="mt-2 block w-full text-sm text-slate-300 file:mr-4 file:rounded-full file:border-0 file:bg-ink-700 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-slate-100 hover:file:bg-ink-600">
                @else
                    <input id="f-{{ $nama }}" type="text" name="{{ $nama }}" value="{{ $nilai }}" class="{{ $kelasInput }}">
                @endif
            @endif

            @if (! empty($f['help']))
                <p class="mt-1.5 text-xs text-slate-500">{{ $f['help'] }}</p>
            @endif
            @error($nama)
                <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>
    @endforeach

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="rounded-full bg-linear-to-b from-accent-400 to-accent-500 px-6 py-2.5 text-sm font-semibold text-ink-950 shadow-lg shadow-accent-500/25 transition hover:brightness-110">
            Simpan
        </button>
        <a href="{{ route($rute . '.index') }}" class="text-sm text-slate-400 hover:text-white">Batal</a>
    </div>
</form>
@endsection