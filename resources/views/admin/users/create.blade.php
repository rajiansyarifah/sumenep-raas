@extends('admin.layouts.app')

@section('title', 'Tambah Pengguna Admin')

@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 style="font-size: 20px; font-weight: 800; color: var(--tblr-navy); margin-bottom: 4px;">
            Tambah Administrator Baru
        </h1>
        <p style="font-size: 13px; color: var(--tblr-text-muted); margin: 0;">
            Buat akun baru untuk staf pengelola transportasi laut Kabupaten Sumenep
        </p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        ← Kembali
    </a>
</div>

<div class="card" style="max-width: 650px;">
    <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 18px;">
                <label for="name" class="form-label">Nama Lengkap *</label>
                <input type="text" name="name" id="name" class="form-control"
                       placeholder="Contoh: Petugas Disperkimhub"
                       value="{{ old('name') }}" required>
            </div>

            <div style="margin-bottom: 18px;">
                <label for="username" class="form-label">Username Login *</label>
                <input type="text" name="username" id="username" class="form-control"
                       placeholder="Contoh: admin_kangean, disperkimhub2"
                       value="{{ old('username') }}" required>
            </div>

            <div style="margin-bottom: 18px;">
                <label for="email" class="form-label">Email Verifikasi (untuk lupa sandi)</label>
                <input type="email" name="email" id="email" class="form-control"
                       placeholder="Contoh: admin@disperkimhub.sumenep.go.id"
                       value="{{ old('email') }}">
                <small class="text-slate-500 text-xs">Opsional. Digunakan untuk menerima kode verifikasi saat lupa sandi.</small>
            </div>

            <div style="margin-bottom: 18px;">
                <label for="password" class="form-label">Kata Sandi (Password) *</label>
                <input type="password" name="password" id="password" class="form-control"
                       placeholder="Minimal 6 karakter" required>
            </div>

            <div style="margin-bottom: 22px;">
                <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi *</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                       placeholder="Ulangi kata sandi" required>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">
                    💾 Simpan Pengguna
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
