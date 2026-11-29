@extends('layouts.app')
@section('title', 'Prediksi')

@section('content')
@php
    $input = 'mt-2 w-full rounded-lg border border-white/10 bg-ink-900 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-accent-400 focus:outline-none focus:ring-1 focus:ring-accent-400 disabled:cursor-not-allowed disabled:opacity-50';
    $label = 'block text-xs font-medium text-slate-300';
    $err = 'mt-1 text-xs text-red-400';
@endphp

<section class="mx-auto max-w-5xl px-6 py-14" @pageshow.window="submitting = false"
         x-data="prediksiForm(@js(['catalogUrl' => route('catalog.index'), 'brand' => old('brand', ''), 'model' => old('model', ''), 'storage' => old('storage_gb', '')]))">

    <span class="pill">RANDOM FOREST &middot; CNN &middot; FUZZY MAMDANI</span>
    <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-white md:text-5xl">
        Formulir Valuasi &amp; <span class="text-accent-400">Prediksi Harga</span>
    </h1>
    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-400">
        Masukkan spesifikasi lengkap dan foto smartphone untuk estimasi harga objektif berbasis data pasar sekunder.
    </p>

    @if ($errors->any())
        <div class="mt-8 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300">
            <p class="font-semibold">Mohon periksa kembali isian Anda:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->unique() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('prediksi.store') }}" enctype="multipart/form-data" class="mt-10 space-y-8"
          @submit="submitting = true">
        @csrf

        {{-- ============================== LANGKAH 1 ============================== --}}
        <div class="card p-6 md:p-8">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="icon-box"><x-icon name="smartphone" /></span>
                    <div>
                        <h2 class="font-semibold text-white">Spesifikasi Teknis Perangkat</h2>
                        <p class="text-xs text-slate-400">Masukkan spesifikasi teknis smartphone Anda</p>
                    </div>
                </div>
                <span class="pill shrink-0">Langkah 1</span>
            </div>

            <p x-show="loading" class="mt-6 text-sm text-slate-400">Memuat daftar model...</p>
            <p x-show="catalogError" x-cloak x-text="catalogError"
               class="mt-6 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300"></p>

            <div class="mt-6 grid gap-5 md:grid-cols-2">
                <div>
                    <label class="{{ $label }}">Merek Smartphone <span class="text-red-400">*</span></label>
                    <select name="brand" x-model="brand" @change="onBrandChange()" required
                            :disabled="loading || !!catalogError" class="{{ $input }}">
                        <option value="">Pilih merek</option>
                        <template x-for="b in brands" :key="b">
                            <option :value="b" x-text="b" :selected="b === brand"></option>
                        </template>
                    </select>
                    @error('brand') <p class="{{ $err }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">Model Smartphone <span class="text-red-400">*</span></label>
                    <select name="model" x-model="model" @change="onModelChange()" required
                            :disabled="!brand" class="{{ $input }}">
                        <option value="">Pilih model</option>
                        <template x-for="m in models" :key="m.model">
                            <option :value="m.model" x-text="m.model" :selected="m.model === model"></option>
                        </template>
                    </select>
                    @error('model') <p class="{{ $err }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">Memori Internal (GB) <span class="text-red-400">*</span></label>
                    <select name="storage_gb" x-model="storage" required :disabled="!model" class="{{ $input }}">
                        <option value="">Pilih memori</option>
                        <template x-for="s in storages" :key="s">
                            <option :value="s" x-text="s + ' GB'" :selected="String(s) === String(storage)"></option>
                        </template>
                    </select>
                    @error('storage_gb') <p class="{{ $err }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">Kapasitas RAM <span class="text-xs text-slate-500">(otomatis dari model)</span></label>
                    <input type="text" readonly :value="ram ? ram + ' GB' : ''" placeholder="Terisi otomatis"
                           class="{{ $input }}">
                </div>

                <div>
                    <label class="{{ $label }}">Lama Pemakaian (Bulan) <span class="text-red-400">*</span></label>
                    <input type="number" name="service_life_months" min="0" max="240" required
                           value="{{ old('service_life_months') }}" placeholder="14" class="{{ $input }}">
                    @error('service_life_months') <p class="{{ $err }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">Battery Health (%) <span class="ml-1 text-[10px] uppercase text-slate-500">Opsional</span></label>
                    <input type="number" name="battery_health" min="1" max="100"
                           value="{{ old('battery_health') }}" placeholder="88" class="{{ $input }}">
                    @error('battery_health') <p class="{{ $err }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">Garansi Resmi Aktif <span class="text-red-400">*</span></label>
                    <select name="has_warranty" required class="{{ $input }}">
                        <option value="">Pilih</option>
                        <option value="ya" @selected(old('has_warranty') === 'ya')>Ya</option>
                        <option value="tidak" @selected(old('has_warranty') === 'tidak')>Tidak</option>
                    </select>
                    @error('has_warranty') <p class="{{ $err }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $label }}">Kelengkapan Kotak (Box Asli) <span class="text-red-400">*</span></label>
                    <select name="has_box" required class="{{ $input }}">
                        <option value="">Pilih</option>
                        <option value="ya" @selected(old('has_box') === 'ya')>Ya</option>
                        <option value="tidak" @selected(old('has_box') === 'tidak')>Tidak</option>
                    </select>
                    @error('has_box') <p class="{{ $err }}">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="{{ $label }}">Aksesoris Bawaan Original (Kabel Bawaan) <span class="text-red-400">*</span></label>
                    <select name="has_accessories" required class="{{ $input }}">
                        <option value="">Pilih</option>
                        <option value="ya" @selected(old('has_accessories') === 'ya')>Ya</option>
                        <option value="tidak" @selected(old('has_accessories') === 'tidak')>Tidak</option>
                    </select>
                    @error('has_accessories') <p class="{{ $err }}">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- ============================== LANGKAH 2 ============================== --}}
        <div class="card p-6 md:p-8">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="icon-box"><x-icon name="camera" /></span>
                    <div>
                        <h2 class="font-semibold text-white">Foto Kondisi Fisik</h2>
                        <p class="text-xs text-slate-400">Unggah foto smartphone (1 sampai 6 foto)</p>
                    </div>
                </div>
                <span class="pill shrink-0">Langkah 2</span>
            </div>

            <div class="mt-6 rounded-lg bg-ink-700/50 px-4 py-3 text-xs leading-relaxed text-slate-300">
                <span class="font-semibold text-white">Panduan:</span>
                ambil foto di tempat terang, lepas casing pelindung, dan gunakan latar belakang polos.
                Format JPG, PNG, atau WebP, maksimal 5 MB per foto. Tandai minimal satu foto sebagai
                <span class="font-semibold text-white">Layar depan</span>; hanya foto layar depan yang dinilai
                kondisinya, foto lain disimpan sebagai pelengkap.
            </div>

            <label class="mt-5 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed px-6 py-12 text-center transition"
                   :class="dragging ? 'border-accent-400 bg-accent-400/5' : 'border-white/10 bg-ink-900/60 hover:border-white/20'"
                   @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="onDrop($event)">
                <x-icon name="camera" size="size-8 text-accent-400" />
                <span class="mt-3 text-sm font-medium text-white">Klik untuk memilih foto, atau seret ke sini</span>
                <span class="mt-1 text-xs text-slate-500" x-text="photos.length + ' dari ' + maxPhotos + ' foto dipilih'"></span>
                <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp"
                       x-ref="fileInput" @change="onPick($event)" class="sr-only">
            </label>

            @if ($errors->any())
                <p class="mt-3 text-xs text-amber-300">Browser tidak menyimpan file yang sudah dipilih. Pilih ulang foto Anda sebelum mengirim.</p>
            @endif
            @error('photos') <p class="{{ $err }}">{{ $message }}</p> @enderror
            @foreach ($errors->get('photos.*') as $messages)
                @foreach ($messages as $message) <p class="{{ $err }}">{{ $message }}</p> @endforeach
            @endforeach
            <p x-show="photoError" x-cloak x-text="photoError" class="{{ $err }}"></p>
            <p x-show="photos.length > 0 && !hasFront" x-cloak class="mt-2 text-xs text-amber-300">
                Tandai minimal satu foto sebagai "Layar depan".
            </p>

            <div class="mt-5 grid grid-cols-2 gap-4 md:grid-cols-3" x-show="photos.length > 0" x-cloak>
                <template x-for="(p, i) in photos" :key="p.url">
                    <div class="overflow-hidden rounded-xl border border-white/5 bg-ink-900">
                        <div class="relative aspect-4/3 bg-ink-950">
                            <img :src="p.url" alt="Pratinjau foto" class="size-full object-cover">
                            <button type="button" @click="remove(i)" aria-label="Hapus foto"
                                    class="absolute right-2 top-2 rounded-full bg-ink-950/80 p-1.5 text-slate-200 hover:bg-red-500/80">
                                <x-icon name="x" size="size-4" />
                            </button>
                        </div>
                        <div class="space-y-2 p-3">
                            <p class="truncate text-xs text-slate-300" x-text="p.file.name"></p>
                            <p class="text-[11px] text-slate-500" x-text="formatSize(p.file.size)"></p>
                            <select x-model="p.side" class="w-full rounded-md border border-white/10 bg-ink-800 px-2 py-1.5 text-xs text-white">
                                <option value="front">Layar depan</option>
                                <option value="back">Bagian belakang</option>
                                <option value="other">Lainnya</option>
                            </select>
                            <input type="hidden" name="sides[]" :value="p.side">
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- ============================== KIRIM ============================== --}}
        <div class="card flex flex-col items-start justify-between gap-5 p-6 md:flex-row md:items-center">
            <button type="submit" :disabled="!canSubmit"
                    class="btn-primary px-10 py-3 text-base disabled:cursor-not-allowed disabled:opacity-50 disabled:shadow-none">
                <svg x-show="submitting" x-cloak class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/>
                    <path d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                </svg>
                <span x-text="submitting ? 'Memproses...' : 'Prediksi'"></span>
            </button>
            <p class="flex max-w-sm items-start gap-2 text-xs leading-relaxed text-slate-400">
                <x-icon name="lock" size="size-4 shrink-0 text-accent-400" />
                Data spesifikasi dan foto Anda hanya digunakan untuk menghitung estimasi nilai.
            </p>
        </div>
    </form>
</section>
@endsection