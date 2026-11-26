<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    protected $table = 'wilayah';

    protected $fillable = [
        'nama_kecamatan',
        'nama_kota',
        'latitude',
        'longitude',
        'populasi_terdampak',
    ];
}