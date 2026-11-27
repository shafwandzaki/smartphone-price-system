<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Prediksi extends Model
{
    protected $table = 'prediksi';

    protected $guarded = ['id'];

    protected $attributes = [
    'status' => 'processing',
    ];

    protected function casts(): array
    {
        return [
            'has_warranty' => 'boolean',
            'has_box' => 'boolean',
            'has_accessories' => 'boolean',
            'condition_score' => 'decimal:2',
            'fuzzy_ratio' => 'decimal:1',
            'detected_damage' => 'array',
            'active_rules' => 'array',
            'warnings' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Prediksi $prediksi) {
            $prediksi->uuid ??= (string) Str::uuid();
        });
    }

    /** URL hasil memakai uuid: /prediksi/{prediksi} */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function foto(): HasMany
    {
        return $this->hasMany(PrediksiFoto::class);
    }

    public function apiLogs(): HasMany
    {
        return $this->hasMany(ApiCallLog::class);
    }

    /** Riwayat milik satu pengunjung (berdasarkan sesi). */
    public function scopeMilikSesi($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }
}