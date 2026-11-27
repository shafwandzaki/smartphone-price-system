<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiCallLog extends Model
{
    // Nama tabel bawaan (api_call_logs) sudah sesuai, tidak perlu $table.

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'success' => 'boolean',
            'request_payload' => 'array',
            'response_payload' => 'array',
        ];
    }

    public function prediksi(): BelongsTo
    {
        return $this->belongsTo(Prediksi::class);
    }
}