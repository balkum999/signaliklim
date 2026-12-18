@extends('layouts.app')
@section('title', 'Grafik Tren Kualitas Udara — SiagaIklim')

@section('content')
<div class="card-modern p-4 mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-7">
            <h4 class="fw-bold mb-1"><i class="bi bi-graph-up-arrow text-teal me-2"></i>Grafik Tren Kualitas Udara</h4>
            <p class="text-muted small mb-0">Visualisasi riwayat 20 pencatatan terakhir nilai ISPU dan konsentrasi partikel PM2.5 per stasiun.</p>
        </div>
        <div class="col-lg-5">
            <form method="GET" action="{{ route('udara.grafik') }}">
                <label class="form-label small fw-semibold text-muted mb-1">Pilih Stasiun Pemantau:</label>
                <select name="stasiun_id" class="form-select" onchange="this.form.submit()">
                    @forelse($daftarStasiun as $s)
                        <option value="{{ $s->id }}" {{ $stasiunTerpilih?->id == $s->id ? 'selected' : '' }}>
                            {{ $s->nama_stasiun }} ({{ $s->wilayah->nama_kecamatan }}, {{ $s->wilayah->nama_kota }})
                        </option>
                    @empty
                        <option value="">Belum ada stasiun pantau</option>
                    @endforelse
                </select>
            </form>
        </div>
    </div>
</div>

@if($stasiunTerpilih && $labels->count() > 0)
    @php
        $latestIspu = $dataIspu->last();
        $latestPm25 = $dataPm25->last();
        $statusTerkini = $latestIspu <= 50 ? ['Baik', 'bg-success'] : ($latestIspu <= 100 ? ['Sedang', 'bg-primary'] : ($latestIspu <= 200 ? ['Tidak Sehat', 'bg-warning text-dark'] : ['Berbahaya', 'bg-danger']));
    @endphp

    <!-- Kartu Ringkasan Kondisi Terkini Stasiun Terpilih -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-modern p-3">
                <div class="text-muted small">Indeks ISPU Terakhir</div>
                <div class="fs-3 fw-bold">{{ $latestIspu }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-modern p-3">
                <div class="text-muted small">Konsentrasi PM2.5 Terakhir</div>
                <div class="fs-3 fw-bold">{{ $latestPm25 }} <span class="fs-6 fw-normal text-muted">µg/m³</span></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-modern p-3">
                <div class="text-muted small">Status Kualitas Udara</div>
                <div class="mt-1"><span class="badge {{ $statusTerkini[1] }} fs-6 px-3 py-2">{{ $statusTerkini[0] }}</span></div>
            </div>
        </div>
    </div>

    <div class="card-modern p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h6 class="fw-bold mb-0">{{ $stasiunTerpilih->nama_stasiun }}</h6>
                <small class="text-muted">{{ $stasiunTerpilih->wilayah->nama_kecamatan }}, {{ $stasiunTerpilih->wilayah->nama_kota }}</small>
            </div>
            <span class="badge bg-light text-dark border">Menampilkan {{ $labels->count() }} titik data</span>
        </div>
        <div style="height: 380px;">
            <canvas id="chartUdara"></canvas>
        </div>
    </div>
@else
    <div class="card-modern p-5 text-center text-muted">
        <i class="bi bi-bar-chart fs-1 d-block mb-2"></i>
        <h6 class="fw-bold text-dark">Data Grafik Belum Tersedia</h6>
        <p class="small mb-0">Belum ada pencatatan kualitas udara untuk stasiun ini.</p>
    </div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@if($stasiunTerpilih && $labels->count() > 0)
<script>
    const ctx = document.getElementById('chartUdara').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    label: 'Nilai ISPU',
                    data: @json($dataIspu),
                    borderColor: '#dc2626',
                    backgroundColor: 'rgba(220, 38, 38, 0.12)',
                    borderWidth: 2.5,
                    pointRadius: 4,
                    tension: 0.35,
                    fill: true
                },
                {
                    label: 'PM2.5 (µg/m³)',
                    data: @json($dataPm25),
                    borderColor: '#0d9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.1)',
                    borderWidth: 2.5,
                    pointRadius: 4,
                    tension: 0.35,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endif
@endpush