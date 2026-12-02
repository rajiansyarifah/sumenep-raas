<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lintasan extends Model
{
    protected $table = 'lintasans';

    protected $fillable = [
        'pelabuhan_asal_id',
        'pelabuhan_tujuan_id',
        'nama_lintasan',
        'estimasi_waktu',
        'jarak',
        'status',
        'keterangan',
    ];

    public function pelabuhanAsal(): BelongsTo
    {
        return $this->belongsTo(Pelabuhan::class, 'pelabuhan_asal_id');
    }

    public function pelabuhanTujuan(): BelongsTo
    {
        return $this->belongsTo(Pelabuhan::class, 'pelabuhan_tujuan_id');
    }

    public function armadas(): BelongsToMany
    {
        return $this->belongsToMany(Armada::class, 'armada_lintasan', 'lintasan_id', 'armada_id');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(JadwalKapal::class, 'lintasan_id');
    }
}
