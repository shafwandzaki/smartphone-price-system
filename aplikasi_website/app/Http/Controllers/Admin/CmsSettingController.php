<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanSitus;
use App\Services\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Dasar untuk pengelola teks tunggal (hero, kisah, visi, ajakan) yang disimpan di tabel pengaturan_situs. */
abstract class CmsSettingController extends Controller
{
    /** beranda | tentang | umum */
    abstract protected function section(): string;

    abstract protected function judul(): string;

    /** Nama rute untuk menyimpan, mis. admin.beranda.hero.update */
    abstract protected function ruteSimpan(): string;

    /** Definisi field: name, label, type (text|textarea), rules, help. */
    abstract protected function fields(): array;

    public function edit(SiteContent $konten): View
    {
        return view('admin.cms.settings', [
            'judul' => $this->judul(),
            'fields' => $this->fields(),
            'nilai' => $konten->teks($this->section()),      // nilai tersimpan, atau bawaan jika belum diisi
            'aksi' => route($this->ruteSimpan()),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $aturan = [];
        foreach ($this->fields() as $f) {
            $aturan[$f['name']] = $f['rules'] ?? ['nullable', 'string'];
        }
        $data = $request->validate($aturan);

        foreach ($data as $nama => $nilai) {
            PengaturanSitus::updateOrCreate(['section' => $this->section(), 'name' => $nama], ['value' => $nilai]);
        }
        SiteContent::lupakan();

        return back()->with('status', $this->judul() . ' berhasil disimpan.');
    }
}