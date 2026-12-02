<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Wilayah extends Model
{
    protected $table = 'wilayahs';

    protected $fillable = [
        'nama_wilayah',
        'slug',
        'deskripsi',
        'foto',
        'status',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($wilayah) {
            if (empty($wilayah->slug)) {
                $wilayah->slug = Str::slug($wilayah->nama_wilayah);
            }
        });
    }

    public function pelabahans(): HasMany
    {
        return $this->hasMany(Pelabuhan::class, 'wilayah_id');
    }
}
