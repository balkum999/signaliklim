@extends('layouts.app')
@section('title', 'Tambah Wilayah — SiagaIklim')

@push('styles')
<style>
    #wilayahMap { height: 330px; width: 100%; border-radius: 12px; border: 1px solid #cbd5e1; }
</style>
@endpush

@section('content')
<div class="mb-3">
    <a href="{{ route('wilayah.index') }}" class="text-decoration-none small fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Wilayah
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-1">Tambah Data Master Wilayah</h5>
            <p class="text-muted small mb-4">Lengkapi informasi administratif dan klik peta di samping untuk menentukan koordinat.</p>

            <form action="{{ route('wilayah.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kecamatan</label>
                    <input type="text" name="nama_kecamatan" class="form-control @error('nama_kecamatan') is-invalid @enderror" placeholder="Contoh: Mojoroto" value="{{ old('nama_kecamatan') }}" required>
                    @error('nama_kecamatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kota / Kabupaten</label>
                    <input type="text" name="nama_kota" class="form-control @error('nama_kota') is-invalid @enderror" placeholder="Contoh: Kota Kediri" value="{{ old('nama_kota') }}" required>
                    @error('nama_kota')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Latitude</label>
                        <input type="text" name="latitude" id="latInput" class="form-control bg-light @error('latitude') is-invalid @enderror" value="{{ old('latitude', '-7.822800') }}" required>
                        @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Longitude</label>
                        <input type="text" name="longitude" id="lngInput" class="form-control bg-light @error('longitude') is-invalid @enderror" value="{{ old('longitude', '112.011900') }}" required>
                        @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Estimasi Populasi Terdampak (Jiwa)</label>
                    <input type="number" name="populasi_terdampak" class="form-control @error('populasi_terdampak') is-invalid @enderror" value="{{ old('populasi_terdampak', 0) }}" min="0" required>
                    @error('populasi_terdampak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('wilayah.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-teal px-4">Simpan Wilayah</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-modern p-4 h-100">
            <h6 class="fw-bold mb-1"><i class="bi bi-pin-map-fill text-danger me-1"></i> Pilih Titik Pusat Wilayah</h6>
            <p class="text-muted small mb-3">Klik area pada peta atau geser pin untuk mengisi Latitude & Longitude otomatis.</p>
            <div id="wilayahMap"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const latInput = document.getElementById('latInput');
    const lngInput = document.getElementById('lngInput');
    const startLat = parseFloat(latInput.value) || -7.8228;
    const startLng = parseFloat(lngInput.value) || 112.0119;

    const wMap = L.map('wilayahMap').setView([startLat, startLng], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(wMap);

    const pin = L.marker([startLat, startLng], { draggable: true }).addTo(wMap);

    function updateCoords(lat, lng) {
        latInput.value = Number(lat).toFixed(6);
        lngInput.value = Number(lng).toFixed(6);
        pin.setLatLng([lat, lng]);
    }

    pin.on('dragend', () => {
        const pos = pin.getLatLng();
        updateCoords(pos.lat, pos.lng);
    });

    wMap.on('click', (e) => {
        updateCoords(e.latlng.lat, e.latlng.lng);
    });
</script>
@endpush