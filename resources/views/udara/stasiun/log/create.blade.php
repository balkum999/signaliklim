@extends('layouts.app')
@section('title', 'Input Log Kualitas Udara - SiagaIklim')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Input Pencatatan Kualitas Udara</h5>
                <form action="{{ route('udara.log.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Stasiun Pantau</label>
                        <select name="stasiun_id" class="form-select @error('stasiun_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Stasiun Aktif --</option>
                            @foreach($stasiun as $s)
                                <option value="{{ $s->id }}" {{ old('stasiun_id') == $s->id ? 'selected' : '' }}>
                                    {{ $s->nama_stasiun }} ({{ $s->wilayah->nama_kecamatan }})
                                </option>
                            @endforeach
                        </select>
                        @error('stasiun_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nilai ISPU</label>
                            <input type="number" name="nilai_ispu" id="inputIspu" class="form-control @error('nilai_ispu') is-invalid @enderror" min="0" max="1000" value="{{ old('nilai_ispu') }}" required>
                            @error('nilai_ispu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konsentrasi PM2.5 (µg/m³)</label>
                            <input type="number" step="0.01" name="pm25" class="form-control @error('pm25') is-invalid @enderror" min="0" value="{{ old('pm25') }}" required>
                            @error('pm25')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Waktu Pencatatan</label>
                        <input type="datetime-local" name="waktu_catat" class="form-control @error('waktu_catat') is-invalid @enderror" value="{{ old('waktu_catat', now()->format('Y-m-d\TH:i')) }}" required>
                        @error('waktu_catat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="alert alert-light border small mb-3">
                        Kategori Otomatis: <span id="previewKategori" class="badge bg-secondary">Masukkan nilai ISPU</span>
                        <div class="text-muted mt-1">0–50: Baik | 51–100: Sedang | 101–200: Tidak Sehat | Di atas 200: Berbahaya</div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('udara.log.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-success">Simpan Log Udara</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const inputIspu = document.getElementById('inputIspu');
    const preview = document.getElementById('previewKategori');

    inputIspu.addEventListener('input', function () {
        const val = parseInt(this.value, 10);
        if (isNaN(val)) {
            preview.className = 'badge bg-secondary';
            preview.textContent = 'Masukkan nilai ISPU';
        } else if (val <= 50) {
            preview.className = 'badge bg-success';
            preview.textContent = 'Baik';
        } else if (val <= 100) {
            preview.className = 'badge bg-primary';
            preview.textContent = 'Sedang';
        } else if (val <= 200) {
            preview.className = 'badge bg-warning text-dark';
            preview.textContent = 'Tidak Sehat';
        } else {
            preview.className = 'badge bg-danger';
            preview.textContent = 'Berbahaya';
        }
    });
</script>
@endpush