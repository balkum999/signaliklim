@extends('layouts.app')
@section('title', 'Stasiun Pantau Udara - SiagaIklim')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Stasiun Pemantau Kualitas Udara</h4>
    <a href="{{ route('udara.stasiun.create') }}" class="btn btn-primary btn-sm">+ Tambah Stasiun</a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Stasiun</th>
                    <th>Wilayah</th>
                    <th>Koordinat</th>
                    <th>ISPU Terakhir</th>
                    <th>Status</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stasiun as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $item->nama_stasiun }}</td>
                    <td>{{ $item->wilayah->nama_kecamatan }}, {{ $item->wilayah->nama_kota }}</td>
                    <td><code>{{ $item->latitude }}, {{ $item->longitude }}</code></td>
                    <td>
                        @if($item->logTerbaru)
                            <span class="badge bg-info text-dark">ISPU {{ $item->logTerbaru->nilai_ispu }} ({{ $item->logTerbaru->kategori }})</span>
                        @else
                            <span class="text-muted small">Belum ada log</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $item->status_aktif ? 'bg-success' : 'bg-secondary' }}">
                            {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('udara.stasiun.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('udara.stasiun.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus stasiun ini beserta seluruh riwayat lognya?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-3 text-muted">Belum ada stasiun pantau terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection