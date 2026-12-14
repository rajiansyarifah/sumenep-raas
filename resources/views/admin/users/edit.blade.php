@extends('admin.layouts.app')

@section('title', 'Edit Pengguna Admin')

@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 style="font-size: 20px; font-weight: 800; color: var(--tblr-navy); margin-bottom: 4px;">
            Edit Administrator: {{ $user->name }}
        </h1>
        <p style="font-size: 13px; color: var(--tblr-text-muted); margin: 0;">
            Perbarui nama atau reset kata sandi akun administrator
        </p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        ← Kembali
    </a>
</div>

<div class="card" style="max-width: 650px;">
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 18px;">
                <label for="name" class="form-label">Nama Lengkap *</label>
                <input type="text" name="name" id="name" class="form-control"
                       value="{{ old('name', $user->name) }}" required>
            </div>

            <div style="margin-bottom: 22px;">
                <label for="username" class="form-label">Username Login *</label>
                <input type="text" name="username" id="username" class="form-control"
                       value="{{ old('username', $user->username) }}" required>
            </div>

            <div style="margin-bottom: 22px;">
                <label for="email" class="form-label">Email Verifikasi (untuk lupa sandi)</label>
                <input type="email" name="email" id="email" class="form-control"
                       value="{{ old('email', $user->email) }}"
                       placeholder="Contoh: admin@disperkimhub.sumenep.go.id">
                <small class="text-slate-500 text-xs">Opsional. Digunakan untuk menerima kode verifikasi saat lupa sandi.</small>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">
                    💾 Simpan Perubahan
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
