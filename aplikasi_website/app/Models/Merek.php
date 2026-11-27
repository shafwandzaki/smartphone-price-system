<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merek extends Model
{
    protected $table = 'merek';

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