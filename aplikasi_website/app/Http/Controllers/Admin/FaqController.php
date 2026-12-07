<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;

class FaqController extends CmsController
{
    protected function model(): string
    {
        return Faq::class;
    }

    protected function rute(): string
    {
        return 'admin.beranda.faq';
    }

    protected function judul(): string
    {
        return 'FAQ';
    }

    protected function fields(): array
    {
        return array_merge([
            ['name' => 'question', 'label' => 'Pertanyaan', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'answer', 'label' => 'Jawaban', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:2000']],
        ], $this->fieldDasar());
    }

    protected function kolom(): array
    {
        return [
            ['nama' => 'question', 'label' => 'Pertanyaan', 'batas' => 70],
            ['nama' => 'answer', 'label' => 'Jawaban', 'batas' => 70],
            ['nama' => 'is_active', 'label' => 'Tampil', 'jenis' => 'bool'],
        ];
    }
}