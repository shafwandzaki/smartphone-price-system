<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrediksiFoto extends Model
{
    protected $table = 'prediksi_foto';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'condition_score' => 'decimal:2',
            'cnn_probabilities' => 'array',
            'used_in_score' => 'boolean',
            'delete_after' => 'datetime',
        ];
    }

    public function prediksi(): BelongsTo
    {
        return $this->belongsTo(Prediksi::class);
    }
}