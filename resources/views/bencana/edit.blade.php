@extends('layouts.app')
@section('title', 'Edit Laporan Bencana — SiagaIklim')

@push('styles')
<style>
    #pickerMap { height: 390px; width: 100%; border-radius: 12px; border: 1px solid #cbd5e1; }
    .jenis-card {
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        cursor: pointer;
        transition: all 0.18s ease;
        text-align: center;
    }
    .btn-check:checked + .jenis-card {
        border-color: #d97706;
        background-color: #fffbeb;
        color: #b45309;
        font-weight: 700;
    }
    .upload-zone {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 18px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
    }
    .upload-zone:hover { border-color: #0d9488; background: #f0fdfa; }
</style>
@endpush

@section('content')
<div class="mb-3">
    <a href="{{ route('bencana.riwayat') }}" class="text-decoration-none small fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Laporan
    </a>
</div>

<div class="mb-3">
    <h4 class="fw-bold mb-1"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Laporan Bencana #{{ $laporan->id }}</h4>
    <p class="text-muted small mb-0">Perbarui detail kejadian, foto bukti, atau titik lokasi selama laporan belum diproses petugas.</p>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-modern p-4">
            <form action="{{ route('bencana.update', $laporan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small fw-semibold">1. Wilayah Kejadian</label>
                    <select name="wilayah_id" id="selectWilayah" class="form-select @error('wilayah_id') is-invalid @enderror" required>
                        @foreach($wilayah as $w)
                            <option value="{{ $w->id }}"
                                    data-lat="{{ $w->latitude }}"
                                    data-lng="{{ $w->longitude }}"
                                    {{ old('wilayah_id', $laporan->wilayah_id) == $w->id ? 'selected' : '' }}>
                                {{ $w->nama_kecamatan }} — {{ $w->nama_kota }}
                            </option>
                        @endforeach
                    </select>
                    @error('wilayah_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">2. Kategori Bencana</label>
                    @php
                        $kategoriList = [
                            ['nama' => 'Banjir', 'ikon' => 'bi-water'],
                            ['nama' => 'Longsor', 'ikon' => 'bi-sign-stop-fill'],
                            ['nama' => 'Kebakaran', 'ikon' => 'bi-fire'],
                            ['nama' => 'Cuaca Ekstrem', 'ikon' => 'bi-cloud-lightning-rain-fill'],
                        ];
                    @endphp
                    <div class="row g-2">
                        @foreach($kategoriList as $idx => $kat)
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="jenis_bencana" id="jenis{{ $idx }}" value="{{ $kat['nama'] }}" {{ old('jenis_bencana', $laporan->jenis_bencana) === $kat['nama'] ? 'checked' : '' }} required>
                            <label class="jenis-card w-100" for="jenis{{ $idx }}">
                                <i class="bi {{ $kat['ikon'] }} fs-4 d-block mb-1"></i>
                                <span class="small">{{ $kat['nama'] }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    @error('jenis_bencana')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">3. Deskripsi Kondisi Lapangan</label>
                    <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Latitude</label>
                        <input type="text" name="latitude" id="inputLat" class="form-control bg-light font-monospace @error('latitude') is-invalid @enderror" value="{{ old('latitude', $laporan->latitude) }}" readonly required>
                        @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Longitude</label>
                        <input type="text" name="longitude" id="inputLng" class="form-control bg-light font-monospace @error('longitude') is-invalid @enderror" value="{{ old('longitude', $laporan->longitude) }}" readonly required>
                        @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">4. Ganti Foto Bukti <span class="text-muted fw-normal">(Opsional, JPG/PNG Maks 2MB)</span></label>
                    <div class="upload-zone" onclick="document.getElementById('inputFoto').click()">
                        <i class="bi bi-camera fs-3 text-muted d-block mb-1"></i>
                        <div class="small fw-semibold">Klik untuk mengganti foto bukti</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Kosongkan jika tidak ingin mengganti foto sebelumnya</div>
                    </div>
                    <input type="file" name="foto_bukti" id="inputFoto" accept="image/jpeg,image/png" class="d-none @error('foto_bukti') is-invalid @enderror">
                    @error('foto_bukti')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    <img id="previewFoto"
                         src="{{ $laporan->foto_bukti ? asset('storage/' . $laporan->foto_bukti) : '' }}"
                         class="img-fluid rounded-3 mt-2 border {{ $laporan->foto_bukti ? '' : 'd-none' }}"
                         style="max-height: 170px; width: 100%; object-fit: cover;"
                         alt="Preview Bukti">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('bencana.riwayat') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-warning fw-semibold px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-modern p-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Sesuaikan Titik Lokasi</h6>
                <button type="button" id="btnGps" class="btn btn-outline-primary btn-sm rounded-pill">
                    <i class="bi bi-crosshair me-1"></i> Gunakan Lokasi GPS Saya
                </button>
            </div>
            <p class="text-muted small mb-3">Klik di peta atau geser pin biru untuk memperbarui koordinat lokasi kejadian.</p>
            <div id="pickerMap"></div>
            <div id="gpsStatus" class="small text-muted mt-2"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const inputLat = document.getElementById('inputLat');
    const inputLng = document.getElementById('inputLng');
    const selectWilayah = document.getElementById('selectWilayah');
    const gpsStatus = document.getElementById('gpsStatus');

    const initLat = parseFloat(inputLat.value) || -7.8228;
    const initLng = parseFloat(inputLng.value) || 112.0119;

    const pickerMap = L.map('pickerMap').setView([initLat, initLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(pickerMap);

    const marker = L.marker([initLat, initLng], { draggable: true }).addTo(pickerMap);

    function setKoordinat(lat, lng, zoom = null) {
        const fixedLat = Number(lat).toFixed(6);
        const fixedLng = Number(lng).toFixed(6);
        inputLat.value = fixedLat;
        inputLng.value = fixedLng;
        marker.setLatLng([fixedLat, fixedLng]);
        if (zoom) pickerMap.flyTo([fixedLat, fixedLng], zoom);
    }

    marker.on('dragend', () => {
        const pos = marker.getLatLng();
        setKoordinat(pos.lat, pos.lng);
    });

    pickerMap.on('click', (e) => setKoordinat(e.latlng.lat, e.latlng.lng));

    selectWilayah.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const lat = opt.getAttribute('data-lat');
        const lng = opt.getAttribute('data-lng');
        if (lat && lng) setKoordinat(lat, lng, 14);
    });

    document.getElementById('btnGps').addEventListener('click', function () {
        if (!navigator.geolocation) {
            gpsStatus.innerHTML = '<span class="text-danger">Browser Anda tidak mendukung fitur GPS.</span>';
            return;
        }
        gpsStatus.innerHTML = '<i class="bi bi-hourglass-split"></i> Mengambil titik lokasi perangkat...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                setKoordinat(pos.coords.latitude, pos.coords.longitude, 16);
                gpsStatus.innerHTML = '<span class="text-success fw-semibold"><i class="bi bi-check-circle-fill"></i> Titik koordinat dikunci dari GPS perangkat.</span>';
            },
            () => {
                gpsStatus.innerHTML = '<span class="text-warning">Gagal mengakses GPS. Silakan klik titik lokasi secara manual di peta.</span>';
            },
            { enableHighAccuracy: true }
        );
    });

    document.getElementById('inputFoto').addEventListener('change', function (e) {
        const preview = document.getElementById('previewFoto');
        const file = e.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    });
</script>
@endpush