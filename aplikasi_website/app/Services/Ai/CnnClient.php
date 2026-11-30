<?php

namespace App\Services\Ai;

use Illuminate\Http\Client\PendingRequest;

class CnnClient extends AiClient
{
    protected function serviceKey(): string
    {
        return 'cnn';
    }

    protected function serviceLabel(): string
    {
        return 'CNN';
    }

    /**
     * Menilai kondisi fisik dari satu atau lebih foto layar. Skor keseluruhan = skor foto terburuk.
     * Field harus bernama "files" dan diulang untuk tiap foto (bukan "files[]").
     *
     * @param  array<int, array{name: string, contents: string, mime: string}>  $berkas
     */
    public function predictImages(array $berkas): array
    {
        return $this->run(function (PendingRequest $http) use ($berkas) {
            foreach ($berkas as $b) {
                $http = $http->attach('files', $b['contents'], $b['name'], ['Content-Type' => $b['mime']]);
            }

            return $http->post('/predict-images');
        });
    }

    public function health(): array
    {
        return $this->run(fn (PendingRequest $http) => $http->timeout(5)->get('/health'));
    }
}