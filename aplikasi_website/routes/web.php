<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PrediksiController;

// Route::get('/', function () {
//     return view('layouts/app');
// });

Route::get('/prediksi', [PrediksiController::class, 'create'])->name('prediksi.create');
Route::post('/prediksi', [PrediksiController::class, 'store'])->middleware('throttle:10,1')->name('prediksi.store');
Route::get('/prediksi/{prediksi}', [PrediksiController::class, 'show'])->name('prediksi.show');
Route::get('/api/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::post('/prediksi/{prediksi}/ulang', [PrediksiController::class, 'ulang'])->middleware('throttle:10,1')->name('prediksi.ulang');

Route::prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));