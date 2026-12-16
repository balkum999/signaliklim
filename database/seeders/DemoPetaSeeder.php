<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DemoPetaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Seed Users (Admin, Petugas, Warga)
        $adminId = $this->upsertUser('Admin SiagaIklim', 'admin@siagaiklim.id', 'admin', '081234567890');
        $petugasId = $this->upsertUser('Petugas BPBD', 'petugas@siagaiklim.id', 'petugas', '081234567891');
        $warga1Id = $this->upsertUser('Warga Pelapor', 'warga@siagaiklim.id', 'warga', '081234567892');
        $warga2Id = $this->upsertUser('Budi Santoso', 'budi@siagaiklim.id', 'warga', '081234567893');

        // 2. Seed Master Wilayah (4 Kecamatan di sekitar titik pusat peta)
        $wilayahIds = [];
        $daftarWilayah = [
            [
                'nama_kecamatan' => 'Mojoroto',
                'nama_kota' => 'Kota Kediri',
                'latitude' => -7.81660000,
                'longitude' => 111.99600000,
                'populasi_terdampak' => 115000,
            ],
            [
                'nama_kecamatan' => 'Kota',
                'nama_kota' => 'Kota Kediri',
                'latitude' => -7.82280000,
                'longitude' => 112.01190000,
                'populasi_terdampak' => 89500,
            ],
            [
                'nama_kecamatan' => 'Pesantren',
                'nama_kota' => 'Kota Kediri',
                'latitude' => -7.83500000,
                'longitude' => 112.03300000,
                'populasi_terdampak' => 92000,
            ],
            [
                'nama_kecamatan' => 'Semen',
                'nama_kota' => 'Kabupaten Kediri',
                'latitude' => -7.84850000,
                'longitude' => 111.95800000,
                'populasi_terdampak' => 54200,
            ],
        ];

        foreach ($daftarWilayah as $w) {
            $existing = DB::table('wilayah')
                ->where('nama_kecamatan', $w['nama_kecamatan'])
                ->where('nama_kota', $w['nama_kota'])
                ->first();

            if ($existing) {
                $wilayahIds[$w['nama_kecamatan']] = $existing->id;
            } else {
                $wilayahIds[$w['nama_kecamatan']] = DB::table('wilayah')->insertGetId(array_merge($w, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }

        // 3. Seed Modul Kualitas Udara (Anggota 2)
        if (
            Schema::hasTable('rekomendasi_mitigasi') &&
            Schema::hasTable('stasiun_pantau') &&
            Schema::hasTable('log_kualitas_udara')
        ) {
            $mitigasi = [
                [
                    'kategori_udara' => 'Baik',
                    'saran_kesehatan' => 'Kualitas udara sangat bersih dan aman bagi seluruh kelompok masyarakat untuk beraktivitas di luar ruangan.',
                    'tindakan_pencegahan' => 'Pertahankan ruang terbuka hijau dan gunakan transportasi ramah lingkungan.',
                ],
                [
                    'kategori_udara' => 'Sedang',
                    'saran_kesehatan' => 'Kualitas udara masih dapat diterima, namun kelompok sensitif (asma/lansia) sebaiknya membatasi aktivitas fisik berat di luar.',
                    'tindakan_pencegahan' => 'Pantau pembaruan indeks ISPU berkala dan hindari pembakaran sampah terbuka.',
                ],
                [
                    'kategori_udara' => 'Tidak Sehat',
                    'saran_kesehatan' => 'Wajib mengenakan masker filtrasi (KN95/N95) saat berada di luar ruangan dan kurangi aktivitas luar ruang.',
                    'tindakan_pencegahan' => 'Tutup ventilasi rumah yang menghadap jalan raya dan nyalakan penyaring udara ruangan.',
                ],
                [
                    'kategori_udara' => 'Berbahaya',
                    'saran_kesehatan' => 'Kondisi darurat kesehatan! Tetap di dalam ruangan tertutup dan segera ke fasilitas medis jika sesak napas.',
                    'tindakan_pencegahan' => 'Hentikan sementara aktivitas luar ruangan dan kegiatan pembakaran industri.',
                ],
            ];

            foreach ($mitigasi as $m) {
                DB::table('rekomendasi_mitigasi')->updateOrInsert(
                    ['kategori_udara' => $m['kategori_udara']],
                    array_merge($m, ['created_at' => $now, 'updated_at' => $now])
                );
            }

            // 4 Stasiun dengan 4 kategori ISPU berbeda (Hijau, Biru, Oranye, Merah Gelap)
            $stasiunData = [
                [
                    'wilayah' => 'Mojoroto',
                    'nama_stasiun' => 'Stasiun AQMS Taman Sekartaji',
                    'latitude' => -7.81420000,
                    'longitude' => 111.99850000,
                    'riwayat' => [
                        ['ispu' => 32, 'pm25' => 9.1, 'kat' => 'Baik', 'jam' => 6],
                        ['ispu' => 35, 'pm25' => 9.8, 'kat' => 'Baik', 'jam' => 3],
                        ['ispu' => 38, 'pm25' => 10.4, 'kat' => 'Baik', 'jam' => 0],
                    ],
                ],
                [
                    'wilayah' => 'Pesantren',
                    'nama_stasiun' => 'Stasiun AQMS Kawasan Pesantren',
                    'latitude' => -7.83380000,
                    'longitude' => 112.03150000,
                    'riwayat' => [
                        ['ispu' => 58, 'pm25' => 19.5, 'kat' => 'Sedang', 'jam' => 6],
                        ['ispu' => 69, 'pm25' => 25.0, 'kat' => 'Sedang', 'jam' => 3],
                        ['ispu' => 76, 'pm25' => 29.4, 'kat' => 'Sedang', 'jam' => 0],
                    ],
                ],
                [
                    'wilayah' => 'Kota',
                    'nama_stasiun' => 'Stasiun AQMS Alun-Alun Kota',
                    'latitude' => -7.82250000,
                    'longitude' => 112.01120000,
                    'riwayat' => [
                        ['ispu' => 88, 'pm25' => 36.2, 'kat' => 'Sedang', 'jam' => 6],
                        ['ispu' => 112, 'pm25' => 54.0, 'kat' => 'Tidak Sehat', 'jam' => 3],
                        ['ispu' => 134, 'pm25' => 65.8, 'kat' => 'Tidak Sehat', 'jam' => 0],
                    ],
                ],
                [
                    'wilayah' => 'Semen',
                    'nama_stasiun' => 'Stasiun AQMS Zona Industri Barat',
                    'latitude' => -7.84600000,
                    'longitude' => 111.96250000,
                    'riwayat' => [
                        ['ispu' => 145, 'pm25' => 72.1, 'kat' => 'Tidak Sehat', 'jam' => 6],
                        ['ispu' => 189, 'pm25' => 94.5, 'kat' => 'Tidak Sehat', 'jam' => 3],
                        ['ispu' => 218, 'pm25' => 115.0, 'kat' => 'Berbahaya', 'jam' => 0],
                    ],
                ],
            ];

            foreach ($stasiunData as $st) {
                $stasiunExisting = DB::table('stasiun_pantau')
                    ->where('nama_stasiun', $st['nama_stasiun'])
                    ->first();

                if (!$stasiunExisting) {
                    $stasiunId = DB::table('stasiun_pantau')->insertGetId([
                        'wilayah_id' => $wilayahIds[$st['wilayah']],
                        'nama_stasiun' => $st['nama_stasiun'],
                        'latitude' => $st['latitude'],
                        'longitude' => $st['longitude'],
                        'status_aktif' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    foreach ($st['riwayat'] as $log) {
                        $waktu = now()->subHours($log['jam']);
                        DB::table('log_kualitas_udara')->insert([
                            'stasiun_id' => $stasiunId,
                            'nilai_ispu' => $log['ispu'],
                            'pm25' => $log['pm25'],
                            'kategori' => $log['kat'],
                            'waktu_catat' => $waktu,
                            'created_at' => $waktu,
                            'updated_at' => $waktu,
                        ]);
                    }
                }
            }
        }

        // 4. Seed Modul Pelaporan Bencana & Alert Terverifikasi (Anggota 3)
        if (Schema::hasTable('laporan_bencana') && Schema::hasTable('verifikasi_alert')) {
            $bencanaData = [
                [
                    'user_id' => $warga1Id,
                    'wilayah' => 'Kota',
                    'jenis_bencana' => 'Banjir',
                    'deskripsi' => 'Genangan air setinggi 55 cm akibat luapan drainase utama setelah hujan deras selama 2 jam.',
                    'latitude' => -7.82720000,
                    'longitude' => 112.01580000,
                    'status_validasi' => 'Terverifikasi',
                    'alert' => [
                        'level_siaga' => 'Siaga',
                        'pesan_peringatan' => 'Hindari melintasi ruas jalan utama pusat kota, kendaraan roda dua harap memutar arah.',
                    ],
                ],
                [
                    'user_id' => $warga2Id,
                    'wilayah' => 'Semen',
                    'jenis_bencana' => 'Longsor',
                    'deskripsi' => 'Material tanah dan batu menutup separuh badan jalan penghubung lereng perbukitan.',
                    'latitude' => -7.85150000,
                    'longitude' => 111.95100000,
                    'status_validasi' => 'Terverifikasi',
                    'alert' => [
                        'level_siaga' => 'Awas',
                        'pesan_peringatan' => 'Jalur lereng ditutup total karena potensi longsor susulan. Warga sekitar harap mengungsi ke balai desa.',
                    ],
                ],
                [
                    'user_id' => $warga1Id,
                    'wilayah' => 'Pesantren',
                    'jenis_bencana' => 'Cuaca Ekstrem',
                    'deskripsi' => 'Angin kencang disertai hujan es menyebabkan beberapa dahan pohon tumbang di tepi jalan.',
                    'latitude' => -7.83100000,
                    'longitude' => 112.02750000,
                    'status_validasi' => 'Terverifikasi',
                    'alert' => [
                        'level_siaga' => 'Waspada',
                        'pesan_peringatan' => 'Waspada pohon tumbang dan papan reklame roboh selama 3 jam ke depan.',
                    ],
                ],
                [
                    'user_id' => $warga2Id,
                    'wilayah' => 'Mojoroto',
                    'jenis_bencana' => 'Kebakaran',
                    'deskripsi' => 'Asap tebal terlihat dari area lahan ilalang kering di dekat bantaran sungai.',
                    'latitude' => -7.81100000,
                    'longitude' => 111.99200000,
                    'status_validasi' => 'Menunggu',
                    'alert' => null, // Belum terbit ke peta, siap diuji di panel verifikasi petugas
                ],
            ];

            foreach ($bencanaData as $b) {
                $exists = DB::table('laporan_bencana')
                    ->where('jenis_bencana', $b['jenis_bencana'])
                    ->where('latitude', $b['latitude'])
                    ->exists();

                if (!$exists) {
                    $laporanId = DB::table('laporan_bencana')->insertGetId([
                        'user_id' => $b['user_id'],
                        'wilayah_id' => $wilayahIds[$b['wilayah']],
                        'jenis_bencana' => $b['jenis_bencana'],
                        'deskripsi' => $b['deskripsi'],
                        'foto_bukti' => null,
                        'latitude' => $b['latitude'],
                        'longitude' => $b['longitude'],
                        'status_validasi' => $b['status_validasi'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    if ($b['alert'] !== null) {
                        DB::table('verifikasi_alert')->insert([
                            'laporan_id' => $laporanId,
                            'petugas_id' => $petugasId,
                            'level_siaga' => $b['alert']['level_siaga'],
                            'pesan_peringatan' => $b['alert']['pesan_peringatan'],
                            'waktu_terbit' => $now,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }
            }
        }
    }

    private function upsertUser(string $name, string $email, string $role, string $noHp): int
    {
        $user = DB::table('users')->where('email', $email)->first();
        if ($user) {
            return $user->id;
        }

        return DB::table('users')->insertGetId([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => $role,
            'no_hp' => $noHp,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}