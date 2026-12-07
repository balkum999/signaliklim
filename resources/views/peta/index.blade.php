@extends('layouts.app')
@section('title', 'Peta Pemantauan Real-Time — SiagaIklim')

@push('styles')
<style>
    .hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #115e59 100%);
        border-radius: 18px;
        color: #fff;
    }

    .pulse-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        background-color: #34d399;
        border-radius: 50%;
        box-shadow: 0 0 0 rgba(52, 211, 153, 0.7);
        animation: pulseLive 1.8s infinite;
    }

    @keyframes pulseLive {
        0% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.7); }
        70% { box-shadow: 0 0 0 8px rgba(52, 211, 153, 0); }
        100% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); }
    }

    .kpi-card {
        transition: transform 0.2s ease;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
    }

    .kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
    }

    #map {
        height: 560px;
        width: 100%;
        border-radius: 14px;
        z-index: 1;
    }

    @media (max-width: 768px) {
        #map { height: 400px; }
    }

    .feed-panel {
        height: 560px;
        display: flex;
        flex-direction: column;
    }

    .feed-list {
        overflow-y: auto;
        flex: 1;
        padding-right: 4px;
    }

    .feed-item {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all 0.18s ease;
        background: #fff;
    }

    .feed-item:hover {
        border-color: #0d9488;
        background-color: #f0fdfa;
        transform: translateX(3px);
    }

    /* Marker Bencana Custom */
    .disaster-pin {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        color: #fff;
        font-weight: 800;
        font-size: 15px;
        border: 3px solid #fff;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
    }
    .siaga-waspada { background-color: #eab308; color: #111827; }
    .siaga-siaga   { background-color: #f97316; }
    .siaga-awas    { background-color: #dc2626; }

    .legend-bar {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        border-radius: 0 0 14px 14px;
        font-size: 0.8rem;
    }

    .dot-indikator {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 5px;
    }
</style>
@endpush

@section('content')
<!-- 1. Hero Header + Tombol Aksi Cepat -->
<div class="hero-banner p-4 mb-4 shadow-sm">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <div class="d-inline-flex align-items-center gap-2 bg-white bg-opacity-10 px-3 py-1 rounded-pill small mb-2">
                <span class="pulse-dot"></span>
                <span>Pemantauan Real-Time • Diperbarui otomatis tiap 60 detik</span>
            </div>
            <h3 class="fw-bold mb-1">Peta Kualitas Udara & Peringatan Dini Bencana Iklim</h3>
            <p class="mb-0 text-white-50 small">
                Pantau indeks polusi udara (ISPU) dan titik kejadian bencana terverifikasi di wilayah Anda secara langsung.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
            @auth
                @if(Route::has('bencana.lapor'))
                    <a href="{{ route('bencana.lapor') }}" class="btn btn-danger fw-semibold px-3 py-2 rounded-3 shadow-sm">
                        <i class="bi bi-megaphone-fill me-1"></i> Laporkan Bencana
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-warning text-dark fw-semibold px-3 py-2 rounded-3 shadow-sm">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Melapor
                </a>
            @endauth

            @if(Route::has('udara.grafik'))
                <a href="{{ route('udara.grafik') }}" class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3">
                    <i class="bi bi-bar-chart-line me-1"></i> Grafik Tren
                </a>
            @endif
        </div>
    </div>
</div>

<!-- 2. Empat Kartu Ringkasan KPI (Memudahkan Membaca Kondisi Sekilas) -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card-modern kpi-card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-broadcast-pin"></i>
                </div>
                <div>
                    <div class="text-muted small">Stasiun Aktif</div>
                    <div class="fs-4 fw-bold" id="statStasiun">0</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card-modern kpi-card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-success bg-opacity-10 text-success" id="iconUdaraBox">
                    <i class="bi bi-wind"></i>
                </div>
                <div>
                    <div class="text-muted small">Udara Tertinggi</div>
                    <div class="fw-bold fs-6" id="statUdaraTertinggi">Memuat...</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card-modern kpi-card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-diamond-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Alert Bencana</div>
                    <div class="fs-4 fw-bold text-danger" id="statBencana">0</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card-modern kpi-card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-shield-exclamation"></i>
                </div>
                <div>
                    <div class="text-muted small">Status Tertinggi</div>
                    <div class="fw-bold fs-6" id="statLevelSiaga">Kondusif</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. Split View: Peta Interaktif + Sidebar Daftar Pantauan -->
<div class="row g-4 mb-4">
    <!-- Kolom Kiri: Peta & Filter Layer -->
    <div class="col-lg-8">
        <div class="card-modern overflow-hidden">
            <div class="p-3 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="btn-group btn-group-sm" role="group" aria-label="Filter Layer Peta">
                    <button type="button" class="btn btn-dark active" id="filterSemua" onclick="setFilterLayer('semua')">
                        Semua Titik
                    </button>
                    <button type="button" class="btn btn-outline-dark" id="filterUdara" onclick="setFilterLayer('udara')">
                        <i class="bi bi-circle-fill text-primary me-1" style="font-size: 8px;"></i> Kualitas Udara
                    </button>
                    <button type="button" class="btn btn-outline-dark" id="filterBencana" onclick="setFilterLayer('bencana')">
                        <i class="bi bi-exclamation-circle-fill text-danger me-1"></i> Bencana Iklim
                    </button>
                </div>

                <button type="button" class="btn btn-light btn-sm border" onclick="resetZoomPeta()" title="Kembalikan posisi peta">
                    <i class="bi bi-arrows-fullscreen me-1"></i> Reset Posisi
                </button>
            </div>

            <div class="p-2 bg-white">
                <div id="map"></div>
            </div>

            <!-- Legenda Horizontal Mudah Dibaca -->
            <div class="legend-bar px-3 py-2 d-flex flex-wrap justify-content-between gap-2">
                <div>
                    <strong class="me-2">Udara (ISPU):</strong>
                    <span class="me-2"><span class="dot-indikator" style="background:#16a34a"></span>Baik</span>
                    <span class="me-2"><span class="dot-indikator" style="background:#2563eb"></span>Sedang</span>
                    <span class="me-2"><span class="dot-indikator" style="background:#f59e0b"></span>Tidak Sehat</span>
                    <span><span class="dot-indikator" style="background:#991b1b"></span>Berbahaya</span>
                </div>
                <div>
                    <strong class="me-2">Siaga Bencana:</strong>
                    <span class="me-2"><span class="dot-indikator" style="background:#eab308"></span>Waspada</span>
                    <span class="me-2"><span class="dot-indikator" style="background:#f97316"></span>Siaga</span>
                    <span><span class="dot-indikator" style="background:#dc2626"></span>Awas</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Panel Daftar Pantauan Langsung -->
    <div class="col-lg-4">
        <div class="card-modern p-3 feed-panel">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-list-ul me-1 text-teal"></i> Pantauan Langsung</h6>
                <small class="text-muted" id="lastUpdateText">Memuat...</small>
            </div>
            <p class="text-muted small mb-2">Klik salah satu lokasi di bawah untuk menyorot titiknya di peta:</p>

            <!-- Tab Navigasi Bencana vs Udara -->
            <ul class="nav nav-pills nav-fill bg-light p-1 rounded-3 mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active py-1 small" data-bs-toggle="pill" data-bs-target="#tabBencana" type="button">
                        Bencana (<span id="badgeCountBencana">0</span>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-1 small" data-bs-toggle="pill" data-bs-target="#tabUdara" type="button">
                        Stasiun Udara (<span id="badgeCountUdara">0</span>)
                    </button>
                </li>
            </ul>

            <div class="tab-content feed-list">
                <div class="tab-pane fade show active" id="tabBencana">
                    <div id="listBencanaContainer" class="text-center text-muted small py-4">
                        Memuat data peringatan bencana...
                    </div>
                </div>
                <div class="tab-pane fade" id="tabUdara">
                    <div id="listUdaraContainer" class="text-center text-muted small py-4">
                        Memuat data stasiun udara...
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. Panduan Singkat Cara Membaca Peta (3 Langkah) -->
<div class="card-modern p-3">
    <div class="row g-3 align-items-center text-center text-md-start">
        <div class="col-md-4">
            <div class="d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
                <span class="badge bg-primary rounded-circle p-2 fs-6" style="width:34px;height:34px;">1</span>
                <div class="small">
                    <strong>Lingkaran Berwarna</strong><br>
                    <span class="text-muted">Menunjukkan titik sensor kualitas udara (ISPU) beserta saran kesehatan.</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
                <span class="badge bg-danger rounded-circle p-2 fs-6" style="width:34px;height:34px;">2</span>
                <div class="small">
                    <strong>Pin Tanda Seru (!)</strong><br>
                    <span class="text-muted">Menunjukkan laporan bencana warga yang sudah diverifikasi petugas.</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
                <span class="badge bg-success rounded-circle p-2 fs-6" style="width:34px;height:34px;">3</span>
                <div class="small">
                    <strong>Klik Marker atau Daftar</strong><br>
                    <span class="text-muted">Untuk melihat foto lapangan, nilai PM2.5, dan instruksi mitigasi.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const DEFAULT_CENTER = [-7.8228, 112.0119];
    const DEFAULT_ZOOM = 12;

    const map = L.map('map').setView(DEFAULT_CENTER, DEFAULT_ZOOM);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap | SiagaIklim'
    }).addTo(map);

    const layerUdara = L.layerGroup().addTo(map);
    const layerBencana = L.layerGroup().addTo(map);

    // Simpan referensi marker agar bisa diklik dari sidebar
    const markerStasiunMap = {};
    const markerBencanaMap = {};

    function resetZoomPeta() {
        map.flyTo(DEFAULT_CENTER, DEFAULT_ZOOM);
    }

    function setFilterLayer(mode) {
        ['filterSemua', 'filterUdara', 'filterBencana'].forEach(id => {
            const btn = document.getElementById(id);
            btn.classList.remove('btn-dark', 'active');
            btn.classList.add('btn-outline-dark');
        });

        if (mode === 'semua') {
            document.getElementById('filterSemua').classList.replace('btn-outline-dark', 'btn-dark');
            if (!map.hasLayer(layerUdara)) map.addLayer(layerUdara);
            if (!map.hasLayer(layerBencana)) map.addLayer(layerBencana);
        } else if (mode === 'udara') {
            document.getElementById('filterUdara').classList.replace('btn-outline-dark', 'btn-dark');
            if (!map.hasLayer(layerUdara)) map.addLayer(layerUdara);
            if (map.hasLayer(layerBencana)) map.removeLayer(layerBencana);
        } else if (mode === 'bencana') {
            document.getElementById('filterBencana').classList.replace('btn-outline-dark', 'btn-dark');
            if (map.hasLayer(layerUdara)) map.removeLayer(layerUdara);
            if (!map.hasLayer(layerBencana)) map.addLayer(layerBencana);
        }
    }

    function fokusKeStasiun(id, lat, lng) {
        setFilterLayer('semua');
        map.flyTo([lat, lng], 15, { duration: 0.8 });
        if (markerStasiunMap[id]) {
            markerStasiunMap[id].openPopup();
        }
    }

    function fokusKeBencana(id, lat, lng) {
        setFilterLayer('semua');
        map.flyTo([lat, lng], 15, { duration: 0.8 });
        if (markerBencanaMap[id]) {
            markerBencanaMap[id].openPopup();
        }
    }

    function getWarnaISPU(kategori) {
        return {
            'Baik': '#16a34a',
            'Sedang': '#2563eb',
            'Tidak Sehat': '#f59e0b',
            'Berbahaya': '#991b1b'
        }[kategori] || '#6b7280';
    }

    function getBadgeBootstrapISPU(kategori) {
        return {
            'Baik': 'bg-success',
            'Sedang': 'bg-primary',
            'Tidak Sehat': 'bg-warning text-dark',
            'Berbahaya': 'bg-danger'
        }[kategori] || 'bg-secondary';
    }

    function esc(str) {
        if (!str) return '';
        return String(str).replace(/[&<>"']/g, m => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));
    }

    async function muatDataPeta() {
        try {
            const res = await fetch("{{ route('peta.data') }}");
            const data = await res.json();
            if (data.status !== 'success') return;

            layerUdara.clearLayers();
            layerBencana.clearLayers();

            const stasiunList = data.stasiun_udara || [];
            const bencanaList = data.alert_bencana || [];

            // Update KPI Cards
            document.getElementById('statStasiun').textContent = stasiunList.length;
            document.getElementById('statBencana').textContent = bencanaList.length;
            document.getElementById('badgeCountUdara').textContent = stasiunList.length;
            document.getElementById('badgeCountBencana').textContent = bencanaList.length;

            // Hitung ISPU tertinggi untuk kartu ringkasan
            if (stasiunList.length > 0) {
                const terburuk = stasiunList.reduce((max, cur) => Number(cur.nilai_ispu) > Number(max.nilai_ispu) ? cur : max, stasiunList[0]);
                document.getElementById('statUdaraTertinggi').innerHTML =
                    `<span class="badge ${getBadgeBootstrapISPU(terburuk.kategori)}">${esc(terburuk.kategori)}</span> <small class="text-muted">(${terburuk.nilai_ispu})</small>`;
            } else {
                document.getElementById('statUdaraTertinggi').textContent = 'Belum ada data';
            }

            // Hitung Level Siaga Tertinggi
            const bobotSiaga = { 'Awas': 3, 'Siaga': 2, 'Waspada': 1 };
            if (bencanaList.length > 0) {
                const topAlert = bencanaList.reduce((max, cur) => (bobotSiaga[cur.level_siaga] || 0) > (bobotSiaga[max.level_siaga] || 0) ? cur : max, bencanaList[0]);
                const badgeSiaga = topAlert.level_siaga === 'Awas' ? 'bg-danger' : (topAlert.level_siaga === 'Siaga' ? 'bg-warning text-dark' : 'bg-info text-dark');
                document.getElementById('statLevelSiaga').innerHTML = `<span class="badge ${badgeSiaga}">${esc(topAlert.level_siaga.toUpperCase())}</span>`;
            } else {
                document.getElementById('statLevelSiaga').innerHTML = `<span class="badge bg-success">AMAN</span>`;
            }

            // Render Marker & Sidebar Stasiun Udara
            const udaraContainer = document.getElementById('listUdaraContainer');
            if (stasiunList.length === 0) {
                udaraContainer.innerHTML = `<div class="py-4 text-muted">Belum ada stasiun pantau aktif.</div>`;
            } else {
                udaraContainer.innerHTML = '';
                stasiunList.forEach(s => {
                    const warna = getWarnaISPU(s.kategori);
                    const marker = L.circleMarker([s.latitude, s.longitude], {
                        radius: 12,
                        fillColor: warna,
                        color: '#ffffff',
                        weight: 2.5,
                        fillOpacity: 0.9
                    }).bindPopup(`
                        <div style="min-width:225px">
                            <span class="badge ${getBadgeBootstrapISPU(s.kategori)} mb-1">${esc(s.kategori)}</span>
                            <h6 class="fw-bold mb-0">${esc(s.nama_stasiun)}</h6>
                            <small class="text-muted">${esc(s.nama_kecamatan)}, ${esc(s.nama_kota)}</small>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Indeks ISPU:</span><strong>${s.nilai_ispu}</strong>
                            </div>
                            <div class="d-flex justify-content-between small mb-2">
                                <span>Partikel PM2.5:</span><strong>${s.pm25} µg/m³</strong>
                            </div>
                            <div class="bg-light p-2 rounded small">
                                <strong>Saran Kesehatan:</strong><br>${esc(s.saran_kesehatan)}
                            </div>
                            <small class="text-muted d-block mt-2"><i class="bi bi-clock"></i> ${esc(s.waktu_catat)}</small>
                        </div>
                    `).addTo(layerUdara);

                    markerStasiunMap[s.stasiun_id] = marker;

                    udaraContainer.innerHTML += `
                        <div class="feed-item" onclick="fokusKeStasiun(${s.stasiun_id}, ${s.latitude}, ${s.longitude})">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold small">${esc(s.nama_stasiun)}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">${esc(s.nama_kecamatan)}, ${esc(s.nama_kota)}</div>
                                </div>
                                <span class="badge ${getBadgeBootstrapISPU(s.kategori)}">${esc(s.kategori)}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top small">
                                <span>ISPU: <strong>${s.nilai_ispu}</strong> | PM2.5: <strong>${s.pm25}</strong></span>
                                <span class="text-primary fw-semibold" style="font-size:0.75rem;">Lihat <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </div>
                    `;
                });
            }

            // Render Marker & Sidebar Bencana
            const bencanaContainer = document.getElementById('listBencanaContainer');
            if (bencanaList.length === 0) {
                bencanaContainer.innerHTML = `
                    <div class="py-4">
                        <i class="bi bi-shield-check fs-2 text-success d-block mb-1"></i>
                        <div class="fw-semibold text-dark">Tidak Ada Peringatan Aktif</div>
                        <div class="text-muted" style="font-size:0.78rem;">Seluruh wilayah terpantau kondusif.</div>
                    </div>`;
            } else {
                bencanaContainer.innerHTML = '';
                bencanaList.forEach(a => {
                    const icon = L.divIcon({
                        className: '',
                        html: `<div class="disaster-pin siaga-${a.level_siaga.toLowerCase()}">!</div>`,
                        iconSize: [34, 34],
                        iconAnchor: [17, 17]
                    });

                    const foto = a.foto_bukti
                        ? `<img src="/storage/${esc(a.foto_bukti)}" class="img-fluid rounded mt-2 border" style="max-height:125px;width:100%;object-fit:cover;">`
                        : '';

                    const marker = L.marker([a.latitude, a.longitude], { icon }).bindPopup(`
                        <div style="min-width:230px">
                            <span class="badge bg-danger mb-1">LEVEL ${esc(a.level_siaga.toUpperCase())}</span>
                            <h6 class="fw-bold mb-0">${esc(a.jenis_bencana)}</h6>
                            <small class="text-muted">${esc(a.nama_kecamatan)}, ${esc(a.nama_kota)}</small>
                            <div class="alert alert-warning py-1 px-2 my-2 small mb-1">
                                <strong>Instruksi Petugas:</strong><br>${esc(a.pesan_peringatan)}
                            </div>
                            <p class="small text-muted mb-1">${esc(a.deskripsi)}</p>
                            ${foto}
                            <small class="text-muted d-block mt-2"><i class="bi bi-clock"></i> ${esc(a.waktu_terbit)}</small>
                        </div>
                    `).addTo(layerBencana);

                    markerBencanaMap[a.laporan_id] = marker;

                    const badgeLvl = a.level_siaga === 'Awas' ? 'bg-danger' : (a.level_siaga === 'Siaga' ? 'bg-warning text-dark' : 'bg-info text-dark');
                    bencanaContainer.innerHTML += `
                        <div class="feed-item border-danger border-opacity-25" onclick="fokusKeBencana(${a.laporan_id}, ${a.latitude}, ${a.longitude})">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="fw-bold text-danger small">${esc(a.jenis_bencana)}</span>
                                    <div class="text-muted" style="font-size: 0.75rem;">${esc(a.nama_kecamatan)}, ${esc(a.nama_kota)}</div>
                                </div>
                                <span class="badge ${badgeLvl}">${esc(a.level_siaga)}</span>
                            </div>
                            <p class="small text-dark mt-2 mb-1">${esc(a.pesan_peringatan)}</p>
                            <div class="d-flex justify-content-between align-items-center mt-1 small text-muted" style="font-size:0.73rem;">
                                <span>${esc(a.waktu_terbit)}</span>
                                <span class="text-danger fw-semibold">Lokasi <i class="bi bi-geo-alt-fill"></i></span>
                            </div>
                        </div>
                    `;
                });
            }

            const now = new Date();
            document.getElementById('lastUpdateText').textContent =
                now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';

        } catch (err) {
            console.error('Gagal memuat data spasial:', err);
        }
    }

    muatDataPeta();
    setInterval(muatDataPeta, 60000);
</script>
@endpush