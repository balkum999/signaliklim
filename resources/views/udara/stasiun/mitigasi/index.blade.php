@extends('layouts.app')
@section('title', 'Panduan Mitigasi Udara - SiagaIklim')

@section('content')
<div class="mb-3">
    <h4 class="fw-bold mb-0">Master Rekomendasi Mitigasi Kualitas Udara</h4>
    <small class="text-muted">Teks panduan ini otomatis muncul di popup peta sesuai kategori ISPU stasiun.</small>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th width="140">Kategori</th>
                    <th>Saran Kesehatan</th>
                    <th>Tindakan Pencegahan</th>
                    <th width="90">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mitigasi as $m)
                <tr>
                    <td class="fw-bold">{{ $m->kategori_udara }}</td>
                    <td>{{ $m->saran_kesehatan }}</td>
                    <td>{{ $m->tindakan_pencegahan }}</td>
                    <td>
                        <a href="{{ route('udara.mitigasi.edit', $m->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection