<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKapal extends Model
{
    protected $table = 'jadwal_kapals';

    protected $fillable = [
        'nama_kapal',
        'rute',
        'tanggal_keberangkatan',
        'jam_keberangkatan',
        'status',
        'keterangan',
    ];
}