<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesanMasuk extends Model
{
    protected $table = 'pesan_masuks';

    protected $fillable = [
        'parent_id',
        'nama',
        'email',
        'subjek',
        'pesan',
        'balasan',
        'balasan_at',
        'status',
        'is_admin',
    ];

    protected function casts(): array
    {
        return [
            'balasan_at' => 'datetime',
            'is_admin' => 'boolean',
        ];
    }

    public function parent()
    {
        return $this->belongsTo(PesanMasuk::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(PesanMasuk::class, 'parent_id')->oldest();
    }
}
