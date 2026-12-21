# SiagaIklim — Peta Pantau Kualitas Udara & Bencana Iklim (SDG 13)

**SiagaIklim** adalah aplikasi web berbasis **Laravel** untuk pemantauan kualitas udara (*Indeks Standar Pencemar Udara / ISPU*) dan sistem peringatan dini (*early warning*) bencana iklim berbasis partisipasi warga (*crowdsourcing*). Proyek ini dikembangkan untuk mendukung target **SDG 13: Penanganan Perubahan Iklim (Climate Action)**.


## Deskripsi Masalah (SDG 13 — Climate Action)

Meningkatnya intensitas cuaca ekstrem, banjir lokal, tanah longsor, serta penurunan kualitas udara akibat emisi dan pembakaran lahan membuat masyarakat membutuhkan informasi lingkungan yang cepat, akurat, dan mudah dipahami di tingkat kecamatan. Selama ini data kualitas udara dan peringatan kejadian bencana sering tersebar di berbagai kanal tanpa validasi terpusat maupun panduan mitigasi yang jelas bagi warga terdampak. **SiagaIklim** hadir sebagai platform *early warning* berbasis web yang menggabungkan pemantauan sensor ISPU/PM2.5 dengan laporan lapangan warga (*crowdsourcing*) yang diverifikasi petugas sebelum ditampilkan ke peta publik.


## TABEL ERD
```mermaid

erDiagram
    users ||--o{ laporan_bencana : "melaporkan"
    users ||--o{ verifikasi_alert : "memvalidasi (petugas_id)"
    wilayah ||--o{ stasiun_pantau : "memiliki"
    wilayah ||--o{ laporan_bencana : "lokasi"
    stasiun_pantau ||--o{ log_kualitas_udara : "mencatat"
    rekomendasi_mitigasi ||--o{ log_kualitas_udara : "acuan kategori"
    laporan_bencana ||--o| verifikasi_alert : "diterbitkan menjadi"

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, petugas, warga"
        string no_hp
        timestamp created_at
        timestamp updated_at
    }

    wilayah {
        bigint id PK
        string nama_kecamatan
        string nama_kota
        decimal latitude
        decimal longitude
        int populasi_terdampak
        timestamp created_at
        timestamp updated_at
    }

    stasiun_pantau {
        bigint id PK
        bigint wilayah_id FK
        string nama_stasiun
        decimal latitude
        decimal longitude
        boolean status_aktif
        timestamp created_at
        timestamp updated_at
    }

    rekomendasi_mitigasi {
        bigint id PK
        enum kategori_udara UK "Baik, Sedang, Tidak Sehat, Berbahaya"
        text saran_kesehatan
        text tindakan_pencegahan
        timestamp created_at
        timestamp updated_at
    }

    log_kualitas_udara {
        bigint id PK
        bigint stasiun_id FK
        int nilai_ispu
        decimal pm25
        enum kategori FK
        datetime waktu_catat
        timestamp created_at
        timestamp updated_at
    }

    laporan_bencana {
        bigint id PK
        bigint user_id FK
        bigint wilayah_id FK
        enum jenis_bencana "Banjir, Longsor, Kebakaran, Cuaca Ekstrem"
        text deskripsi
        string foto_bukti
        decimal latitude
        decimal longitude
        enum status_validasi "Menunggu, Terverifikasi, Ditolak"
        timestamp created_at
        timestamp updated_at
    }

    verifikasi_alert {
        bigint id PK
        bigint laporan_id FK, UK
        bigint petugas_id FK
        enum level_siaga "Waspada, Siaga, Awas"
        text pesan_peringatan
        timestamp waktu_terbit
        timestamp created_at
        timestamp updated_at
    }
```




## Fitur Utama

### Publik (Tanpa Login)
- **Peta Interaktif Real-Time (Leaflet.js):** Menampilkan titik stasiun pemantau kualitas udara (berkode warna kategori ISPU) dan pin peringatan dini bencana terverifikasi.
- **Ringkasan KPI & Pantauan Langsung:** Kartu statistik status udara tertinggi, jumlah stasiun aktif, level siaga tertinggi, filter lapisan peta, serta fitur *click-to-fly* dari daftar pantauan ke lokasi di peta.
- **Grafik Tren Kualitas Udara (Chart.js):** Riwayat 20 pencatatan terakhir nilai ISPU dan konsentrasi partikel PM2.5 per stasiun.

