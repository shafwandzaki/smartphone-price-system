<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistik extends Model
{
    protected $table = 'statistik';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /** Hanya yang aktif, terurut sesuai sort_order. */
    public function scopeAktif($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}