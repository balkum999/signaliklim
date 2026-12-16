<?php

namespace Database\Seeders;

use App\Models\LogKualitasUdara;
use App\Models\RekomendasiMitigasi;
use App\Models\StasiunPantau;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class MitigasiSeeder extends Seeder
{
    public function run(): void
    {
        $mitigasi = [
            [
                'kategori_udara' => 'Baik',
                'saran_kesehatan' => 'Kualitas udara sangat baik dan aman bagi seluruh kelompok masyarakat untuk beraktivitas di luar ruangan.',
                'tindakan_pencegahan' => 'Pertahankan ruang terbuka hijau dan kurangi penggunaan kendaraan bermotor jarak dekat.',
            ],
            [
                'kategori_udara' => 'Sedang',
                'saran_kesehatan' => 'Kualitas udara masih dapat diterima, namun kelompok sensitif (penderita asma/lansia) sebaiknya membatasi aktivitas fisik berat di luar.',
                'tindakan_pencegahan' => 'Pantau pembaruan indeks ISPU berkala dan hindari pembakaran sampah terbuka.',
            ],
            [
                'kategori_udara' => 'Tidak Sehat',
                'saran_kesehatan' => 'Wajib mengenakan masker filtrasi (KN95/N95) saat berada di luar ruangan dan kurangi aktivitas luar ruang.',
                'tindakan_pencegahan' => 'Tutup ventilasi rumah yang menghadap jalan raya dan gunakan penyaring udara (air purifier) bila tersedia.',
            ],
            [
                'kategori_udara' => 'Berbahaya',
                'saran_kesehatan' => 'Kondisi darurat kesehatan. Tetap berada di dalam ruangan tertutup dan segera cari bantuan medis jika mengalami sesak napas.',
                'tindakan_pencegahan' => 'Hentikan seluruh aktivitas luar ruangan, sekolah, dan pembakaran industri sementara waktu.',
            ],
        ];

        foreach ($mitigasi as $item) {
            RekomendasiMitigasi::updateOrCreate(
                ['kategori_udara' => $item['kategori_udara']],
                $item
            );
        }

        // Buat contoh stasiun dan log awal jika tabel wilayah sudah terisi
        $wilayah = Wilayah::first();
        if ($wilayah) {
            $stasiun = StasiunPantau::firstOrCreate(
                ['nama_stasiun' => 'Stasiun AQMS Alun-Alun'],
                [
                    'wilayah_id' => $wilayah->id,
                    'latitude' => $wilayah->latitude,
                    'longitude' => $wilayah->longitude,
                    'status_aktif' => true,
                ]
            );

            if ($stasiun->logs()->count() === 0) {
                $sampel = [
                    ['nilai_ispu' => 42, 'pm25' => 11.4, 'kategori' => 'Baik', 'waktu_catat' => now()->subHours(4)],
                    ['nilai_ispu' => 68, 'pm25' => 24.8, 'kategori' => 'Sedang', 'waktu_catat' => now()->subHours(2)],
                    ['nilai_ispu' => 118, 'pm25' => 58.2, 'kategori' => 'Tidak Sehat', 'waktu_catat' => now()],
                ];

                foreach ($sampel as $log) {
                    $stasiun->logs()->create($log);
                }
            }
        }
    }
}