<?php

namespace App\Services\Ai;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/** Dasar untuk ketiga client: alamat, timeout, dan penanganan kesalahan satu tempat. */
abstract class AiClient
{
    /** Kunci di config/services.php: rf | cnn | fuzzy */
    abstract protected function serviceKey(): string;

    /** Nama untuk pesan kesalahan. */
    abstract protected function serviceLabel(): string;

    protected function http(): PendingRequest
    {
        return Http::baseUrl(config('services.ai.' . $this->serviceKey() . '.url'))
            ->timeout((int) config('services.ai.timeout'))
            ->acceptJson();
    }

    /**
     * Menjalankan permintaan dan mengembalikan isi JSON-nya.
     * Melempar AiServiceException jika layanan mati, timeout, atau mengembalikan error.
     *
     * @param  callable(PendingRequest): Response  $send
     */
    protected function run(callable $send): array
    {
        try {
            $response = $send($this->http());
        } catch (ConnectionException $e) {
            throw new AiServiceException(
                "Layanan {$this->serviceLabel()} tidak dapat dihubungi. Pastikan layanan sudah berjalan.",
                $this->serviceKey(),
                null,
                $e,
            );
        }

        if ($response->failed()) {
            throw new AiServiceException($this->errorMessage($response), $this->serviceKey(), $response->status());
        }

        return $response->json() ?? [];
    }

    private function errorMessage(Response $response): string
    {
        $detail = $response->json('detail');

        if (is_string($detail)) {
            return $detail;
        }

        if (is_array($detail)) {                       // galat validasi FastAPI/pydantic
            $parts = [];
            foreach ($detail as $item) {
                if (is_array($item)) {
                    $field = isset($item['loc']) ? implode('.', array_slice((array) $item['loc'], 1)) : '';
                    $parts[] = trim(($field !== '' ? $field . ': ' : '') . ($item['msg'] ?? ''));
                }
            }
            if ($parts) {
                return implode('; ', $parts);
            }
        }

        return "Layanan {$this->serviceLabel()} mengembalikan kesalahan (HTTP {$response->status()}).";
    }
}