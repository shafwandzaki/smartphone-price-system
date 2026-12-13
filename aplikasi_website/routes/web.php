<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\PrediksiController;

Route::get('/', [BerandaController::class, 'index'])->name('pages.beranda');
Route::get('/tentang', [TentangController::class, 'index'])->name('pages.tentang');

Route::get('/prediksi', [PrediksiController::class, 'create'])->name('prediksi.create');
Route::post('/prediksi', [PrediksiController::class, 'store'])->middleware('throttle:10,1')->name('prediksi.store');
Route::get('/prediksi/{prediksi}', [PrediksiController::class, 'show'])->name('prediksi.show');
Route::get('/api/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::post('/prediksi/{prediksi}/ulang', [PrediksiController::class, 'ulang'])->middleware('throttle:10,1')->name('prediksi.ulang');
Route::get('/prediksi/{prediksi}/pdf', [PrediksiController::class, 'pdf'])->middleware('throttle:20,1')->name('prediksi.pdf');

Route::prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));