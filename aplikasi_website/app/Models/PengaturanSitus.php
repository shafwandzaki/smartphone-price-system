<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanSitus extends Model
{
    protected $table = 'pengaturan_situs';

    protected $guarded = ['id'];

    /** Semua teks satu bagian sebagai array [name => value], mis. PengaturanSitus::bagian('beranda'). */
    public static function bagian(string $section): array
    {
        return static::where('section', $section)->pluck('value', 'name')->all();
    }
}