@extends('admin.layouts.app')

@section('title', 'Manajemen Pengumuman')

@section('content')
<div class="topbar">
    <div>
        <h1>Manajemen Pengumuman</h1>
        <p>Kelola pengumuman layanan pelayaran yang tampil pada portal publik.</p>
    </div>
    <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-primary">
        <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
        <span>Tambah Pengumuman</span>
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="content-card mb-0">
        <div class="card-body">
            <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Total Pengumuman</p>
            <p class="text-2xl font-bold text-primary mt-1">{{ $pengumumans->count() }}</p>
        </div>
    </div>
    <div class="content-card mb-0">
        <div class="card-body">
            <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Jumlah Kategori</p>
            <p class="text-2xl font-bold text-primary mt-1">{{ $pengumumans->pluck('kategori')->unique()->count() }}</p>
        </div>
    </div>
    <div class="content-card mb-0">
        <div class="card-body">
            <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Dengan Gambar</p>
            <p class="text-2xl font-bold text-primary mt-1">{{ $pengumumans->whereNotNull('gambar')->count() }}</p>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="content-header">
        <div>
            <h2>Daftar Pengumuman</h2>
            <p class="text-sm text-slate-500 mt-1">Pengumuman terbaru akan tampil paling atas di portal publik.</p>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul Pengumuman</th>
                    <th>Kategori</th>
                    <th>Isi Pengumuman</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengumumans as $pengumuman)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($pengumuman->gambar)
                                <img src="{{ asset('storage/' . $pengumuman->gambar) }}" alt="Gambar pengumuman"
                                     style="width:72px;height:52px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;">
                            @else
                                <span class="badge badge-secondary">Tanpa gambar</span>
                            @endif
                        </td>
                        <td><strong>{{ $pengumuman->judul }}</strong></td>
                        <td><span class="badge badge-info">{{ $pengumuman->kategori }}</span></td>
                        <td>{{ \Illuminate\Support\Str::limit(strip_tags($pengumuman->isi), 100) }}</td>
                        <td>{{ $pengumuman->created_at ? $pengumuman->created_at->format('d-m-Y') : '-' }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.pengumuman.edit', $pengumuman->id) }}" class="btn-action-edit">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('admin.pengumuman.destroy', $pengumuman->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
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
                        <td colspan="7" class="text-center text-slate-500 py-6">Belum ada pengumuman yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
