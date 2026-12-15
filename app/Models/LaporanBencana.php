<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanBencana extends Model
{
    protected $table = 'laporan_bencana';

    protected $fillable = [
        'user_id',
        'wilayah_id',
        'jenis_bencana',
        'deskripsi',
        'foto_bukti',
        'latitude',
        'longitude',
        'status_validasi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'wilayah_id');
    }

    public function verifikasiAlert()
    {
        return $this->hasOne(VerifikasiAlert::class, 'laporan_id');
    }
}