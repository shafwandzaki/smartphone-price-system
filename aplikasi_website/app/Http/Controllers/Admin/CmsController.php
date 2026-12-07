<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Dasar untuk semua pengelola daftar konten (FAQ, fitur, langkah, misi, dst.).
 * Controller turunan cukup mendefinisikan model, rute, judul, field formulir, dan kolom tabel.
 */
abstract class CmsController extends Controller
{
    /** Ikon yang tersedia (harus ada di components/icon.blade.php). */
    public const IKON = [
        'cpu' => 'Chip', 'sliders' => 'Penggeser', 'smartphone' => 'Ponsel', 'clock' => 'Jam',
        'camera' => 'Kamera', 'tag' => 'Label harga', 'layers' => 'Lapisan', 'zap' => 'Kilat',
        'file-text' => 'Dokumen', 'check-circle' => 'Centang', 'lock' => 'Gembok', 'users' => 'Orang',
        'refresh-cw' => 'Muat ulang', 'eye' => 'Mata',
    ];

    /** @return class-string<Model> */
    abstract protected function model(): string;

    /** Awalan nama rute, mis. admin.beranda.faq */
    abstract protected function rute(): string;

    abstract protected function judul(): string;

    /** Definisi field: name, label, type (text|textarea|number|select|icon|tags|image|checkbox), rules, help, options, dir. */
    abstract protected function fields(): array;

    /** Kolom tabel daftar: nama, label, jenis (teks|bool|ikon|peta|tags), batas, peta. */
    abstract protected function kolom(): array;

    /** Aturan tambahan per field yang butuh id (mis. unique). */
    protected function aturanKhusus(?string $id): array
    {
        return [];
    }

    /** Field urutan dan status yang sama untuk semua daftar. */
    protected function fieldDasar(): array
    {
        return [
            ['name' => 'sort_order', 'label' => 'Urutan tampil', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:65000'],
             'help' => 'Angka kecil tampil lebih dulu. Kosongkan untuk menaruhnya di urutan terakhir.'],
            ['name' => 'is_active', 'label' => 'Tampilkan di situs', 'type' => 'checkbox', 'rules' => ['boolean']],
        ];
    }

    public function index(): View
    {
        $model = $this->model();

        return view('admin.cms.index', [
            'judul' => $this->judul(),
            'rute' => $this->rute(),
            'kolom' => $this->kolom(),
            'baris' => $model::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->formulir(null);
    }

    public function store(Request $request): RedirectResponse
    {
        $model = $this->model();
        $model::create($this->bersihkan($request, null, null));
        SiteContent::lupakan();

        return redirect()->route($this->rute() . '.index')->with('status', $this->judul() . ' berhasil ditambahkan.');
    }

    public function edit(string $id): View
    {
        return $this->formulir($this->model()::findOrFail($id));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $item = $this->model()::findOrFail($id);
        $item->update($this->bersihkan($request, $id, $item));
        SiteContent::lupakan();

        return redirect()->route($this->rute() . '.index')->with('status', $this->judul() . ' berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $item = $this->model()::findOrFail($id);

        foreach ($this->fields() as $f) {
            if (($f['type'] ?? '') === 'image' && $item->{$f['name']}) {
                Storage::disk('public')->delete($item->{$f['name']});
            }
        }
        $item->delete();
        SiteContent::lupakan();

        return redirect()->route($this->rute() . '.index')->with('status', $this->judul() . ' berhasil dihapus.');
    }

    private function formulir(?Model $item): View
    {
        return view('admin.cms.form', [
            'judul' => $this->judul(),
            'rute' => $this->rute(),
            'fields' => $this->fields(),
            'item' => $item,
            'ikon' => self::IKON,
        ]);
    }

    private function aturan(?string $id): array
    {
        $aturan = [];
        foreach ($this->fields() as $f) {
            $r = $f['rules'] ?? ['nullable'];
            if (($f['type'] ?? '') === 'icon') {
                $r[] = Rule::in(array_keys(self::IKON));
            }
            $aturan[$f['name']] = $r;
        }
        foreach ($this->aturanKhusus($id) as $nama => $tambahan) {
            $aturan[$nama] = array_merge($aturan[$nama] ?? [], $tambahan);
        }

        return $aturan;
    }

    /** Memvalidasi input, lalu mengubah tags menjadi array dan menyimpan unggahan gambar. */
    private function bersihkan(Request $request, ?string $id, ?Model $item): array
    {
        $request->merge(['is_active' => $request->boolean('is_active')]);   // kotak centang kosong = tidak terkirim
        $data = $request->validate($this->aturan($id));

        foreach ($this->fields() as $f) {
            $nama = $f['name'];
            switch ($f['type'] ?? 'text') {
                case 'tags':
                    $data[$nama] = array_values(array_filter(array_map('trim', explode(',', (string) ($data[$nama] ?? '')))));
                    break;
                case 'image':
                    unset($data[$nama]);            // tanpa unggahan baru, gambar lama dipertahankan
                    if ($request->hasFile($nama)) {
                        if ($item && $item->{$nama}) {
                            Storage::disk('public')->delete($item->{$nama});
                        }
                        $data[$nama] = $request->file($nama)->store($f['dir'] ?? 'cms', 'public');
                    }
                    break;
            }
        }

        if (($data['sort_order'] ?? null) === null) {
            $model = $this->model();
            $data['sort_order'] = $item?->sort_order ?? ((int) $model::max('sort_order') + 1);
        }

        return $data;
    }
}