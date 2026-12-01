@extends('layouts.app')
@section('title', 'Tambah Wilayah - SiagaIklim')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Tambah Data Wilayah</h5>
                <form action="{{ route('wilayah.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Kecamatan</label>
                        <input type="text" name="nama_kecamatan" class="form-control @error('nama_kecamatan') is-invalid @enderror" value="{{ old('nama_kecamatan') }}" required>
                        @error('nama_kecamatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Kota / Kabupaten</label>
                        <input type="text" name="nama_kota" class="form-control @error('nama_kota') is-invalid @enderror" value="{{ old('nama_kota') }}" required>
                        @error('nama_kota')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Latitude</label>
                            <input type="text" name="latitude" class="form-control @error('latitude') is-invalid @enderror" placeholder="-7.816600" value="{{ old('latitude') }}" required>
                            @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" name="longitude" class="form-control @error('longitude') is-invalid @enderror" placeholder="111.996000" value="{{ old('longitude') }}" required>
                            @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estimasi Populasi Terdampak</label>
                        <input type="number" name="populasi_terdampak" class="form-control @error('populasi_terdampak') is-invalid @enderror" value="{{ old('populasi_terdampak', 0) }}" required>
                        @error('populasi_terdampak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('wilayah.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Wilayah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection