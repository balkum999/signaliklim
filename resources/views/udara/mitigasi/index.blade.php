@extends('layouts.app')
@section('title', 'Panduan Mitigasi Udara — SiagaIklim')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Panduan Rekomendasi Mitigasi Udara</h4>
    <p class="text-muted small mb-0">Saran kesehatan dan tindakan pencegahan ini tampil otomatis pada pop-up stasiun di peta utama.</p>
</div>

<div class="row g-4">
    @foreach($mitigasi as $m)
    @php
        $headerStyle = match($m->kategori_udara) {
            'Baik' => 'bg-success text-white',
            'Sedang' => 'bg-primary text-white',
            'Tidak Sehat' => 'bg-warning text-dark',
            'Berbahaya' => 'bg-danger text-white',
            default => 'bg-secondary text-white',
        };
    @endphp
    <div class="col-md-6">
        <div class="card-modern overflow-hidden h-100 d-flex flex-column">
            <div class="px-4 py-3 {{ $headerStyle }} d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-shield-heart me-2"></i>Kategori: {{ $m->kategori_udara }}</h6>
                <a href="{{ route('udara.mitigasi.edit', $m->id) }}" class="btn btn-light btn-sm fw-semibold">
                    <i class="bi bi-pencil-square me-1"></i> Edit Panduan
                </a>
            </div>
            <div class="p-4 flex-grow-1">
                <div class="mb-3">
                    <div class="small fw-bold text-uppercase text-muted mb-1">Saran Kesehatan Masyarakat</div>
                    <p class="mb-0 small">{{ $m->saran_kesehatan }}</p>
                </div>
                <div>
                    <div class="small fw-bold text-uppercase text-muted mb-1">Tindakan Pencegahan Lingkungan</div>
                    <p class="mb-0 small">{{ $m->tindakan_pencegahan }}</p>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection