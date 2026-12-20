@extends('layouts.app')
@section('title', 'Input Log Kualitas Udara — SiagaIklim')

@section('content')
<div class="mb-3">
    <a href="{{ route('udara.log.index') }}" class="text-decoration-none small fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Log
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-modern p-4 p-md-5">
            <h5 class="fw-bold mb-1">Input Pencatatan Kualitas Udara</h5>
            <p class="text-muted small mb-4">Kategori udara dan saran mitigasi di peta akan ditentukan otomatis berdasarkan nilai ISPU.</p>

            <form action="{{ route('udara.log.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Pilih Stasiun Pantau Aktif</label>
                    <select name="stasiun_id" class="form-select @error('stasiun_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Stasiun Pemantau --</option>
                        @foreach($stasiun as $s)
                            <option value="{{ $s->id }}" {{ old('stasiun_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->nama_stasiun }} ({{ $s->wilayah->nama_kecamatan }}, {{ $s->wilayah->nama_kota }})
                            </option>
                        @endforeach
                    </select>
                    @error('stasiun_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Nilai Indeks ISPU</label>
                        <input type="number" name="nilai_ispu" id="inputIspu" class="form-control form-control-lg fw-bold @error('nilai_ispu') is-invalid @enderror" min="0" max="1000" placeholder="Contoh: 75" value="{{ old('nilai_ispu') }}" required>
                        @error('nilai_ispu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Konsentrasi PM2.5 (µg/m³)</label>
                        <input type="number" step="0.01" name="pm25" class="form-control form-control-lg @error('pm25') is-invalid @enderror" min="0" placeholder="Contoh: 28.50" value="{{ old('pm25') }}" required>
                        @error('pm25')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <!-- Kartu Pratinjau Kategori Otomatis -->
                <div id="previewBox" class="p-3 rounded-3 border bg-light mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-semibold text-muted">Status Kategori Otomatis:</span>
                        <span id="previewBadge" class="badge bg-secondary px-3 py-1">Menunggu Input ISPU</span>
                    </div>
                    <div id="previewDesc" class="small text-muted">
                        Rentang standar ISPU: <strong>0–50</strong> Baik • <strong>51–100</strong> Sedang • <strong>101–200</strong> Tidak Sehat • <strong>Di atas 200</strong> Berbahaya
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Waktu Pencatatan Sensor</label>
                    <input type="datetime-local" name="waktu_catat" class="form-control @error('waktu_catat') is-invalid @enderror" value="{{ old('waktu_catat', now()->format('Y-m-d\TH:i')) }}" required>
                    @error('waktu_catat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('udara.log.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-teal px-4">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Data Sensor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const inputIspu = document.getElementById('inputIspu');
    const previewBadge = document.getElementById('previewBadge');
    const previewDesc = document.getElementById('previewDesc');

    inputIspu.addEventListener('input', function () {
        const val = parseInt(this.value, 10);
        if (isNaN(val)) {
            previewBadge.className = 'badge bg-secondary px-3 py-1';
            previewBadge.textContent = 'Menunggu Input ISPU';
            previewDesc.textContent = 'Masukkan angka ISPU untuk melihat kategori kualitas udara secara otomatis.';
        } else if (val <= 50) {
            previewBadge.className = 'badge bg-success px-3 py-1';
            previewBadge.textContent = 'BAIK (0–50)';
            previewDesc.textContent = 'Udara bersih. Marker peta akan berwarna hijau.';
        } else if (val <= 100) {
            previewBadge.className = 'badge bg-primary px-3 py-1';
            previewBadge.textContent = 'SEDANG (51–100)';
            previewDesc.textContent = 'Masih dapat diterima. Marker peta akan berwarna biru.';
        } else if (val <= 200) {
            previewBadge.className = 'badge bg-warning text-dark px-3 py-1';
            previewBadge.textContent = 'TIDAK SEHAT (101–200)';
            previewDesc.textContent = 'Kelompok sensitif wajib memakai masker. Marker peta berwarna oranye.';
        } else {
            previewBadge.className = 'badge bg-danger px-3 py-1';
            previewBadge.textContent = 'BERBAHAYA (Di atas 200)';
            previewDesc.textContent = 'Peringatan kesehatan darurat! Marker peta berwarna merah gelap.';
        }
    });
</script>
@endpush