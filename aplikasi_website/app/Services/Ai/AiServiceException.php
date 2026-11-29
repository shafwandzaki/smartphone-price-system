<?php

namespace App\Services\Ai;

use RuntimeException;
use Throwable;

/** Kesalahan saat memanggil layanan AI (RF, CNN, atau Fuzzy). Pesannya aman ditampilkan ke pengguna. */
class AiServiceException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly string $service,
        public readonly ?int $status = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }
}