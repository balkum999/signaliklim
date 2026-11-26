<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PetaController extends Controller
{
    public function index()
    {
        return view('peta.index');
    }

    public function getDataSpasial()
    {
        $stasiunUdara = [];
        $alertBencana = [];

        // Ambil data kualitas udara terbaru jika tabel modul Anggota 2 sudah dimigrasi
        if (Schema::hasTable('stasiun_pantau') && Schema::hasTable('log_kualitas_udara') && Schema::hasTable('rekomendasi_mitigasi')) {
            $stasiunUdara = DB::table('stasiun_pantau as s')
                ->join('wilayah as w', 's.wilayah_id', '=', 'w.id')
                ->join('log_kualitas_udara as l', function ($join) {
                    $join->on('l.id', '=', DB::raw('(SELECT MAX(id) FROM log_kualitas_udara WHERE stasiun_id = s.id)'));
                })
                ->join('rekomendasi_mitigasi as r', 'l.kategori', '=', 'r.kategori_udara')
                ->where('s.status_aktif', 1)
                ->select(
                    's.id as stasiun_id',
                    's.nama_stasiun',
                    's.latitude',
                    's.longitude',
                    'w.nama_kecamatan',
                    'w.nama_kota',
                    'l.nilai_ispu',
                    'l.pm25',
                    'l.kategori',
                    'l.waktu_catat',
                    'r.saran_kesehatan',
                    'r.tindakan_pencegahan'
                )
                ->get();
        }

        // Ambil data peringatan dini terverifikasi jika tabel modul Anggota 3 sudah dimigrasi
        if (Schema::hasTable('laporan_bencana') && Schema::hasTable('verifikasi_alert')) {
            $alertBencana = DB::table('laporan_bencana as lb')
                ->join('verifikasi_alert as va', 'lb.id', '=', 'va.laporan_id')
                ->join('wilayah as w', 'lb.wilayah_id', '=', 'w.id')
                ->where('lb.status_validasi', 'Terverifikasi')
                ->orderByDesc('va.waktu_terbit')
                ->select(
                    'lb.id as laporan_id',
                    'lb.jenis_bencana',
                    'lb.deskripsi',
                    'lb.foto_bukti',
                    'lb.latitude',
                    'lb.longitude',
                    'w.nama_kecamatan',
                    'w.nama_kota',
                    'va.level_siaga',
                    'va.pesan_peringatan',
                    'va.waktu_terbit'
                )
                ->get();
        }

        return response()->json([
            'status' => 'success',
            'stasiun_udara' => $stasiunUdara,
            'alert_bencana' => $alertBencana,
        ]);
    }
}