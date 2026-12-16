@extends('layouts.app')
@section('title', 'Grafik Tren Kualitas Udara - SiagaIklim')

@section('content')
<div class="row align-items-center mb-3">
    <div class="col-md-7">
        <h4 class="fw-bold mb-0">Grafik Tren Kualitas Udara (ISPU & PM2.5)</h4>
        <small class="text-muted">Menampilkan 20 pencatatan terakhir berdasarkan stasiun pantau wilayah.</small>
    </div>
    <div class="col-md-5 mt-2 mt-md-0">
        <form method="GET" action="{{ route('udara.grafik') }}" class="d-flex gap-2">
            <select name="stasiun_id" class="form-select" onchange="this.form.submit()">
                @forelse($daftarStasiun as $s)
                    <option value="{{ $s->id }}" {{ $stasiunTerpilih?->id == $s->id ? 'selected' : '' }}>
                        {{ $s->nama_stasiun }} ({{ $s->wilayah->nama_kecamatan }})
                    </option>
                @empty
                    <option value="">Belum ada stasiun pantau</option>
                @endforelse
            </select>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        @if($stasiunTerpilih && $labels->count() > 0)
            <h6 class="fw-bold mb-3">{{ $stasiunTerpilih->nama_stasiun }} — {{ $stasiunTerpilih->wilayah->nama_kecamatan }}, {{ $stasiunTerpilih->wilayah->nama_kota }}</h6>
            <div style="height: 380px;">
                <canvas id="chartUdara"></canvas>
            </div>
        @else
            <p class="text-center text-muted my-5">Belum ada data log kualitas udara untuk ditampilkan pada grafik.</p>
        @endif
    </div>
</div>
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
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'PM2.5 (µg/m³)',
                    data: @json($dataPm25),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endif
@endpush