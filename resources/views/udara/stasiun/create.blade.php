@extends('layouts.app')
@section('title', 'Tambah Stasiun Pantau - SiagaIklim')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Tambah Stasiun Pemantau Udara</h5>
                <form action="{{ route('udara.stasiun.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Wilayah Administratif</label>
                        <select name="wilayah_id" class="form-select @error('wilayah_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kecamatan / Kota --</option>
                            @foreach($wilayah as $w)
                                <option value="{{ $w->id }}" {{ old('wilayah_id') == $w->id ? 'selected' : '' }}>
                                    {{ $w->nama_kecamatan }} - {{ $w->nama_kota }}
                                </option>
                            @endforeach
                        </select>
                        @error('wilayah_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Stasiun</label>
                        <input type="text" name="nama_stasiun" class="form-control @error('nama_stasiun') is-invalid @enderror" placeholder="Contoh: Stasiun AQMS Taman Kota" value="{{ old('nama_stasiun') }}" required>
                        @error('nama_stasiun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Latitude</label>
                            <input type="text" name="latitude" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude') }}" required>
                            @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" name="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude') }}" required>
                            @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status Operasional</label>
                        <select name="status_aktif" class="form-select">
                            <option value="1" selected>Aktif (Tampil di Peta)</option>
                            <option value="0">Nonaktif (Pemeliharaan)</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('udara.stasiun.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Stasiun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection