<?php

namespace App\Services\Ai;

use Illuminate\Http\Client\PendingRequest;

class FuzzyClient extends AiClient
{
    protected function serviceKey(): string
    {
        return 'fuzzy';
    }

    protected function serviceLabel(): string
    {
        return 'Fuzzy Mamdani';
    }

    /**
     * Rekomendasi harga jual dari estimasi pasar (RF) dan skor kondisi 0-100, 100 = terbaik (CNN).
     *
     * @param  array{bawah: int|float, atas: int|float}|null  $rentang  rentang estimasi dari RF (opsional)
     */
    public function recommend(int|float $estimasiHarga, int|float $skorKondisi, ?array $rentang = null): array
    {
        $payload = [
            'estimasi_harga_pasar' => $estimasiHarga,
            'skor_kondisi' => $skorKondisi,
        ];
        if ($rentang !== null) {
            $payload['rentang_estimasi'] = ['bawah' => $rentang['bawah'], 'atas' => $rentang['atas']];
        }

        return $this->run(fn (PendingRequest $http) => $http->post('/recommend', $payload));
    }

    public function health(): array
    {
        return $this->run(fn (PendingRequest $http) => $http->timeout(5)->get('/health'));
    }
}