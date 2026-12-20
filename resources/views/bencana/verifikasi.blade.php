@extends('layouts.app')
@section('title', 'Panel Verifikasi Bencana — SiagaIklim')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-shield-check text-teal me-2"></i>Panel Moderasi Laporan Bencana</h4>
        <p class="text-muted small mb-0">Validasi kebenaran laporan warga untuk menerbitkan peringatan dini ke peta publik.</p>
    </div>
    <div class="btn-group btn-group-sm shadow-sm">
        <a href="{{ route('bencana.verifikasi.index') }}" class="btn {{ !$statusFilter ? 'btn-dark' : 'btn-white bg-white border' }}">Semua</a>
        <a href="{{ route('bencana.verifikasi.index', ['status' => 'Menunggu']) }}" class="btn {{ $statusFilter === 'Menunggu' ? 'btn-warning' : 'btn-white bg-white border' }}">Menunggu</a>
        <a href="{{ route('bencana.verifikasi.index', ['status' => 'Terverifikasi']) }}" class="btn {{ $statusFilter === 'Terverifikasi' ? 'btn-success' : 'btn-white bg-white border' }}">Terverifikasi</a>
        <a href="{{ route('bencana.verifikasi.index', ['status' => 'Ditolak']) }}" class="btn {{ $statusFilter === 'Ditolak' ? 'btn-danger' : 'btn-white bg-white border' }}">Ditolak</a>
    </div>
</div>

<div class="card-modern overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Pelapor & Waktu</th>
                    <th>Bencana & Lokasi</th>
                    <th>Detail & Foto</th>
                    <th>Status</th>
                    <th>Info Alert Aktif</th>
                    <th class="text-end pe-3" width="160">Tindakan</th>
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
                    <td class="ps-3 small">
                        <div class="fw-bold">{{ $lap->user->name }}</div>
                        <span class="text-muted">{{ $lap->created_at->format('d/m/Y H:i') }}</span>
                    </td>
                    <td class="small">
                        <span class="fw-bold text-danger">{{ $lap->jenis_bencana }}</span>
                        <div>{{ $lap->wilayah->nama_kecamatan }}, {{ $lap->wilayah->nama_kota }}</div>
                        <span class="badge bg-light text-dark border font-monospace mt-1">{{ $lap->latitude }}, {{ $lap->longitude }}</span>
                    </td>
                    <td class="small">
                        <div>{{ $lap->deskripsi }}</div>
                        @if($lap->foto_bukti)
                            <div class="mt-1">
                                <a href="{{ asset('storage/' . $lap->foto_bukti) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $lap->foto_bukti) }}" class="rounded border shadow-sm" style="height: 56px; width: 88px; object-fit: cover;" alt="Bukti">
                                </a>
                            </div>
                        @endif
                    </td>
                    <td><span class="badge {{ $badge }} px-3 py-1 rounded-pill">{{ $lap->status_validasi }}</span></td>
                    <td class="small">
                        @if($lap->verifikasiAlert)
                            <span class="badge bg-danger mb-1">{{ $lap->verifikasiAlert->level_siaga }}</span>
                            <div>{{ $lap->verifikasiAlert->pesan_peringatan }}</div>
                            <small class="text-muted">Petugas: {{ $lap->verifikasiAlert->petugas->name }}</small>
                        @else
                            <span class="text-muted">Belum terbit</span>
                        @endif
                    </td>
                    <td class="text-end pe-3">
                        <a href="{{ route('bencana.verifikasi.edit', $lap->id) }}" class="btn btn-outline-warning btn-sm me-1" title="Edit Halaman Penuh">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <button type="button" class="btn btn-teal btn-sm px-2 rounded-3" data-bs-toggle="modal" data-bs-target="#modalVerif{{ $lap->id }}">
                            Proses
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-clipboard-check fs-2 d-block mb-2"></i>
                        Tidak ada data laporan bencana pada filter ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Proses Verifikasi -->
@foreach($daftarLaporan as $lap)
<div class="modal fade" id="modalVerif{{ $lap->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('bencana.verifikasi.proses', $lap->id) }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0 pb-0">
                    <h6 class="modal-title fw-bold">Verifikasi Laporan #{{ $lap->id }} — {{ $lap->jenis_bencana }}</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="p-3 bg-light rounded-3 small mb-3">
                        <strong>Lokasi:</strong> {{ $lap->wilayah->nama_kecamatan }}, {{ $lap->wilayah->nama_kota }}<br>
                        <strong>Keterangan Warga:</strong> {{ $lap->deskripsi }}
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Keputusan Validasi</label>
                        <select name="status_validasi" class="form-select select-keputusan" data-target="alertFields{{ $lap->id }}" required>
                            <option value="Terverifikasi" {{ $lap->status_validasi !== 'Ditolak' ? 'selected' : '' }}>Terverifikasi (Terbitkan Alert ke Peta Utama)</option>
                            <option value="Ditolak" {{ $lap->status_validasi === 'Ditolak' ? 'selected' : '' }}>Ditolak (Laporan Tidak Valid / Duplikat)</option>
                        </select>
                    </div>

                    <div id="alertFields{{ $lap->id }}" class="{{ $lap->status_validasi === 'Ditolak' ? 'd-none' : '' }}">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Level Peringatan Dini</label>
                            <select name="level_siaga" class="form-select">
                                @foreach(['Waspada', 'Siaga', 'Awas'] as $lvl)
                                    <option value="{{ $lvl }}" {{ ($lap->verifikasiAlert?->level_siaga ?? 'Waspada') === $lvl ? 'selected' : '' }}>
                                        Level {{ $lvl }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Pesan Peringatan & Instruksi Keselamatan</label>
                            <textarea name="pesan_peringatan" rows="3" class="form-control" placeholder="Contoh: Hindari jalur utama karena genangan setinggi 60 cm.">{{ $lap->verifikasiAlert?->pesan_peringatan }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-teal btn-sm px-4">Simpan Keputusan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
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