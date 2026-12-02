@extends('admin.layouts.app')

@section('title', 'Data Pelabuhan')

@section('content')
<div class="topbar">
    <div>
        <h1>Manajemen Pelabuhan</h1>
        <p>Kelola nama pelabuhan, keterkaitan wilayah kepulauan, dan informasi lokasi</p>
    </div>
    <a href="{{ route('admin.pelabuhan.create') }}" class="btn-primary">
        <span>+</span> Tambah Pelabuhan Baru
    </a>
</div>

<div class="content-card">
    <div class="content-header">
        <h2>Daftar Pelabuhan ({{ $pelabahans->count() }})</h2>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Pelabuhan</th>
                    <th>Wilayah / Pulau</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Deskripsi</th>
                    <th style="width: 140px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelabahans as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong style="color: #102c4e; font-size: 14px;">⚓ {{ $p->nama_pelabuhan }}</strong>
                    </td>
                    <td>
                        <span class="badge badge-info">{{ $p->wilayah->nama_wilayah ?? '-' }}</span>
                    </td>
                    <td>
                        <span style="font-size: 13px; color: #475569;">{{ $p->lokasi ?? '-' }}</span>
                    </td>
                    <td>
                        @if($p->status == 'Aktif')
                            <span class="badge badge-success">Aktif</span>
                        @elseif($p->status == 'Perbaikan')
                            <span class="badge badge-warning">Perbaikan</span>
                        @else
                            <span class="badge badge-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <span style="color: #64748b; font-size: 12.5px;">
                            {{ Str::limit($p->deskripsi ?? 'Belum ada deskripsi', 50) }}
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <div style="display: inline-flex; gap: 6px;">
                            <a href="{{ route('admin.pelabuhan.edit', $p->id) }}" class="btn-action-edit">
                                ✎ Edit
                            </a>
                            <form action="{{ route('admin.pelabuhan.destroy', $p->id) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelabuhan {{ $p->nama_pelabuhan }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action-delete">
                                    🗑 Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #94a3b8; padding: 30px;">
                        Belum ada data pelabuhan yang tersimpan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
