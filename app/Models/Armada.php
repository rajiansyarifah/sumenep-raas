<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Armada extends Model
{
    protected $table = 'armadas';

    protected $fillable = [
        'nama_kapal',
        'jenis_kapal',
        'operator_pemilik',
        'kapasitas_penumpang',
        'kapasitas_kendaraan',
        'status',
        'keterangan',
        'foto',
    ];

    public function lintasans(): BelongsToMany
    {
        return $this->belongsToMany(Lintasan::class, 'armada_lintasan', 'armada_id', 'lintasan_id');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(JadwalKapal::class, 'armada_id');
    }
}
