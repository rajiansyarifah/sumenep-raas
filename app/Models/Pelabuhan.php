<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelabuhan extends Model
{
    protected $table = 'pelabahans';

    protected $fillable = [
        'wilayah_id',
        'nama_pelabuhan',
        'lokasi',
        'deskripsi',
        'foto',
        'status',
    ];

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }

    public function lintasanAsal(): HasMany
    {
        return $this->hasMany(Lintasan::class, 'pelabuhan_asal_id');
    }

    public function lintasanTujuan(): HasMany
    {
        return $this->hasMany(Lintasan::class, 'pelabuhan_tujuan_id');
    }
}
