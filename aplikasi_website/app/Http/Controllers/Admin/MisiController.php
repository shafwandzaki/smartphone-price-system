<?php

namespace App\Http\Controllers\Admin;

use App\Models\Misi;

class MisiController extends CmsController
{
    protected function model(): string
    {
        return Misi::class;
    }

    protected function rute(): string
    {
        return 'admin.tentang.misi';
    }

    protected function judul(): string
    {
        return 'Misi';
    }

    protected function fields(): array
    {
        return array_merge([
            ['name' => 'icon', 'label' => 'Ikon', 'type' => 'icon', 'rules' => ['required', 'string']],
            ['name' => 'tag', 'label' => 'Label kecil (opsional)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60']],
            ['name' => 'description', 'label' => 'Isi misi', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:500']],
        ], $this->fieldDasar());
    }

    protected function kolom(): array
    {
        return [
            ['nama' => 'icon', 'label' => 'Ikon', 'jenis' => 'ikon'],
            ['nama' => 'tag', 'label' => 'Label'],
            ['nama' => 'description', 'label' => 'Isi', 'batas' => 70],
            ['nama' => 'is_active', 'label' => 'Tampil', 'jenis' => 'bool'],
        ];
    }
}