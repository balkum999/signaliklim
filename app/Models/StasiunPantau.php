<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StasiunPantau extends Model
{
    protected $table = 'stasiun_pantau';

    protected $fillable = [
        'wilayah_id',
        'nama_stasiun',
        'latitude',
        'longitude',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }

    public function logs()
    {
        return $this->hasMany(LogKualitasUdara::class, 'stasiun_id');
    }

    public function logTerbaru()
    {
        return $this->hasOne(LogKualitasUdara::class, 'stasiun_id')->latestOfMany('id');
    }
}