@extends('layouts.app')
@section('title', 'Riwayat Laporan Saya — SiagaIklim')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0">Riwayat Laporan Bencana Saya</h4>
        <p class="text-muted small mb-0">Pantau status validasi petugas dan tindak lanjut dari laporan yang Anda kirimkan.</p>
    </div>
    <a href="{{ route('bencana.lapor') }}" class="btn btn-danger px-3 py-2 rounded-3 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Buat Laporan Baru
    </a>
</div>

<!-- Ringkasan Status Laporan -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-modern p-3">
            <div class="text-muted small">Total Dikirim</div>
            <div class="fs-4 fw-bold">{{ $laporan->count() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-modern p-3">
            <div class="text-muted small">Menunggu Validasi</div>
            <div class="fs-4 fw-bold text-warning">{{ $laporan->where('status_validasi', 'Menunggu')->count() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-modern p-3">
            <div class="text-muted small">Terverifikasi</div>
            <div class="fs-4 fw-bold text-success">{{ $laporan->where('status_validasi', 'Terverifikasi')->count() }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-modern p-3">
            <div class="text-muted small">Ditolak</div>
            <div class="fs-4 fw-bold text-danger">{{ $laporan->where('status_validasi', 'Ditolak')->count() }}</div>
        </div>
    </div>
</div>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Waktu Lapor</th>
                    <th>Jenis & Wilayah</th>
                    <th>Deskripsi & Bukti</th>
                    <th>Status Validasi</th>
                    <th>Respon / Alert Resmi</th>
                    <th class="text-end pe-3" width="160">Aksi</th>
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
                    <td class="ps-3 small text-muted">{{ $item->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        <div class="fw-bold text-danger">{{ $item->jenis_bencana }}</div>
                        <small class="text-muted">{{ $item->wilayah->nama_kecamatan }}, {{ $item->wilayah->nama_kota }}</small>
                    </td>
                    <td class="small">
                        <div>{{ Str::limit($item->deskripsi, 85) }}</div>
                        @if($item->foto_bukti)
                            <a href="{{ asset('storage/' . $item->foto_bukti) }}" target="_blank" class="badge bg-light text-dark border text-decoration-none mt-1">
                                <i class="bi bi-image me-1"></i>Lihat Foto Bukti
                            </a>
                        @endif
                    </td>
                    <td><span class="badge {{ $badgeStatus }} px-3 py-1 rounded-pill">{{ $item->status_validasi }}</span></td>
                    <td class="small">
                        @if($item->verifikasiAlert)
                            <span class="badge bg-danger mb-1">Level {{ $item->verifikasiAlert->level_siaga }}</span>
                            <div>{{ $item->verifikasiAlert->pesan_peringatan }}</div>
                        @else
                            <span class="text-muted">Belum ada instruksi</span>
                        @endif
                    </td>
                    <td class="text-end pe-3">
                        @if($item->status_validasi === 'Menunggu')
                            <a href="{{ route('bencana.edit', $item->id) }}" class="btn btn-outline-warning btn-sm me-1" title="Edit Laporan">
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
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Anda belum pernah mengirimkan laporan bencana.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection