<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerifikasiAlert extends Model
{
    protected $table = 'verifikasi_alert';

    protected $fillable = [
        'laporan_id',
        'petugas_id',
        'level_siaga',
        'pesan_peringatan',
        'waktu_terbit',
    ];

    protected $casts = [
        'waktu_terbit' => 'datetime',
    ];

    public function laporan()
    {
        return $this->belongsTo(LaporanBencana::class, 'laporan_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}