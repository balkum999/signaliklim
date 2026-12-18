@extends('layouts.app')
@section('title', 'Stasiun Pantau Udara — SiagaIklim')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0">Stasiun Pemantau Kualitas Udara</h4>
        <p class="text-muted small mb-0">Kelola titik sensor AQMS yang terhubung ke peta pemantauan utama.</p>
    </div>
    <a href="{{ route('udara.stasiun.create') }}" class="btn btn-teal px-3 py-2 rounded-3 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Stasiun
    </a>
</div>

<div class="card-modern overflow-hidden">
    <div class="p-3 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="small text-muted">Total stasiun terdaftar: <strong>{{ $stasiun->count() }} titik</strong></span>
        <div class="input-group input-group-sm" style="max-width: 280px;">
            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
            <input type="text" id="searchStasiun" class="form-control" placeholder="Cari stasiun atau wilayah...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabelStasiun">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" width="55">No</th>
                    <th>Nama Stasiun</th>
                    <th>Wilayah</th>
                    <th>Koordinat</th>
                    <th>ISPU Terakhir</th>
                    <th>Status</th>
                    <th class="text-end pe-3" width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stasiun as $item)
                @php
                    $kat = $item->logTerbaru?->kategori;
                    $badgeIspu = match($kat) {
                        'Baik' => 'bg-success',
                        'Sedang' => 'bg-primary',
                        'Tidak Sehat' => 'bg-warning text-dark',
                        'Berbahaya' => 'bg-danger',
                        default => 'bg-secondary',
                    };
                @endphp
                <tr>
                    <td class="ps-3 text-muted">{{ $loop->iteration }}</td>
                    <td class="fw-semibold">
                        <i class="bi bi-broadcast text-primary me-1"></i> {{ $item->nama_stasiun }}
                    </td>
                    <td>{{ $item->wilayah->nama_kecamatan }}, {{ $item->wilayah->nama_kota }}</td>
                    <td>
                        <span class="badge bg-light text-dark border font-monospace">
                            <i class="bi bi-geo-alt text-danger me-1"></i>{{ $item->latitude }}, {{ $item->longitude }}
                        </span>
                    </td>
                    <td>
                        @if($item->logTerbaru)
                            <span class="badge {{ $badgeIspu }}">
                                ISPU {{ $item->logTerbaru->nilai_ispu }} ({{ $kat }})
                            </span>
                        @else
                            <span class="text-muted small">Belum ada log</span>
                        @endif
                    </td>
                    <td>
                        @if($item->status_aktif)
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2">
                                <i class="bi bi-check-circle-fill me-1"></i>Aktif
                            </span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-2">
                                <i class="bi bi-pause-circle-fill me-1"></i>Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="text-end pe-3">
                        <a href="{{ route('udara.stasiun.edit', $item->id) }}" class="btn btn-outline-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('udara.stasiun.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus stasiun {{ $item->nama_stasiun }} beserta seluruh riwayat lognya?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-broadcast-pin fs-2 d-block mb-2"></i>
                        Belum ada stasiun pantau terdaftar.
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
    document.getElementById('searchStasiun').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('#tabelStasiun tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
</script>
@endpush