### Warga (`role: warga`)
- **Registrasi, Login, Edit Profil & Ubah Password:** Manajemen akun mandiri dengan autentikasi sesi dan proteksi peran (RBAC).
- **Lapor Bencana Iklim:** Pengiriman laporan lapangan (`Banjir`, `Longsor`, `Kebakaran`, `Cuaca Ekstrem`) dilengkapi **Leaflet Coordinate Picker**, tombol kunci GPS perangkat, dan unggah foto bukti (`JPG/PNG`, maks. 2 MB).
- **Riwayat, Edit & Pembatalan Laporan:** Memantau status validasi petugas dan mengubah/membatalkan laporan selama masih berstatus `Menunggu`.

### Petugas BPBD / DLH (`role: petugas`)
- **Panel Moderasi & Penerbitan Alert:** Memverifikasi atau menolak laporan warga serta menerbitkan level siaga (`Waspada`, `Siaga`, `Awas`) beserta instruksi keselamatan ke peta utama.
- **CRUD Stasiun Pantau & Log Kualitas Udara:** Menambah stasiun dengan peta pemilih koordinat, menginput data sensor ISPU & PM2.5 dengan penentuan kategori otomatis, serta mengelola teks rekomendasi mitigasi.

### Admin (`role: admin`)
- Seluruh akses Petugas.
- **CRUD Master Wilayah:** Pengelolaan data kecamatan/kota, populasi terdampak, dan koordinat pusat wilayah dengan peta interaktif.
- **Manajemen Akun & Role:** Pencarian/filter akun, mengubah hak akses (`warga` ↔ `petugas` ↔ `admin`), dan penghapusan akun dengan proteksi integritas data.

## Teknologi yang Digunakan

- **Backend:** PHP 8.4+, Laravel 13
- **Database:** MySQL / MariaDB (`db_siaga_iklim`)
- **Frontend:** Blade Template, Bootstrap 5.3, Bootstrap Icons, Plus Jakarta Sans
- **Visualisasi Spasial & Grafik:** Leaflet.js 1.9.4 (OpenStreetMap), Chart.js

## Skema Database & Pembagian Modul Tim (3 Orang)

Repositori menggunakan pemisahan folder controller, views, dan route (`routes/web.php`, `routes/udara.php`, `routes/bencana.php`) untuk meminimalkan konflik saat kolaborasi Git.

| Anggota | Modul Tanggung Jawab | Tabel Database | File Route |
| :--- | :--- | :--- | :--- |
| **Anggota 1 (Kapten)** | Core, Auth, Profil, Manajemen User, Master Wilayah & Peta Utama | `users`, `wilayah` | `routes/web.php` |
| **Anggota 2** | Stasiun Pantau, Input Log ISPU, Panduan Mitigasi & Grafik Tren | `stasiun_pantau`, `rekomendasi_mitigasi`, `log_kualitas_udara` | `routes/udara.php` |
| **Anggota 3** | Crowdsourcing Laporan Bencana & Panel Verifikasi Alert | `laporan_bencana`, `verifikasi_alert` | `routes/bencana.php` |

## Panduan Instalasi Lokal

1. **Clone repositori dan masuk ke folder proyek:**
   ```bash
   git clone https://github.com/balkum999/signaliklim.git
   cd signaliklim
   ```

2. **Pasang dependensi Composer:**
   ```bash
   composer install
   ```

3. **Salin dan atur file `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan layanan MySQL (XAMPP / MariaDB) aktif, buat database kosong bernama **`db_siaga_iklim`** (`utf8mb4_unicode_ci`), lalu sesuaikan konfigurasi database di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_siaga_iklim
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan migrasi dan seeder data demo:**
   ```bash
   php artisan migrate
   php artisan db:seed --class=DemoPetaSeeder
   ```

5. **Buat symbolic link untuk foto bukti bencana:**
   ```bash
   php artisan storage:link
   ```

6. **Jalankan server pengembangan:**
   ```bash
   php artisan serve
   ```
   Buka aplikasi di browser pada `http://127.0.0.1:8000`.

## Akun Uji Coba (Seeder)

| Peran | Email | Kata Sandi |
| :--- | :--- | :--- |
| **Admin** | `admin@siagaiklim.id` | `password123` |
| **Petugas BPBD** | `petugas@siagaiklim.id` | `password123` |
| **Warga** | `warga@siagaiklim.id` | `password123` |

## Business Value

- **B2G Analytics:** Data kualitas udara mikro-lokal dan titik laporan bencana terverifikasi bagi BPBD/DLH untuk mendukung respons cepat dan indikator SDG 13.1.
- **B2B API Ready:** Endpoint spasial `/peta/data` siap dikembangkan menjadi layanan peringatan cuaca ekstrem bagi sektor logistik, konstruksi, dan asuransi.
- **Freemium & CSR/ESG:** Akses informasi publik gratis bagi masyarakat dengan peluang sponsor perusahaan untuk pemeliharaan titik stasiun pantau.