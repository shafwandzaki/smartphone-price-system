<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Ai\AiServiceException;
use App\Services\Ai\CnnClient;
use App\Services\Ai\FuzzyClient;
use App\Services\Ai\RandomForestClient;
use Illuminate\Contracts\View\View;

class ServiceStatusController extends Controller
{
    /** Memeriksa /health ketiga layanan AI (timeout pendek agar halaman tetap cepat). */
    public function index(RandomForestClient $rf, CnnClient $cnn, FuzzyClient $fuzzy): View
    {
        $daftar = [
            ['nama' => 'Random Forest', 'peran' => 'Estimasi harga pasar', 'url' => config('services.ai.rf.url'), 'client' => $rf],
            ['nama' => 'CNN', 'peran' => 'Klasifikasi kondisi fisik', 'url' => config('services.ai.cnn.url'), 'client' => $cnn],
            ['nama' => 'Fuzzy Mamdani', 'peran' => 'Rekomendasi harga jual', 'url' => config('services.ai.fuzzy.url'), 'client' => $fuzzy],
        ];

        $layanan = array_map(function (array $item) {
            try {
                $health = $item['client']->health();
                $hidup = true;
                $error = null;
            } catch (AiServiceException $e) {
                $health = [];
                $hidup = false;
                $error = $e->getMessage();
            }

            return ['nama' => $item['nama'], 'peran' => $item['peran'], 'url' => $item['url'],
                    'hidup' => $hidup, 'health' => $health, 'error' => $error];
        }, $daftar);

        return view('admin.service-status.index', ['layanan' => $layanan, 'diperiksa' => now()]);
    }
}