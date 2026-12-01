@extends('layouts.app')
@section('title', 'Master Wilayah - SiagaIklim')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Data Master Wilayah</h4>
    <a href="{{ route('wilayah.create') }}" class="btn btn-primary btn-sm">+ Tambah Wilayah</a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kecamatan</th>
                    <th>Kota / Kabupaten</th>
                    <th>Koordinat (Lat, Lng)</th>
                    <th>Populasi Terdampak</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wilayah as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_kecamatan }}</td>
                    <td>{{ $item->nama_kota }}</td>
                    <td><code>{{ $item->latitude }}, {{ $item->longitude }}</code></td>
                    <td>{{ number_format($item->populasi_terdampak, 0, ',', '.') }} jiwa</td>
                    <td>
                        <a href="{{ route('wilayah.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('wilayah.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus wilayah ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-3 text-muted">Belum ada data wilayah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection