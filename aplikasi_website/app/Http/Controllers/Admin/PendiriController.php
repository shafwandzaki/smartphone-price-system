<?php

namespace App\Http\Controllers\Admin;

use App\Models\Pendiri;

class PendiriController extends CmsController
{
    protected function model(): string
    {
        return Pendiri::class;
    }

    protected function rute(): string
    {
        return 'admin.tentang.pendiri';
    }

    protected function judul(): string
    {
        return 'Profil Pendiri';
    }

    protected function fields(): array
    {
        return array_merge([
            ['name' => 'name', 'label' => 'Nama lengkap', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'role', 'label' => 'Peran', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'focus', 'label' => 'Fokus keahlian', 'type' => 'tags', 'rules' => ['nullable', 'string', 'max:500'],
             'help' => 'Pisahkan dengan koma, mis. Random Forest Regression, Data Scientist, API Engineer.'],
            ['name' => 'photo_path', 'label' => 'Foto', 'type' => 'image', 'dir' => 'pendiri', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
             'help' => 'JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan untuk mempertahankan foto lama.'],
            ['name' => 'instagram_url', 'label' => 'Link Instagram', 'type' => 'text', 'rules' => ['nullable', 'url:http,https', 'max:255'],
             'help' => 'Tautan lengkap, mis. https://instagram.com/username. Kosongkan bila tidak ada, ikonnya tidak akan tampil.'],
            ['name' => 'linkedin_url', 'label' => 'Link LinkedIn', 'type' => 'text', 'rules' => ['nullable', 'url:http,https', 'max:255'],
             'help' => 'Tautan lengkap, mis. https://www.linkedin.com/in/username.'],
            ['name' => 'github_url', 'label' => 'Link GitHub', 'type' => 'text', 'rules' => ['nullable', 'url:http,https', 'max:255'],
             'help' => 'Tautan lengkap, mis. https://github.com/username.'],
        ], $this->fieldDasar());
    }

    protected function kolom(): array
    {
        return [
            ['nama' => 'name', 'label' => 'Nama'],
            ['nama' => 'role', 'label' => 'Peran'],
            ['nama' => 'focus', 'label' => 'Fokus keahlian', 'jenis' => 'tags'],
            ['nama' => 'is_active', 'label' => 'Tampil', 'jenis' => 'bool'],
        ];
    }
}