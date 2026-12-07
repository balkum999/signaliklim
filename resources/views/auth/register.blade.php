@extends('layouts.app')
@section('title', 'Daftar Akun Warga — SiagaIklim')

@section('content')
<div class="row justify-content-center align-items-center py-2">
    <div class="col-md-6 col-lg-5">
        <div class="card-modern p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="brand-icon mx-auto mb-2" style="width:48px;height:48px;font-size:1.4rem;">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h4 class="fw-bold mb-1">Buat Akun Warga</h4>
                <p class="text-muted small mb-0">Ikut berkontribusi memantau kualitas udara dan kejadian bencana sekitar.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor WhatsApp / HP <span class="text-muted fw-normal">(Opsional)</span></label>
                    <input type="text" name="no_hp" class="form-control" placeholder="0812xxxxxxxx" value="{{ old('no_hp') }}">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 6 karakter" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-semibold">Ulangi Sandi</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang sandi" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-teal w-100 py-2 rounded-3 shadow-sm">
                    Daftar & Masuk <i class="bi bi-check2-circle ms-1"></i>
                </button>
            </form>

            <p class="mt-4 mb-0 text-center small text-muted">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection