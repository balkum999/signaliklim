@extends('layouts.app')
@section('title', 'Tambah Stasiun Pantau — SiagaIklim')

@push('styles')
<style>
    #stasiunMap { height: 340px; width: 100%; border-radius: 12px; border: 1px solid #cbd5e1; }
</style>
@endpush

@section('content')
<div class="mb-3">
    <a href="{{ route('udara.stasiun.index') }}" class="text-decoration-none small fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Stasiun
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-1">Tambah Stasiun Pemantau Udara</h5>
            <p class="text-muted small mb-4">Pilih wilayah administratif dan tentukan titik koordinat pemasangan sensor.</p>

            <form action="{{ route('udara.stasiun.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Wilayah Administratif</label>
                    <select name="wilayah_id" id="selectWilayah" class="form-select @error('wilayah_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kecamatan / Kota --</option>
                        @foreach($wilayah as $w)
                            <option value="{{ $w->id }}"
                                    data-lat="{{ $w->latitude }}"
                                    data-lng="{{ $w->longitude }}"
                                    {{ old('wilayah_id') == $w->id ? 'selected' : '' }}>
                                {{ $w->nama_kecamatan }} — {{ $w->nama_kota }}
                            </option>
                        @endforeach
                    </select>
                    @error('wilayah_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Stasiun Pantau</label>
                    <input type="text" name="nama_stasiun" class="form-control @error('nama_stasiun') is-invalid @enderror" placeholder="Contoh: Stasiun AQMS Taman Kota" value="{{ old('nama_stasiun') }}" required>
                    @error('nama_stasiun')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                    <label class="form-label small fw-semibold">Status Operasional</label>
                    <select name="status_aktif" class="form-select">
                        <option value="1" selected>Aktif (Tampil di Peta Utama)</option>
                        <option value="0">Nonaktif (Sedang Pemeliharaan)</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('udara.stasiun.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-teal px-4">Simpan Stasiun</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-modern p-4 h-100">
            <h6 class="fw-bold mb-1"><i class="bi bi-pin-map-fill text-primary me-1"></i> Pilih Titik Koordinat Stasiun</h6>
            <p class="text-muted small mb-3">Pilih wilayah di samping atau klik langsung di peta untuk menyesuaikan posisi sensor.</p>
            <div id="stasiunMap"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const latInput = document.getElementById('latInput');
    const lngInput = document.getElementById('lngInput');
    const selectWilayah = document.getElementById('selectWilayah');

    const initLat = parseFloat(latInput.value) || -7.8228;
    const initLng = parseFloat(lngInput.value) || 112.0119;

    const sMap = L.map('stasiunMap').setView([initLat, initLng], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(sMap);

    const pin = L.marker([initLat, initLng], { draggable: true }).addTo(sMap);

    function setCoords(lat, lng, zoom = null) {
        latInput.value = Number(lat).toFixed(6);
        lngInput.value = Number(lng).toFixed(6);
        pin.setLatLng([lat, lng]);
        if (zoom) sMap.flyTo([lat, lng], zoom);
    }

    pin.on('dragend', () => {
        const pos = pin.getLatLng();
        setCoords(pos.lat, pos.lng);
    });

    sMap.on('click', (e) => setCoords(e.latlng.lat, e.latlng.lng));

    selectWilayah.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const lat = opt.getAttribute('data-lat');
        const lng = opt.getAttribute('data-lng');
        if (lat && lng) setCoords(lat, lng, 14);
    });
</script>
@endpush