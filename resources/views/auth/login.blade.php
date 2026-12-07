@extends('layouts.app')
@section('title', 'Masuk — SiagaIklim')

@section('content')
<div class="row justify-content-center align-items-center py-3">
    <div class="col-md-5 col-lg-4">
        <div class="card-modern p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="brand-icon mx-auto mb-2" style="width:48px;height:48px;font-size:1.4rem;">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <h4 class="fw-bold mb-1">Selamat Datang Kembali</h4>
                <p class="text-muted small mb-0">Masuk untuk melaporkan bencana atau mengelola data pantau.</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" name="email" id="loginEmail" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-key text-muted"></i></span>
                        <input type="password" name="password" id="loginPassword" class="form-control" placeholder="••••••••" required>
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePass('loginPassword', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label small" for="remember">Ingat sesi saya</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-teal w-100 py-2 rounded-3 shadow-sm">
                    Masuk ke Sistem <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>

            <!-- Helper Isi Cepat Akun Seeder (Memudahkan Testing) -->
            <div class="mt-4 pt-3 border-top">
                <div class="text-muted text-center mb-2" style="font-size: 0.75rem;">Isi cepat akun uji coba (Seeder):</div>
                <div class="d-flex justify-content-center gap-1 flex-wrap">
                    <button type="button" class="btn btn-light btn-sm border" style="font-size:0.72rem;" onclick="isiAkun('admin@siagaiklim.id')">Admin</button>
                    <button type="button" class="btn btn-light btn-sm border" style="font-size:0.72rem;" onclick="isiAkun('petugas@siagaiklim.id')">Petugas</button>
                    <button type="button" class="btn btn-light btn-sm border" style="font-size:0.72rem;" onclick="isiAkun('warga@siagaiklim.id')">Warga</button>
                </div>
            </div>

            <p class="mt-4 mb-0 text-center small text-muted">
                Belum punya akun warga? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePass(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    function isiAkun(email) {
        document.getElementById('loginEmail').value = email;
        document.getElementById('loginPassword').value = 'password123';
    }
</script>
@endpush