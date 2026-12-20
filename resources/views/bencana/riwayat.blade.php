@extends('layouts.app')
@section('title', 'Riwayat Laporan Saya - SiagaIklim')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Riwayat Laporan Bencana Saya</h4>
    <a href="{{ route('bencana.lapor') }}" class="btn btn-danger btn-sm">+ Buat Laporan Baru</a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Waktu Lapor</th>
                    <th>Jenis & Wilayah</th>
                    <th>Deskripsi & Bukti</th>
                    <th>Status Validasi</th>
                    <th>Respon / Alert Resmi</th>
                    <td class="text-end pe-3">
                        @if($item->status_validasi === 'Menunggu')
                            <a href="{{ route('bencana.edit', $item->id) }}" class="btn btn-outline-warning btn-sm" title="Edit Laporan">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('bencana.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan laporan bencana ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Batalkan</button>
                            </form>
                        @else
                            <span class="badge bg-light text-muted border"><i class="bi bi-lock-fill me-1"></i>Terkunci</span>
                        @endif
                    </td>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $item)
                @php
                    $badgeStatus = match($item->status_validasi) {
                        'Terverifikasi' => 'bg-success',
                        'Ditolak' => 'bg-danger',
                        default => 'bg-warning text-dark',
                    };
                @endphp
                <tr>
                    <td class="small">{{ $item->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        <strong>{{ $item->jenis_bencana }}</strong><br>
                        <small class="text-muted">{{ $item->wilayah->nama_kecamatan }}, {{ $item->wilayah->nama_kota }}</small>
                    </td>
                    <td class="small">
                        {{ Str::limit($item->deskripsi, 80) }}
                        @if($item->foto_bukti)
                            <div class="mt-1">
                                <a href="{{ asset('storage/' . $item->foto_bukti) }}" target="_blank" class="badge bg-secondary text-decoration-none">Lihat Foto Bukti</a>
                            </div>
                        @endif
                    </td>
                    <td><span class="badge {{ $badgeStatus }}">{{ $item->status_validasi }}</span></td>
                    <td class="small">
                        @if($item->verifikasiAlert)
                            <span class="badge bg-danger">Level {{ $item->verifikasiAlert->level_siaga }}</span>
                            <div class="mt-1">{{ $item->verifikasiAlert->pesan_peringatan }}</div>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($item->status_validasi === 'Menunggu')
                            <form action="{{ route('bencana.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Batalkan laporan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Batalkan</button>
                            </form>
                        @else
                            <span class="text-muted small">Terkunci</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Anda belum pernah mengirimkan laporan bencana.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection