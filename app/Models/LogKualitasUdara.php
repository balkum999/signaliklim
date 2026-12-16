<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogKualitasUdara extends Model
{
    protected $table = 'log_kualitas_udara';

    protected $fillable = [
        'stasiun_id',
        'nilai_ispu',
        'pm25',
        'kategori',
        'waktu_catat',
    ];

    protected $casts = [
        'waktu_catat' => 'datetime',
    ];

    public function stasiun()
    {
        return $this->belongsTo(StasiunPantau::class, 'stasiun_id');
    }

    public function rekomendasi()
    {
        return $this->belongsTo(RekomendasiMitigasi::class, 'kategori', 'kategori_udara');
    }
}