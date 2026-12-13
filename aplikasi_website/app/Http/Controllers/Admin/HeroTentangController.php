<?php

namespace App\Http\Controllers\Admin;

class HeroTentangController extends CmsSettingController
{
    protected function section(): string
    {
        return 'tentang';
    }

    protected function judul(): string
    {
        return 'Hero, Kisah & Visi (Tentang)';
    }

    protected function ruteSimpan(): string
    {
        return 'admin.tentang.hero.update';
    }

    protected function fields(): array
    {
        return [
            ['name' => 'hero_title', 'label' => 'Judul hero (baris 1)', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'hero_highlight', 'label' => 'Judul hero (baris 2, berwarna)', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'hero_text', 'label' => 'Teks pengantar hero', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:600']],
            ['name' => 'story_title', 'label' => 'Judul "Kisah Kami"', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ['name' => 'story_text', 'label' => 'Isi "Kisah Kami"', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:1200']],
            ['name' => 'story_image', 'label' => 'Foto "Kisah Kami"', 'type' => 'image', 'dir' => 'kisah', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
             'help' => 'JPG, PNG, atau WebP, maksimal 2 MB, disarankan rasio persegi. Kosongkan untuk mempertahankan foto lama.'],
            ['name' => 'vision_title', 'label' => 'Judul visi', 'type' => 'text', 'rules' => ['required', 'string', 'max:160']],
            ['name' => 'vision_text', 'label' => 'Isi visi', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:600']],
        ];
    }
}