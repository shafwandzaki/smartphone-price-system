<?php

namespace App\Http\Controllers;

use App\Services\SiteContent;
use Illuminate\Contracts\View\View;

class TentangController extends Controller
{
    public function index(SiteContent $konten): View
    {
        return view('pages.tentang', [
            'teks' => $konten->teks('tentang'),
            'missions' => $konten->misi(),
            'team' => $konten->pendiri(),
        ]);
    }
}