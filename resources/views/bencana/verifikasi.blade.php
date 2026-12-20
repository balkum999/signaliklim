@extends('layouts.app')
@section('title', 'Panel Verifikasi Bencana - SiagaIklim')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Panel Moderasi Laporan Bencana</h4>
        <small class="text-muted">Validasi laporan warga untuk menerbitkan peringatan dini ke peta utama.</small>
    </div>
    <div class="btn-group btn-group-sm">
        <a href="{{ route('bencana.verifikasi.index') }}" class="btn {{ !$statusFilter ? 'btn-dark' : 'btn-outline-dark' }}">Semua</a>
        <a href="{{ route('bencana.verifikasi.index', ['status' => 'Menunggu']) }}" class="btn {{ $statusFilter === 'Menunggu' ? 'btn-warning' : 'btn-outline-warning text-dark' }}">Menunggu</a>
        <a href="{{ route('bencana.verifikasi.index', ['status' => 'Terverifikasi']) }}" class="btn {{ $statusFilter === 'Terverifikasi' ? 'btn-success' : 'btn-outline-success' }}">Terverifikasi</a>
        <a href="{{ route('bencana.verifikasi.index', ['status' => 'Ditolak']) }}" class="btn {{ $statusFilter === 'Ditolak' ? 'btn-danger' : 'btn-outline-danger' }}">Ditolak</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Pelapor & Waktu</th>
                    <th>Bencana & Lokasi</th>
                    <th>Detail & Foto</th>
                    <th>Status</th>
                    <th>Info Alert Aktif</th>
                    <td class="text-end pe-3">
                        <a href="{{ route('bencana.verifikasi.edit', $lap->id) }}" class="btn btn-outline-warning btn-sm" title="Edit Halaman Penuh">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <button type="button" class="btn btn-teal btn-sm px-2 rounded-3" data-bs-toggle="modal" data-bs-target="#modalVerif{{ $lap->id }}">
                            Proses
                        </button>
                    </td>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarLaporan as $lap)
                @php
                    $badge = match($lap->status_validasi) {
                        'Terverifikasi' => 'bg-success',
                        'Ditolak' => 'bg-danger',
                        default => 'bg-warning text-dark',
                    };
                @endphp
                <tr>
                    <td class="small">
                        <strong>{{ $lap->user->name }}</strong><br>
                        <span class="text-muted">{{ $lap->created_at->format('d/m/Y H:i') }}</span>
                    </td>
                    <td class="small">
                        <span class="fw-bold text-danger">{{ $lap->jenis_bencana }}</span><br>
                        {{ $lap->wilayah->nama_kecamatan }}, {{ $lap->wilayah->nama_kota }}<br>
                        <code>{{ $lap->latitude }}, {{ $lap->longitude }}</code>
                    </td>
                    <td class="small">
                        {{ $lap->deskripsi }}
                        @if($lap->foto_bukti)
                            <div class="mt-1">
                                <a href="{{ asset('storage/' . $lap->foto_bukti) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $lap->foto_bukti) }}" class="rounded border" style="height: 55px; width: 85px; object-fit: cover;" alt="Bukti">
                                </a>
                            </div>
                        @endif
                    </td>
                    <td><span class="badge {{ $badge }}">{{ $lap->status_validasi }}</span></td>
                    <td class="small">
                        @if($lap->verifikasiAlert)
                            <span class="badge bg-danger">{{ $lap->verifikasiAlert->level_siaga }}</span>
                            <div>{{ $lap->verifikasiAlert->pesan_peringatan }}</div>
                            <small class="text-muted">Oleh: {{ $lap->verifikasiAlert->petugas->name }}</small>
                        @else
                            <span class="text-muted">Belum terbit</span>
                        @endif
                    </td>
                    <td>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalVerif{{ $lap->id }}">
                            Proses
                        </button>
                    </td>
                </tr>

                <!-- Modal Proses Verifikasi -->
                <div class="modal fade" id="modalVerif{{ $lap->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('bencana.verifikasi.proses', $lap->id) }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h6 class="modal-title fw-bold">Verifikasi Laporan #{{ $lap->id }} ({{ $lap->jenis_bencana }})</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Keputusan Validasi</label>
                                        <select name="status_validasi" class="form-select select-keputusan" data-target="alertFields{{ $lap->id }}" required>
                                            <option value="Terverifikasi" {{ $lap->status_validasi !== 'Ditolak' ? 'selected' : '' }}>Terverifikasi (Terbitkan Alert ke Peta)</option>
                                            <option value="Ditolak" {{ $lap->status_validasi === 'Ditolak' ? 'selected' : '' }}>Ditolak (Laporan Tidak Valid / Hoaks)</option>
                                        </select>
                                    </div>

                                    <div id="alertFields{{ $lap->id }}" class="{{ $lap->status_validasi === 'Ditolak' ? 'd-none' : '' }}">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Level Peringatan Dini</label>
                                            <select name="level_siaga" class="form-select">
                                                @foreach(['Waspada', 'Siaga', 'Awas'] as $lvl)
                                                    <option value="{{ $lvl }}" {{ ($lap->verifikasiAlert?->level_siaga ?? 'Waspada') === $lvl ? 'selected' : '' }}>
                                                        {{ $lvl }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label fw-semibold">Pesan Peringatan & Instruksi Warga</label>
                                            <textarea name="pesan_peringatan" rows="3" class="form-control" placeholder="Contoh: Hindari jalur Jl. Sudirman karena banjir setinggi 60 cm.">{{ $lap->verifikasiAlert?->pesan_peringatan }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-success btn-sm">Simpan Keputusan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data laporan bencana.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.select-keputusan').forEach(select => {
        select.addEventListener('change', function () {
            const target = document.getElementById(this.getAttribute('data-target'));
            if (this.value === 'Terverifikasi') {
                target.classList.remove('d-none');
            } else {
                target.classList.add('d-none');
            }
        });
    });
</script>
@endpush