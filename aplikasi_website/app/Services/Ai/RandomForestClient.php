<?php

namespace App\Services\Ai;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;

class RandomForestClient extends AiClient
{
    protected function serviceKey(): string
    {
        return 'rf';
    }

    protected function serviceLabel(): string
    {
        return 'Random Forest';
    }

    /** Daftar merek, model, storage, dan spesifikasi (RAM, tahun rilis) yang dikenal model. */
    public function catalog(): array
    {
        return $this->run(fn (PendingRequest $http) => $http->get('/catalog'));
    }

    /** Katalog yang di-cache 10 menit (dipakai dropdown form dan validasi). */
    public function catalogCached(): array
    {
        return Cache::remember('rf.catalog', now()->addMinutes(10), fn () => $this->catalog());
    }

    /**
     * Mencari spesifikasi satu varian (tanpa peduli huruf besar/kecil).
     * Mengembalikan nama kanonis dari katalog, atau null jika varian tidak dikenal.
     *
     * @return array{brand: string, model: string, storage: int, ram: ?int, release_year: ?int}|null
     */
    public function findSpec(string $brand, string $model, int $storage): ?array
    {
        foreach ($this->catalogCached()['brands'] ?? [] as $b) {
            if (mb_strtolower($b['brand']) !== mb_strtolower(trim($brand))) {
                continue;
            }
            foreach ($b['models'] as $m) {
                if (mb_strtolower($m['model']) !== mb_strtolower(trim($model))) {
                    continue;
                }
                foreach ($m['specs'] ?? [] as $spec) {
                    if ((int) $spec['storage'] === $storage) {
                        return [
                            'brand' => $b['brand'],
                            'model' => $m['model'],
                            'storage' => $storage,
                            'ram' => $spec['ram'] ?? null,
                            'release_year' => $spec['release_year'] ?? null,
                        ];
                    }
                }
            }
        }

        return null;
    }

    /** Estimasi harga pasar dari spesifikasi. */
    public function predict(array $spec): array
    {
        return $this->run(fn (PendingRequest $http) => $http->post('/predict', $spec));
    }

    public function health(): array
    {
        return $this->run(fn (PendingRequest $http) => $http->timeout(5)->get('/health'));
    }
}