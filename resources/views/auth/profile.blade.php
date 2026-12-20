@extends('layouts.app')
@section('title', 'Profil Saya — SiagaIklim')

@section('content')
<div class="card-modern p-4 mb-4">
    <div class="d-flex flex-wrap align-items-center gap-3">
        <div class="brand-icon" style="width: 56px; height: 56px; font-size: 1.8rem;">
            <i class="bi bi-person-fill"></i>
        </div>
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h4 class="fw-bold mb-0">{{ $user->name }}</h4>
                <span class="badge bg-info text-dark text-uppercase">{{ $user->role }}</span>
            </div>
            <div class="text-muted small">
                {{ $user->email }} • Bergabung sejak {{ $user->created_at?->format('d M Y') ?? '-' }}
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Form Informasi Akun -->
    <div class="col-lg-6">
        <div class="card-modern p-4 h-100">
            <h5 class="fw-bold mb-1"><i class="bi bi-person-lines-fill text-teal me-2"></i>Informasi Akun</h5>
            <p class="text-muted small mb-4">Perbarui nama lengkap, email aktif, dan nomor kontak Anda.</p>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor WhatsApp / HP <span class="text-muted fw-normal">(Opsional)</span></label>
                    <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" placeholder="0812xxxxxxxx" value="{{ old('no_hp', $user->no_hp) }}">
                    @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Role Akun</label>
                    <input type="text" class="form-control bg-light text-uppercase" value="{{ $user->role }}" readonly>
                    <div class="form-text">Perubahan hak akses hanya dapat dilakukan oleh Admin.</div>
                </div>

                <button type="submit" class="btn btn-teal px-4 rounded-3">
                    <i class="bi bi-save me-1"></i> Simpan Profil
                </button>
            </form>
        </div>
    </div>

    <!-- Form Ubah Kata Sandi -->
    <div class="col-lg-6">
        <div class="card-modern p-4 h-100">
            <h5 class="fw-bold mb-1"><i class="bi bi-shield-lock-fill text-warning me-2"></i>Ubah Kata Sandi</h5>
            <p class="text-muted small mb-4">Gunakan minimal 6 karakter dan pastikan berbeda dari kata sandi sebelumnya.</p>

            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kata Sandi Lama</label>
                    <div class="input-group">
                        <input type="password" name="current_password" id="oldPass" class="form-control @error('current_password') is-invalid @enderror" required>
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePass('oldPass', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                    <div class="input-group">
                        <input type="password" name="password" id="newPass" class="form-control @error('password') is-invalid @enderror" required>
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePass('newPass', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                    <div class="input-group">
                        <input type="password" name="password_confirmation" id="confirmPass" class="form-control" required>
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePass('confirmPass', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-warning fw-semibold px-4 rounded-3">
                    <i class="bi bi-key-fill me-1"></i> Perbarui Kata Sandi
                </button>
            </form>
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
</script>
@endpush