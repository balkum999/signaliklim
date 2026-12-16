<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekomendasiMitigasi extends Model
{
    protected $table = 'rekomendasi_mitigasi';

    protected $fillable = [
        'kategori_udara',
        'saran_kesehatan',
        'tindakan_pencegahan',
    ];
}