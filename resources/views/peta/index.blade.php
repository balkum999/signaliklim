@extends('layouts.app')
@section('title', 'Peta Pemantauan Real-Time - SiagaIklim')

@push('styles')
<style>
    #map { height: 75vh; width: 100%; border-radius: 10px; }
    .disaster-pin {
        display: flex; align-items: center; justify-content: center;
        width: 32px; height: 32px; border-radius: 50%;
        color: #fff; font-weight: bold; border: 2px solid #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.4);
    }
    .siaga-waspada { background-color: #eab308; color: #111; }
    .siaga-siaga   { background-color: #f97316; }
    .siaga-awas    { background-color: #dc2626; }
    .legend { background: #fff; padding: 10px 14px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.2); font-size: 12px; }
    .legend-dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 6px; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Peta Pantau Kualitas Udara & Peringatan Bencana</h4>
        <small class="text-muted">Klik marker pada peta untuk melihat nilai ISPU, saran mitigasi, dan status peringatan dini.</small>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-2">
        <div id="map"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const map = L.map('map').setView([-7.8228, 112.0119], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap | SiagaIklim'
    }).addTo(map);

    const layerUdara = L.layerGroup().addTo(map);
    const layerBencana = L.layerGroup().addTo(map);

    L.control.layers(null, {
        "Stasiun Kualitas Udara (ISPU)": layerUdara,
        "Peringatan Dini Bencana": layerBencana
    }, { collapsed: false }).addTo(map);

    function getWarnaISPU(kategori) {
        return {
            'Baik': '#16a34a',
            'Sedang': '#2563eb',
            'Tidak Sehat': '#f59e0b',
            'Berbahaya': '#991b1b'
        }[kategori] || '#6b7280';
    }

    function esc(str) {
        if (!str) return '';
        return String(str).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    async function muatDataPeta() {
        try {
            const res = await fetch("{{ route('peta.data') }}");
            const data = await res.json();
            if (data.status !== 'success') return;

            layerUdara.clearLayers();
            layerBencana.clearLayers();

            data.stasiun_udara.forEach(s => {
                const warna = getWarnaISPU(s.kategori);
                L.circleMarker([s.latitude, s.longitude], {
                    radius: 11, fillColor: warna, color: '#fff', weight: 2, fillOpacity: 0.85
                }).bindPopup(`
                    <div style="min-width:210px">
                        <strong>${esc(s.nama_stasiun)}</strong><br>
                        <small>${esc(s.nama_kecamatan)}, ${esc(s.nama_kota)}</small><hr class="my-1">
                        <div>Status: <b style="color:${warna}">${esc(s.kategori)}</b> (ISPU: ${s.nilai_ispu})</div>
                        <div>PM2.5: <b>${s.pm25} µg/m³</b></div>
                        <p class="my-1 small"><b>Saran:</b> ${esc(s.saran_kesehatan)}</p>
                        <small class="text-muted">Update: ${esc(s.waktu_catat)}</small>
                    </div>
                `).addTo(layerUdara);
            });

            data.alert_bencana.forEach(a => {
                const icon = L.divIcon({
                    className: '',
                    html: `<div class="disaster-pin siaga-${a.level_siaga.toLowerCase()}">!</div>`,
                    iconSize: [32, 32], iconAnchor: [16, 16]
                });
                const foto = a.foto_bukti ? `<img src="/storage/${esc(a.foto_bukti)}" class="img-fluid rounded mt-2" style="max-height:120px">` : '';
                L.marker([a.latitude, a.longitude], { icon }).bindPopup(`
                    <div style="min-width:220px">
                        <span class="badge bg-danger">LEVEL ${esc(a.level_siaga.toUpperCase())}</span>
                        <h6 class="mt-1 mb-0 fw-bold">${esc(a.jenis_bencana)}</h6>
                        <small>${esc(a.nama_kecamatan)}, ${esc(a.nama_kota)}</small>
                        <p class="my-1 small"><b>Peringatan:</b> ${esc(a.pesan_peringatan)}</p>
                        ${foto}
                        <small class="text-muted d-block mt-1">Terbit: ${esc(a.waktu_terbit)}</small>
                    </div>
                `).addTo(layerBencana);
            });
        } catch (e) {
            console.error(e);
        }
    }

    const legend = L.control({ position: 'bottomright' });
    legend.onAdd = () => {
        const div = L.DomUtil.create('div', 'legend');
        div.innerHTML = `
            <strong>Kualitas Udara</strong><br>
            <span class="legend-dot" style="background:#16a34a"></span>Baik |
            <span class="legend-dot" style="background:#2563eb"></span>Sedang |
            <span class="legend-dot" style="background:#f59e0b"></span>Tidak Sehat |
            <span class="legend-dot" style="background:#991b1b"></span>Berbahaya
            <hr class="my-1">
            <strong>Status Siaga Bencana</strong><br>
            <span class="legend-dot" style="background:#eab308"></span>Waspada |
            <span class="legend-dot" style="background:#f97316"></span>Siaga |
            <span class="legend-dot" style="background:#dc2626"></span>Awas
        `;
        return div;
    };
    legend.addTo(map);

    muatDataPeta();
    setInterval(muatDataPeta, 60000);
</script>
@endpush