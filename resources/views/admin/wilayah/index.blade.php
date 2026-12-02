@extends('admin.layouts.app')

@section('title', 'Data Wilayah / Pulau')

@section('content')
<div class="topbar">
    <div>
        <h1>Manajemen Wilayah Kepulauan</h1>
        <p>Kelola daftar pulau dan wilayah layanan transportasi laut di Kabupaten Sumenep</p>
    </div>
    <a href="{{ route('admin.wilayah.create') }}" class="btn-primary">
        <span>+</span> Tambah Wilayah Baru
    </a>
</div>

<div class="content-card">
    <div class="content-header">
        <h2>Daftar Wilayah & Pulau ({{ $wilayahs->count() }})</h2>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Wilayah / Pulau</th>
                    <th>Slug URL</th>
                    <th>Jumlah Pelabuhan</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th style="width: 140px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wilayahs as $index => $w)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong style="color: #102c4e; font-size: 14px;">{{ $w->nama_wilayah }}</strong>
                    </td>
                    <td><code>{{ $w->slug }}</code></td>
                    <td>
                        <span class="badge badge-info">{{ $w->pelabahans_count }} Pelabuhan</span>
                    </td>
                    <td>
                        <span style="color: #64748b; font-size: 12.5px;">
                            {{ Str::limit($w->deskripsi ?? 'Belum ada deskripsi wilayah', 60) }}
                        </span>
                    </td>
                    <td>
                        @if($w->status == 'Aktif')
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <div style="display: inline-flex; gap: 6px;">
                            <a href="{{ route('admin.wilayah.edit', $w->id) }}" class="btn-action-edit">
                                ✎ Edit
                            </a>
                            <form action="{{ route('admin.wilayah.destroy', $w->id) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus wilayah {{ $w->nama_wilayah }}?')">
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
                        Belum ada data wilayah/pulau yang tersimpan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
