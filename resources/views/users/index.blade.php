@extends('layouts.app')
@section('title', 'Manajemen Akun — SiagaIklim')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-people-fill text-teal me-2"></i>Manajemen Akun & Hak Akses</h4>
        <p class="text-muted small mb-0">Kelola akun terdaftar dan atur peran Admin, Petugas BPBD/DLH, atau Warga.</p>
    </div>
</div>

<!-- Kartu Ringkasan Akun -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-modern p-3">
            <div class="text-muted small">Total Akun</div>
            <div class="fs-4 fw-bold">{{ $totalUsers }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-modern p-3">
            <div class="text-muted small">Admin</div>
            <div class="fs-4 fw-bold text-danger">{{ $totalAdmin }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-modern p-3">
            <div class="text-muted small">Petugas</div>
            <div class="fs-4 fw-bold text-primary">{{ $totalPetugas }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-modern p-3">
            <div class="text-muted small">Warga</div>
            <div class="fs-4 fw-bold text-success">{{ $totalWarga }}</div>
        </div>
    </div>
</div>

<div class="card-modern overflow-hidden">
    <!-- Filter & Pencarian -->
    <div class="p-3 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="btn-group btn-group-sm">
            <a href="{{ route('users.index', array_filter(['q' => $q])) }}" class="btn {{ !$role ? 'btn-dark' : 'btn-outline-dark' }}">Semua</a>
            <a href="{{ route('users.index', array_filter(['role' => 'admin', 'q' => $q])) }}" class="btn {{ $role === 'admin' ? 'btn-danger' : 'btn-outline-danger' }}">Admin</a>
            <a href="{{ route('users.index', array_filter(['role' => 'petugas', 'q' => $q])) }}" class="btn {{ $role === 'petugas' ? 'btn-primary' : 'btn-outline-primary' }}">Petugas</a>
            <a href="{{ route('users.index', array_filter(['role' => 'warga', 'q' => $q])) }}" class="btn {{ $role === 'warga' ? 'btn-success' : 'btn-outline-success' }}">Warga</a>
        </div>

        <form method="GET" action="{{ route('users.index') }}" class="d-flex gap-2">
            @if($role)
                <input type="hidden" name="role" value="{{ $role }}">
            @endif
            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="q" class="form-control" placeholder="Cari nama atau email..." value="{{ $q }}">
                <button class="btn btn-dark" type="submit">Cari</button>
            </div>
            @if($q !== '')
                <a href="{{ route('users.index', array_filter(['role' => $role])) }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" width="55">No</th>
                    <th>Nama & Email</th>
                    <th>No. HP</th>
                    <th>Role Saat Ini</th>
                    <th>Terdaftar</th>
                    <th width="210">Ubah Role</th>
                    <th class="text-end pe-3" width="90">Hapus</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                @php
                    $isSelf = $u->id === Auth::id();
                    $badgeRole = match($u->role) {
                        'admin' => 'bg-danger',
                        'petugas' => 'bg-primary',
                        default => 'bg-success',
                    };
                @endphp
                <tr>
                    <td class="ps-3 text-muted">{{ $users->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="fw-semibold">
                            {{ $u->name }}
                            @if($isSelf)
                                <span class="badge bg-info text-dark ms-1" style="font-size: 0.65rem;">Anda</span>
                            @endif
                        </div>
                        <small class="text-muted">{{ $u->email }}</small>
                    </td>
                    <td class="small">{{ $u->no_hp ?: '-' }}</td>
                    <td>
                        <span class="badge {{ $badgeRole }} text-uppercase px-2 py-1" style="font-size: 0.72rem;">
                            {{ $u->role }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ $u->created_at?->format('d M Y') ?? '-' }}</td>
                    <td>
                        @if($isSelf)
                            <span class="badge bg-light text-muted border"><i class="bi bi-shield-lock me-1"></i>Akun Aktif</span>
                        @else
                            <form action="{{ route('users.role', $u->id) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="role" class="form-select form-select-sm" style="width: 110px;">
                                    @foreach(['warga', 'petugas', 'admin'] as $opsi)
                                        <option value="{{ $opsi }}" {{ $u->role === $opsi ? 'selected' : '' }}>
                                            {{ ucfirst($opsi) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-teal btn-sm">Simpan</button>
                            </form>
                        @endif
                    </td>
                    <td class="text-end pe-3">
                        @if(!$isSelf)
                            <form action="{{ route('users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $u->name }}? Semua laporan miliknya juga akan terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" title="Hapus Akun">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-person-x fs-2 d-block mb-2"></i>
                        Tidak ada akun pengguna yang cocok dengan filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="p-3 bg-white border-top">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection