@extends('layouts.app')
@section('title', 'Master Wilayah — SiagaIklim')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0">Data Master Wilayah</h4>
        <p class="text-muted small mb-0">Kelola daftar kecamatan/kota dan titik pusat koordinat untuk pemantauan.</p>
    </div>
    <a href="{{ route('wilayah.create') }}" class="btn btn-teal px-3 py-2 rounded-3">
        <i class="bi bi-plus-lg me-1"></i> Tambah Wilayah
    </a>
</div>

<div class="card-modern overflow-hidden">
    <div class="p-3 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="small text-muted">Total terdaftar: <strong>{{ $wilayah->count() }} wilayah</strong></span>
        <div class="input-group input-group-sm" style="max-width: 280px;">
            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
            <input type="text" id="searchWilayah" class="form-control" placeholder="Cari kecamatan atau kota...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelWilayah">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" width="60">No</th>
                    <th>Kecamatan</th>
                    <th>Kota / Kabupaten</th>
                    <th>Titik Koordinat</th>
                    <th>Populasi Terdampak</th>
                    <th class="text-end pe-3" width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wilayah as $item)
                <tr>
                    <td class="ps-3 text-muted">{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $item->nama_kecamatan }}</td>
                    <td>{{ $item->nama_kota }}</td>
                    <td>
                        <span class="badge bg-light text-dark border font-monospace">
                            <i class="bi bi-geo-alt text-danger me-1"></i>{{ $item->latitude }}, {{ $item->longitude }}
                        </span>
                    </td>
                    <td>{{ number_format($item->populasi_terdampak, 0, ',', '.') }} jiwa</td>
                    <td class="text-end pe-3">
                        <a href="{{ route('wilayah.edit', $item->id) }}" class="btn btn-outline-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('wilayah.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data wilayah {{ $item->nama_kecamatan }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-geo fs-2 d-block mb-2"></i>
                        Belum ada data wilayah terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('searchWilayah').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('#tabelWilayah tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
</script>
@endpush