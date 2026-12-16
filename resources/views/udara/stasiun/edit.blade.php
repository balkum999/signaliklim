@extends('layouts.app')
@section('title', 'Edit Stasiun Pantau - SiagaIklim')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Edit Stasiun Pemantau Udara</h5>
                <form action="{{ route('udara.stasiun.update', $stasiun->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Wilayah Administratif</label>
                        <select name="wilayah_id" class="form-select" required>
                            @foreach($wilayah as $w)
                                <option value="{{ $w->id }}" {{ old('wilayah_id', $stasiun->wilayah_id) == $w->id ? 'selected' : '' }}>
                                    {{ $w->nama_kecamatan }} - {{ $w->nama_kota }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Stasiun</label>
                        <input type="text" name="nama_stasiun" class="form-control" value="{{ old('nama_stasiun', $stasiun->nama_stasiun) }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Latitude</label>
                            <input type="text" name="latitude" class="form-control" value="{{ old('latitude', $stasiun->latitude) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Longitude</label>
                            <input type="text" name="longitude" class="form-control" value="{{ old('longitude', $stasiun->longitude) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status Operasional</label>
                        <select name="status_aktif" class="form-select">
                            <option value="1" {{ $stasiun->status_aktif ? 'selected' : '' }}>Aktif (Tampil di Peta)</option>
                            <option value="0" {{ !$stasiun->status_aktif ? 'selected' : '' }}>Nonaktif (Pemeliharaan)</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('udara.stasiun.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-warning">Perbarui Stasiun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection