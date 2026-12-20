<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesanMasuk extends Model
{
    protected $table = 'pesan_masuks';

    protected $fillable = [
        'nama',
        'email',
        'subjek',
        'pesan',
        'balasan',
        'balasan_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'balasan_at' => 'datetime',
        ];
    }
}
