<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiCallLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApiCallLogController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'service' => ['nullable', Rule::in(['rf', 'cnn', 'fuzzy'])],
            'hasil' => ['nullable', Rule::in(['sukses', 'gagal'])],
        ]);

        $log = ApiCallLog::query()
            ->with('prediksi')
            ->when($filter['service'] ?? null, fn ($q, $service) => $q->where('service', $service))
            ->when($filter['hasil'] ?? null, fn ($q, $hasil) => $q->where('success', $hasil === 'sukses'))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $ringkasan = ApiCallLog::selectRaw('service, count(*) as total, sum(success) as sukses, avg(duration_ms) as rata_ms, max(duration_ms) as maks_ms')
            ->groupBy('service')
            ->get()
            ->keyBy('service');

        return view('admin.api-log.index', ['log' => $log, 'ringkasan' => $ringkasan, 'filter' => $filter]);
    }
}