<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalKapal extends Model
{
    protected $table = 'jadwal_kapals';

    protected $fillable = [
        'armada_id',
        'lintasan_id',
        'nama_kapal',
        'rute',
        'hari_operasional',
        'tanggal_keberangkatan',
        'jam_keberangkatan',
        'jam_kedatangan',
        'status',
        'keterangan',
    ];

    public function armada(): BelongsTo
    {
        return $this->belongsTo(Armada::class, 'armada_id');
    }

    public function lintasan(): BelongsTo
    {
        return $this->belongsTo(Lintasan::class, 'lintasan_id');
    }
}
