@extends('layouts.app')
@section('title', 'Log Kualitas Udara — SiagaIklim')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0">Riwayat Pencatatan Kualitas Udara</h4>
        <p class="text-muted small mb-0">Log pembacaan indeks ISPU dan partikel PM2.5 dari seluruh stasiun aktif.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('udara.grafik') }}" class="btn btn-outline-dark px-3 py-2 rounded-3">
            <i class="bi bi-graph-up me-1"></i> Lihat Grafik
        </a>
        <a href="{{ route('udara.log.create') }}" class="btn btn-teal px-3 py-2 rounded-3 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Input Data Sensor
        </a>
    </div>
</div>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Waktu Catat</th>
                    <th>Stasiun & Wilayah</th>
                    <th>Nilai ISPU</th>
                    <th>PM2.5 (µg/m³)</th>
                    <th>Kategori Udara</th>
                    <th class="text-end pe-3" width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                @php
                    $badgeColor = match($log->kategori) {
                        'Baik' => 'bg-success',
                        'Sedang' => 'bg-primary',
                        'Tidak Sehat' => 'bg-warning text-dark',
                        'Berbahaya' => 'bg-danger',
                        default => 'bg-secondary',
                    };
                @endphp
                <tr>
                    <td class="ps-3 small text-muted">
                        <i class="bi bi-clock me-1"></i>{{ $log->waktu_catat->format('d M Y, H:i') }}
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $log->stasiun->nama_stasiun }}</div>
                        <small class="text-muted">{{ $log->stasiun->wilayah->nama_kecamatan }}, {{ $log->stasiun->wilayah->nama_kota }}</small>
                    </td>
                    <td><span class="fs-6 fw-bold">{{ $log->nilai_ispu }}</span></td>
                    <td>{{ $log->pm25 }} µg/m³</td>
                    <td><span class="badge {{ $badgeColor }} px-3 py-1 rounded-pill">{{ $log->kategori }}</span></td>
                    <td class="text-end pe-3">
                        <form action="{{ route('udara.log.destroy', $log->id) }}" method="POST" onsubmit="return confirm('Hapus catatan log kualitas udara ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" title="Hapus Log">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-clipboard-data fs-2 d-block mb-2"></i>
                        Belum ada catatan log kualitas udara.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div class="p-3 bg-white border-top">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection