@extends('layouts.app')
@section('title', 'Log Kualitas Udara - SiagaIklim')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Riwayat Pencatatan Kualitas Udara (ISPU)</h4>
    <a href="{{ route('udara.log.create') }}" class="btn btn-success btn-sm">+ Input Data Sensor</a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Waktu Catat</th>
                    <th>Stasiun & Wilayah</th>
                    <th>Nilai ISPU</th>
                    <th>PM2.5 (µg/m³)</th>
                    <th>Kategori</th>
                    <th width="90">Aksi</th>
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
                    <td>{{ $log->waktu_catat->format('d M Y, H:i') }}</td>
                    <td>
                        <strong>{{ $log->stasiun->nama_stasiun }}</strong><br>
                        <small class="text-muted">{{ $log->stasiun->wilayah->nama_kecamatan }}</small>
                    </td>
                    <td class="fw-bold">{{ $log->nilai_ispu }}</td>
                    <td>{{ $log->pm25 }}</td>
                    <td><span class="badge {{ $badgeColor }}">{{ $log->kategori }}</span></td>
                    <td>
                        <form action="{{ route('udara.log.destroy', $log->id) }}" method="POST" onsubmit="return confirm('Hapus catatan log ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-3 text-muted">Belum ada catatan kualitas udara.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $logs->links() }}
    </div>
</div>
@endsection