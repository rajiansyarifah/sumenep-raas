@extends('admin.layouts.app')

@section('title', 'Manajemen Informasi')

@section('content')
<div class="topbar">
    <div>
        <h1>Manajemen Informasi</h1>
        <p>Kelola informasi panduan, fasilitas, dan layanan transportasi laut.</p>
    </div>
    <a href="{{ route('admin.informasi.create') }}" class="btn btn-primary">
        <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
        <span>Tambah Informasi</span>
    </a>
</div>

<div class="content-card">
    <div class="content-header">
        <div>
            <h2>Daftar Informasi</h2>
            <p class="text-sm text-slate-500 mt-1">Total {{ $informasis->count() }} informasi tersimpan.</p>
        </div>
        <span class="badge badge-info">{{ $informasis->count() }} Data</span>
    </div>

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul Informasi</th>
                    <th>Isi Informasi</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($informasis as $informasi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($informasi->gambar)
                                <img src="{{ asset('storage/' . $informasi->gambar) }}" alt="Gambar informasi"
                                     style="width:72px;height:52px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;">
                            @else
                                <span class="badge badge-secondary">Tanpa gambar</span>
                            @endif
                        </td>
                        <td><strong>{{ $informasi->judul }}</strong></td>
                        <td>{{ \Illuminate\Support\Str::limit(strip_tags($informasi->isi), 100) }}</td>
                        <td>{{ $informasi->created_at ? $informasi->created_at->format('d-m-Y') : '-' }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.informasi.edit', $informasi->id) }}" class="btn-action-edit">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('admin.informasi.destroy', $informasi->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus informasi ini?')">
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
                        <td colspan="6" class="text-center text-slate-500 py-6">Belum ada informasi yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
