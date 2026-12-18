@extends('layouts.app')
@section('title', 'Edit Panduan Mitigasi — SiagaIklim')

@section('content')
<div class="mb-3">
    <a href="{{ route('udara.mitigasi.index') }}" class="text-decoration-none small fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Panduan
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card-modern p-4 p-md-5">
            <span class="badge bg-dark mb-2">Kategori ISPU: {{ $mitigasi->kategori_udara }}</span>
            <h5 class="fw-bold mb-1">Perbarui Instruksi Mitigasi</h5>
            <p class="text-muted small mb-4">Perubahan akan langsung diterapkan pada seluruh stasiun dengan kategori {{ $mitigasi->kategori_udara }}.</p>

            <form action="{{ route('udara.mitigasi.update', $mitigasi->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Saran Kesehatan</label>
                    <textarea name="saran_kesehatan" rows="4" class="form-control @error('saran_kesehatan') is-invalid @enderror" required>{{ old('saran_kesehatan', $mitigasi->saran_kesehatan) }}</textarea>
                    @error('saran_kesehatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Tindakan Pencegahan</label>
                    <textarea name="tindakan_pencegahan" rows="4" class="form-control @error('tindakan_pencegahan') is-invalid @enderror" required>{{ old('tindakan_pencegahan', $mitigasi->tindakan_pencegahan) }}</textarea>
                    @error('tindakan_pencegahan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('udara.mitigasi.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-warning fw-semibold px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection