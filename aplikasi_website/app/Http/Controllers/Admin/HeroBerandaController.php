<?php

namespace App\Http\Controllers\Admin;

class HeroBerandaController extends CmsSettingController
{
    protected function section(): string
    {
        return 'beranda';
    }

    protected function judul(): string
    {
        return 'Teks Hero & Ajakan (Beranda)';
    }

    protected function ruteSimpan(): string
    {
        return 'admin.beranda.hero.update';
    }

    protected function fields(): array
    {
        return [
            ['name' => 'hero_badge', 'label' => 'Label kecil di atas judul', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'hero_title', 'label' => 'Judul (baris 1)', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'hero_highlight', 'label' => 'Judul (baris 2, berwarna)', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'hero_text', 'label' => 'Teks pengantar', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:400']],
            ['name' => 'hero_button', 'label' => 'Teks tombol hero', 'type' => 'text', 'rules' => ['required', 'string', 'max:40']],
            ['name' => 'cta_title', 'label' => 'Judul ajakan (bagian bawah)', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'cta_button', 'label' => 'Teks tombol ajakan', 'type' => 'text', 'rules' => ['required', 'string', 'max:40']],
        ];
    }
}