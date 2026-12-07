<?php

namespace App\Http\Controllers\Admin;

use App\Models\Merek;
use Illuminate\Validation\Rule;

class MerekController extends CmsController
{
    protected function model(): string
    {
        return Merek::class;
    }

    protected function rute(): string
    {
        return 'admin.beranda.merek';
    }

    protected function judul(): string
    {
        return 'Merek "Segera"';
    }

    protected function fields(): array
    {
        return array_merge([
            ['name' => 'name', 'label' => 'Nama merek', 'type' => 'text', 'rules' => ['required', 'string', 'max:60'],
             'help' => 'Hanya untuk merek yang BELUM didukung. Merek yang sudah ada di katalog Random Forest tampil otomatis sebagai tersedia.'],
        ], $this->fieldDasar());
    }

    protected function kolom(): array
    {
        return [
            ['nama' => 'name', 'label' => 'Merek'],
            ['nama' => 'sort_order', 'label' => 'Urutan'],
            ['nama' => 'is_active', 'label' => 'Tampil', 'jenis' => 'bool'],
        ];
    }

    protected function aturanKhusus(?string $id): array
    {
        return ['name' => [Rule::unique('merek', 'name')->ignore($id)]];
    }
}