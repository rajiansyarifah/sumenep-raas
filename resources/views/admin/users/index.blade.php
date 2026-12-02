@extends('admin.layouts.app')

@section('title', 'Manajemen Pengguna Admin')

@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 20px; font-weight: 800; color: var(--tblr-navy); margin-bottom: 4px;">
            Manajemen Akun Administrator
        </h1>
        <p style="font-size: 13px; color: var(--tblr-text-muted); margin: 0;">
            Kelola akses dan akun pengguna administrator Sistem Informasi Transportasi Laut Disperkimhub.
        </p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <span>+</span> Tambah Admin Baru
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Akun Administrator ({{ $users->count() }})</h3>
        <span class="badge badge-info">Hak Akses Penuh</span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Administrator</th>
                    <th>Username</th>
                    <th>Tanggal Terdaftar</th>
                    <th style="width: 150px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $u)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div class="tblr-avatar" style="width: 32px; height: 32px; font-size: 12px;">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div>
                                <strong style="color: var(--tblr-navy);">{{ $u->name }}</strong>
                                @if(auth('admin')->id() === $u->id)
                                    <span class="badge badge-success" style="font-size: 10px; margin-left: 5px;">Sesi Anda</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <code>@ {{ $u->username }}</code>
                    </td>
                    <td>
                        <span style="color: var(--tblr-text-muted); font-size: 12.5px;">
                            {{ $u->created_at ? $u->created_at->translatedFormat('d M Y, H:i') : '-' }}
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <div style="display: inline-flex; gap: 6px;">
                            <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-secondary btn-sm">
                                ✎ Edit
                            </a>
                            @if(auth('admin')->id() !== $u->id)
                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun admin {{ $u->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background: var(--tblr-danger-bg); color: var(--tblr-danger); border: 1px solid #fecaca;">
                                        🗑 Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--tblr-text-muted); padding: 30px;">
                        Belum ada data administrator.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
