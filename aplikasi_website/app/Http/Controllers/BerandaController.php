<?php

namespace App\Http\Controllers;

use App\Services\SiteContent;
use Illuminate\Contracts\View\View;

class BerandaController extends Controller
{
    public function index(SiteContent $konten): View
    {
        return view('pages.beranda', [
            'teks' => $konten->teks('beranda'),
            'stats' => $konten->statistik(),
            'steps' => $konten->caraKerja(),
            'brands' => $konten->merek(),
            'features' => $konten->fitur(),
            'faqs' => $konten->faq(),
        ]);
    }
}