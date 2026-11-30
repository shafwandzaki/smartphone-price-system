<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiCallLog;
use App\Models\Prediksi;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $perStatus = Prediksi::selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');

        return view('admin.dashboard', [
            'total' => Prediksi::count(),
            'selesai' => (int) ($perStatus['completed'] ?? 0),
            'gagal' => (int) ($perStatus['failed'] ?? 0),
            'hariIni' => Prediksi::whereDate('created_at', today())->count(),
            'rataDurasiMs' => Prediksi::where('status', 'completed')->avg('duration_ms'),
            'layanan' => ApiCallLog::selectRaw('service, count(*) as total, sum(success) as sukses, avg(duration_ms) as rata_ms')
                ->groupBy('service')->get()->keyBy('service'),
            'terbaru' => Prediksi::latest()->limit(8)->get(),
        ]);
    }
}