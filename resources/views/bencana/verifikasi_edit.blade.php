@extends('layouts.app')
@section('title', 'Edit Verifikasi & Alert — SiagaIklim')

@section('content')
<div class="mb-3">
    <a href="{{ route('bencana.verifikasi.index') }}" class="text-decoration-none small fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Panel Verifikasi
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card-modern p-4 p-md-5">
            <span class="badge bg-danger mb-2">{{ $laporan->jenis_bencana }} • Laporan #{{ $laporan->id }}</span>
            <h5 class="fw-bold mb-1">Edit Keputusan Verifikasi & Alert</h5>
            <p class="text-muted small mb-4">Ubah status validasi, level siaga, atau pesan peringatan dini yang tampil di peta utama.</p>

            <div class="p-3 bg-light rounded-3 border small mb-4">
                <div class="row g-2">
                    <div class="col-md-6">
                        <strong>Pelapor:</strong> {{ $laporan->user->name }}<br>
                        <strong>Waktu Lapor:</strong> {{ $laporan->created_at->format('d M Y, H:i') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Wilayah:</strong> {{ $laporan->wilayah->nama_kecamatan }}, {{ $laporan->wilayah->nama_kota }}<br>
                        <strong>Koordinat:</strong> <span class="font-monospace">{{ $laporan->latitude }}, {{ $laporan->longitude }}</span>
                    </div>
                    <div class="col-12 mt-2">
                        <strong>Deskripsi Warga:</strong><br>{{ $laporan->deskripsi }}
                    </div>
                    @if($laporan->foto_bukti)
                        <div class="col-12 mt-2">
                            <a href="{{ asset('storage/' . $laporan->foto_bukti) }}" target="_blank">
                                <img src="{{ asset('storage/' . $laporan->foto_bukti) }}" class="rounded-3 border" style="max-height: 160px; object-fit: cover;" alt="Foto Bukti">
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <form action="{{ route('bencana.verifikasi.update', $laporan->id) }}" method="POST">
                @csrf
                @method('PUT')

                @php
                    $statusAktif = old('status_validasi', $laporan->status_validasi === 'Ditolak' ? 'Ditolak' : 'Terverifikasi');
                @endphp

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Keputusan Validasi</label>
                    <select name="status_validasi" id="selectKeputusan" class="form-select @error('status_validasi') is-invalid @enderror" required>
                        <option value="Terverifikasi" {{ $statusAktif === 'Terverifikasi' ? 'selected' : '' }}>Terverifikasi (Terbitkan Alert ke Peta Utama)</option>
                        <option value="Ditolak" {{ $statusAktif === 'Ditolak' ? 'selected' : '' }}>Ditolak (Laporan Tidak Valid / Duplikat)</option>
                    </select>
                    @error('status_validasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div id="alertFields" class="{{ $statusAktif === 'Ditolak' ? 'd-none' : '' }}">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Level Peringatan Dini</label>
                        <select name="level_siaga" class="form-select @error('level_siaga') is-invalid @enderror">
                            @foreach(['Waspada', 'Siaga', 'Awas'] as $lvl)
                                <option value="{{ $lvl }}" {{ old('level_siaga', $laporan->verifikasiAlert?->level_siaga ?? 'Waspada') === $lvl ? 'selected' : '' }}>
                                    Level {{ $lvl }}
                                </option>
                            @endforeach
                        </select>
                        @error('level_siaga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Pesan Peringatan & Instruksi Keselamatan</label>
                        <textarea name="pesan_peringatan" rows="4" class="form-control @error('pesan_peringatan') is-invalid @enderror" placeholder="Contoh: Hindari jalur utama karena genangan setinggi 60 cm.">{{ old('pesan_peringatan', $laporan->verifikasiAlert?->pesan_peringatan) }}</textarea>
                        @error('pesan_peringatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('bencana.verifikasi.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-teal px-4">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const selectKeputusan = document.getElementById('selectKeputusan');
    const alertFields = document.getElementById('alertFields');

    selectKeputusan.addEventListener('change', function () {
        if (this.value === 'Terverifikasi') {
            alertFields.classList.remove('d-none');
        } else {
            alertFields.classList.add('d-none');
        }
    });
</script>
@endpush