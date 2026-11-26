<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Armada extends Model
{
    protected $table = 'armadas';

    protected $fillable = [
        'nama_kapal',
        'jenis_kapal',
        'kapasitas_penumpang',
        'kapasitas_kendaraan',
        'status',
        'keterangan',
    ];
}
