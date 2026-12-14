@extends('admin.layouts.app')

@section('title', 'Pesan Masuk')

@section('content')
<div class="topbar">
    <div>
        <h1>Pesan Masuk</h1>
        <p>Kelola pesan, pertanyaan, dan komentar yang dikirim pengunjung melalui halaman kontak.</p>
    </div>
    <span class="badge badge-info">{{ $pesanMasuks->count() }} Pesan</span>
</div>

<div class="content-card">
    <div class="content-header">
        <div>
            <h2>Daftar Pesan Masuk</h2>
            <p class="text-sm text-slate-500 mt-1">Balasan admin akan tampil pada halaman kontak publik.</p>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Subjek</th>
                    <th>Tanggal</th>
                    <th>Balasan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanMasuks as $pesan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $pesan->nama }}</strong></td>
                        <td>{{ $pesan->email }}</td>
                        <td>{{ $pesan->subjek ?? '-' }}</td>
                        <td>{{ $pesan->created_at ? $pesan->created_at->format('d-m-Y H:i') : '-' }}</td>
                        <td>
                            @if($pesan->balasan)
                                <span class="badge badge-success">Sudah Dibalas</span>
                            @else
                                <span class="badge badge-warning">Belum Dibalas</span>
                            @endif
                        </td>
                        <td>
                            @if($pesan->status == 'Belum Dibaca')
                                <span class="badge badge-warning">Belum Dibaca</span>
                            @else
                                <span class="badge badge-success">Sudah Dibaca</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.pesan-masuk.show', $pesan->id) }}" class="btn-action-edit">
                                    <i data-lucide="eye" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                    <span>Lihat</span>
                                </a>
                                <form action="{{ route('admin.pesan-masuk.destroy', $pesan->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-delete">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-slate-500 py-6">Belum ada pesan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
