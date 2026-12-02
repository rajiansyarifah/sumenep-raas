@extends('admin.layouts.app')

@section('title', 'Data Lintasan & Rute')

@section('content')
<div class="topbar">
    <div>
        <h1>Manajemen Lintasan & Rute Antarpulau</h1>
        <p>Kelola rute penyeberangan antarpelabuhan, estimasi waktu tempuh, dan armada yang melayani</p>
    </div>
    <a href="{{ route('admin.lintasan.create') }}" class="btn-primary">
        <span>+</span> Tambah Lintasan Baru
    </a>
</div>

<div class="content-card">
    <div class="content-header">
        <h2>Daftar Lintasan Transportasi Laut ({{ $lintasans->count() }})</h2>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Lintasan</th>
                    <th>Pelabuhan Asal</th>
                    <th>Pelabuhan Tujuan</th>
                    <th>Estimasi & Jarak</th>
                    <th>Armada yang Melayani</th>
                    <th>Status</th>
                    <th style="width: 140px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lintasans as $index => $l)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong style="color: #102c4e; font-size: 14px;">🔄 {{ $l->nama_lintasan }}</strong>
                    </td>
                    <td>
                        <div>{{ $l->pelabuhanAsal->nama_pelabuhan ?? '-' }}</div>
                        <small style="color: #64748b;">{{ $l->pelabuhanAsal->wilayah->nama_wilayah ?? '' }}</small>
                    </td>
                    <td>
                        <div>{{ $l->pelabuhanTujuan->nama_pelabuhan ?? '-' }}</div>
                        <small style="color: #64748b;">{{ $l->pelabuhanTujuan->wilayah->nama_wilayah ?? '' }}</small>
                    </td>
                    <td>
                        <div style="font-weight: 600; color: #0f172a;">{{ $l->estimasi_waktu ?? '-' }}</div>
                        <small style="color: #64748b;">{{ $l->jarak ?? '' }}</small>
                    </td>
                    <td>
                        @if($l->armadas->isNotEmpty())
                            <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                @foreach($l->armadas as $armada)
                                    <span class="badge badge-info" style="font-size: 11px;">🚢 {{ $armada->nama_kapal }}</span>
                                @endforeach
                            </div>
                        @else
                            <span style="color: #94a3b8; font-size: 12px;">Belum ditugaskan</span>
                        @endif
                    </td>
                    <td>
                        @if($l->status == 'Aktif')
                            <span class="badge badge-success">Aktif</span>
                        @elseif($l->status == 'Beroperasi Terbatas')
                            <span class="badge badge-warning">Terbatas</span>
                        @else
                            <span class="badge badge-danger">Ditutup</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <div style="display: inline-flex; gap: 6px;">
                            <a href="{{ route('admin.lintasan.edit', $l->id) }}" class="btn-action-edit">
                                ✎ Edit
                            </a>
                            <form action="{{ route('admin.lintasan.destroy', $l->id) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus lintasan {{ $l->nama_lintasan }}?')">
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
                    <td colspan="8" style="text-align: center; color: #94a3b8; padding: 30px;">
                        Belum ada data lintasan yang tersimpan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
