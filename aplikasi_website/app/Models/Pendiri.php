<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendiri extends Model
{
    protected $table = 'pendiri';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'focus' => 'array',
        ];
    }

    /** Hanya yang aktif, terurut sesuai sort_order. */
    public function scopeAktif($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}