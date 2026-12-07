<?php

namespace App\Http\Controllers\Admin;

use App\Models\Statistik;

class StatistikController extends CmsController
{
    protected function model(): string
    {
        return Statistik::class;
    }

    protected function rute(): string
    {
        return 'admin.beranda.statistik';
    }

    protected function judul(): string
    {
        return 'Statistik Beranda';
    }

    protected function fields(): array
    {
        return array_merge([
            ['name' => 'icon', 'label' => 'Ikon', 'type' => 'icon', 'rules' => ['required', 'string']],
            ['name' => 'label', 'label' => 'Keterangan', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
            ['name' => 'value_source', 'label' => 'Sumber angka', 'type' => 'select', 'rules' => ['required', 'in:manual,catalog_models,dataset_rows,avg_duration'],
             'options' => ['manual' => 'Isi manual', 'catalog_models' => 'Otomatis: jumlah model di katalog Random Forest', 'dataset_rows' => 'Otomatis: jumlah baris data latih Random Forest', 'avg_duration' => 'Otomatis: rata-rata waktu proses prediksi'],
             'help' => 'Disarankan memakai sumber otomatis agar angka selalu sesuai kenyataan.'],
            ['name' => 'manual_value', 'label' => 'Angka manual', 'type' => 'text', 'rules' => ['required_if:value_source,manual', 'nullable', 'string', 'max:40'],
             'help' => 'Hanya dipakai bila sumber angka = Isi manual.'],
        ], $this->fieldDasar());
    }

    protected function kolom(): array
    {
        return [
            ['nama' => 'icon', 'label' => 'Ikon', 'jenis' => 'ikon'],
            ['nama' => 'label', 'label' => 'Keterangan'],
            ['nama' => 'value_source', 'label' => 'Sumber', 'jenis' => 'peta', 'peta' => ['manual' => 'Manual', 'catalog_models' => 'Jumlah model (otomatis)', 'dataset_rows' => 'Baris data (otomatis)', 'avg_duration' => 'Waktu proses (otomatis)']],
            ['nama' => 'manual_value', 'label' => 'Angka manual'],
            ['nama' => 'is_active', 'label' => 'Tampil', 'jenis' => 'bool'],
        ];
    }
}