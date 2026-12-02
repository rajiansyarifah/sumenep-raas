<?php

namespace App\Models;

use Carbon\Carbon;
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

    /**
     * Hitung tanggal keberangkatan berikutnya secara real-time (WIB)
     * berdasarkan hari_operasional dan jam_keberangkatan.
     */
    public function getKeberangkatanBerikutnyaAttribute(): ?Carbon
    {
        $now = Carbon::now('Asia/Jakarta');
        $hariText = strtolower($this->hari_operasional ?? '');

        $dayMap = [
            'minggu' => Carbon::SUNDAY,
            'senin' => Carbon::MONDAY,
            'selasa' => Carbon::TUESDAY,
            'rabu' => Carbon::WEDNESDAY,
            'kamis' => Carbon::THURSDAY,
            'jumat' => Carbon::FRIDAY,
            "jum'at" => Carbon::FRIDAY,
            'sabtu' => Carbon::SATURDAY,
        ];

        $activeDays = [];
        if (str_contains($hariText, 'setiap hari') || str_contains($hariText, 'harian') || str_contains($hariText, 'reguler')) {
            $activeDays = [0, 1, 2, 3, 4, 5, 6];
        } else {
            foreach ($dayMap as $name => $dayOfWeek) {
                if (str_contains($hariText, $name)) {
                    $activeDays[] = $dayOfWeek;
                }
            }
        }

        if (!empty($activeDays)) {
            $jam = $this->jam_keberangkatan ? substr($this->jam_keberangkatan, 0, 8) : '23:59:59';
            for ($offset = 0; $offset <= 7; $offset++) {
                $candidate = $now->copy()->addDays($offset);
                if (in_array($candidate->dayOfWeek, $activeDays, true)) {
                    $departureDateTime = Carbon::parse($candidate->format('Y-m-d') . ' ' . $jam, 'Asia/Jakarta');
                    if ($offset === 0 && $departureDateTime->lt($now)) {
                        continue;
                    }
                    return $candidate->startOfDay();
                }
            }
        }

        if ($this->tanggal_keberangkatan) {
            return Carbon::parse($this->tanggal_keberangkatan, 'Asia/Jakarta')->startOfDay();
        }

        return null;
    }

    public function armada(): BelongsTo
    {
        return $this->belongsTo(Armada::class, 'armada_id');
    }

    public function lintasan(): BelongsTo
    {
        return $this->belongsTo(Lintasan::class, 'lintasan_id');
    }
}
