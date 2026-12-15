@extends('layouts.app')
@section('title', 'Lapor Bencana Iklim - SiagaIklim')

@push('styles')
<style>
    #pickerMap { height: 340px; width: 100%; border-radius: 8px; border: 1px solid #dee2e6; }
</style>
@endpush

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1">Form Pelaporan Bencana Iklim</h4>
                <p class="text-muted small mb-3">Laporkan kondisi darurat di sekitar Anda untuk ditinjau petugas BPBD/DLH.</p>

                <form action="{{ route('bencana.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Wilayah Kejadian</label>
                        <select name="wilayah_id" id="selectWilayah" class="form-select @error('wilayah_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kecamatan / Kota --</option>
                            @foreach($wilayah as $w)
                                <option value="{{ $w->id }}"
                                        data-lat="{{ $w->latitude }}"
                                        data-lng="{{ $w->longitude }}"
                                        {{ old('wilayah_id') == $w->id ? 'selected' : '' }}>
                                    {{ $w->nama_kecamatan }} - {{ $w->nama_kota }}
                                </option>
                            @endforeach
                        </select>
                        @error('wilayah_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Bencana</label>
                        <select name="jenis_bencana" class="form-select @error('jenis_bencana') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori Bencana --</option>
                            @foreach(['Banjir', 'Longsor', 'Kebakaran', 'Cuaca Ekstrem'] as $jenis)
                                <option value="{{ $jenis }}" {{ old('jenis_bencana') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                            @endforeach
                        </select>
                        @error('jenis_bencana')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Kondisi Lapangan</label>
                        <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Jelaskan tinggi genangan, luas terdampak, atau situasi terkini..." required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Latitude</label>
                            <input type="text" name="latitude" id="inputLat" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude', '-7.822800') }}" readonly required>
                            @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" name="longitude" id="inputLng" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude', '112.011900') }}" readonly required>
                            @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto Bukti Lapangan (JPG/PNG, Maks 2MB)</label>
                        <input type="file" name="foto_bukti" id="inputFoto" accept="image/jpeg,image/png" class="form-control @error('foto_bukti') is-invalid @enderror">
                        @error('foto_bukti')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <img id="previewFoto" class="img-fluid rounded mt-2 d-none" style="max-height: 160px;" alt="Preview Bukti">
                    </div>

                    <button type="submit" class="btn btn-danger w-100 fw-semibold">Kirim Laporan Darurat</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">Tentukan Titik Lokasi Kejadian</h6>
                    <button type="button" id="btnGps" class="btn btn-outline-primary btn-sm">Gunakan Lokasi GPS Saya</button>
                </div>
                <p class="text-muted small mb-2">Klik di peta atau geser pin biru untuk menyesuaikan titik koordinat secara akurat.</p>
                <div id="pickerMap"></div>
                <div id="gpsStatus" class="small text-muted mt-2"></div>
            </div>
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

    const pickerMap = L.map('pickerMap').setView([initLat, initLng], 13);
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
        if (zoom) {
            pickerMap.setView([fixedLat, fixedLng], zoom);
        }
    }

    // Geser marker manual
    marker.on('dragend', function () {
        const pos = marker.getLatLng();
        setKoordinat(pos.lat, pos.lng);
    });

    // Klik langsung pada peta
    pickerMap.on('click', function (e) {
        setKoordinat(e.latlng.lat, e.latlng.lng);
    });

    // Pindah otomatis saat memilih dropdown wilayah
    selectWilayah.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const lat = opt.getAttribute('data-lat');
        const lng = opt.getAttribute('data-lng');
        if (lat && lng) {
            setKoordinat(lat, lng, 14);
        }
    });

    // Deteksi GPS Browser
    document.getElementById('btnGps').addEventListener('click', function () {
        if (!navigator.geolocation) {
            gpsStatus.textContent = 'Browser Anda tidak mendukung fitur GPS.';
            return;
        }
        gpsStatus.textContent = 'Mengambil titik lokasi perangkat...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                setKoordinat(pos.coords.latitude, pos.coords.longitude, 16);
                gpsStatus.textContent = 'Titik koordinat berhasil dikunci dari GPS perangkat.';
            },
            () => {
                gpsStatus.textContent = 'Gagal mengakses GPS. Silakan klik titik lokasi secara manual pada peta.';
            },
            { enableHighAccuracy: true }
        );
    });

    // Preview foto sebelum diunggah
    document.getElementById('inputFoto').addEventListener('change', function (e) {
        const preview = document.getElementById('previewFoto');
        const file = e.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        } else {
            preview.classList.add('d-none');
        }
    });
</script>
@endpush