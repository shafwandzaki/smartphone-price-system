@extends('layouts.app')
@section('title', 'Hasil Rekomendasi')

@section('content')
<section class="mx-auto max-w-3xl px-6 py-20">
    <h1 class="text-center text-3xl font-bold text-white">Data Tersimpan</h1>
    <p class="mt-2 text-center text-sm text-slate-400">{{ $prediksi->brand }} {{ $prediksi->model }} &middot; {{ $prediksi->ram_gb }}/{{ $prediksi->storage_gb }} GB</p>

    <div class="card mt-10 divide-y divide-white/5 text-sm">
        @foreach ([
            'Status' => $prediksi->status,
            'Lama pemakaian' => $prediksi->service_life_months . ' bulan',
            'Battery health' => $prediksi->battery_health ? $prediksi->battery_health . '%' : '-',
            'Garansi resmi' => $prediksi->has_warranty ? 'Ya' : 'Tidak',
            'Kotak asli' => $prediksi->has_box ? 'Ya' : 'Tidak',
            'Aksesoris bawaan' => $prediksi->has_accessories ? 'Ya' : 'Tidak',
            'Jumlah foto' => $prediksi->foto->count() . ' (layar depan: ' . $prediksi->foto->where('side', 'front')->count() . ')',
        ] as $label => $value)
            <div class="flex justify-between px-5 py-3">
                <span class="text-slate-400">{{ $label }}</span>
                <span class="font-medium text-white">{{ $value }}</span>
            </div>
        @endforeach
    </div>

    <p class="mt-6 rounded-lg bg-ink-700/50 px-4 py-3 text-center text-xs text-slate-300">
        Halaman sementara: pemrosesan RF, CNN, dan Fuzzy dihubungkan pada langkah berikutnya.
    </p>
    <div class="mt-8 text-center">
        <a href="{{ route('prediksi.create') }}" class="btn-primary">Kembali Prediksi</a>
    </div>
</section>
@endsection