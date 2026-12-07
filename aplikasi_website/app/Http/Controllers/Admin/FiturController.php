<?php

namespace App\Http\Controllers\Admin;

use App\Models\Fitur;

class FiturController extends CmsController
{
    protected function model(): string
    {
        return Fitur::class;
    }

    protected function rute(): string
    {
        return 'admin.beranda.fitur';
    }

    protected function judul(): string
    {
        return 'Fitur Unggulan';
    }

    protected function fields(): array
    {
        return array_merge([
            ['name' => 'icon', 'label' => 'Ikon', 'type' => 'icon', 'rules' => ['required', 'string']],
            ['name' => 'title', 'label' => 'Judul fitur', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'description', 'label' => 'Penjelasan', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:500']],
        ], $this->fieldDasar());
    }

    protected function kolom(): array
    {
        return [
            ['nama' => 'icon', 'label' => 'Ikon', 'jenis' => 'ikon'],
            ['nama' => 'title', 'label' => 'Judul'],
            ['nama' => 'description', 'label' => 'Penjelasan', 'batas' => 60],
            ['nama' => 'is_active', 'label' => 'Tampil', 'jenis' => 'bool'],
        ];
    }
}