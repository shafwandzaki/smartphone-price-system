<?php

use App\Http\Controllers\Admin\ApiCallLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PrediksiController as AdminPrediksiController;
use App\Http\Controllers\Admin\ServiceStatusController;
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
});