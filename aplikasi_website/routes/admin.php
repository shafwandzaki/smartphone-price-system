<?php

use App\Http\Controllers\Admin\ApiCallLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CaraKerjaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FiturController;
use App\Http\Controllers\Admin\HeroBerandaController;
use App\Http\Controllers\Admin\HeroTentangController;
use App\Http\Controllers\Admin\MerekController;
use App\Http\Controllers\Admin\MisiController;
use App\Http\Controllers\Admin\PendiriController;
use App\Http\Controllers\Admin\PrediksiController as AdminPrediksiController;
use App\Http\Controllers\Admin\ServiceStatusController;
use App\Http\Controllers\Admin\StatistikController;
use App\Http\Middleware\AdminAuthenticate;
use Illuminate\Support\Facades\Route;

// Semua rute di file ini otomatis berawalan /admin dan bernama admin.* (lihat routes/web.php).

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.submit');

Route::middleware(AdminAuthenticate::class)->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('status-layanan', [ServiceStatusController::class, 'index'])->name('status-layanan');

    // Riwayat prediksi ({prediksi} dicari lewat uuid)
    Route::get('prediksi', [AdminPrediksiController::class, 'index'])->name('prediksi.index');
    Route::get('prediksi/{prediksi}', [AdminPrediksiController::class, 'show'])->name('prediksi.show');
    Route::get('prediksi/{prediksi}/foto/{foto}', [AdminPrediksiController::class, 'foto'])->name('prediksi.foto');
    Route::post('prediksi/{prediksi}/ulang', [AdminPrediksiController::class, 'ulang'])->name('prediksi.ulang');
    Route::delete('prediksi/{prediksi}', [AdminPrediksiController::class, 'destroy'])->name('prediksi.destroy');

    Route::get('api-log', [ApiCallLogController::class, 'index'])->name('api-log.index');

    // CMS: halaman Beranda
    Route::prefix('beranda')->name('beranda.')->group(function () {
        Route::get('hero', [HeroBerandaController::class, 'edit'])->name('hero.edit');
        Route::put('hero', [HeroBerandaController::class, 'update'])->name('hero.update');
        Route::resource('statistik', StatistikController::class)->except('show');
        Route::resource('cara-kerja', CaraKerjaController::class)->except('show');
        Route::resource('merek', MerekController::class)->except('show');
        Route::resource('fitur', FiturController::class)->except('show');
        Route::resource('faq', FaqController::class)->except('show');
    });

    // CMS: halaman Tentang
    Route::prefix('tentang')->name('tentang.')->group(function () {
        Route::get('hero', [HeroTentangController::class, 'edit'])->name('hero.edit');
        Route::put('hero', [HeroTentangController::class, 'update'])->name('hero.update');
        Route::resource('misi', MisiController::class)->except('show');
        Route::resource('pendiri', PendiriController::class)->except('show');
    });
});