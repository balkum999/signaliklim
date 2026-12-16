@extends('layouts.app')
@section('title', 'Edit Panduan Mitigasi - SiagaIklim')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Edit Mitigasi Kategori: {{ $mitigasi->kategori_udara }}</h5>
                <form action="{{ route('udara.mitigasi.update', $mitigasi->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Saran Kesehatan</label>
                        <textarea name="saran_kesehatan" rows="3" class="form-control" required>{{ old('saran_kesehatan', $mitigasi->saran_kesehatan) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tindakan Pencegahan</label>
                        <textarea name="tindakan_pencegahan" rows="3" class="form-control" required>{{ old('tindakan_pencegahan', $mitigasi->tindakan_pencegahan) }}</textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('udara.mitigasi.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection