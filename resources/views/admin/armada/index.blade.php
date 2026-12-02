@extends('admin.layouts.app')

@section('title', 'Data Armada Kapal')

@section('content')
<div class="topbar">
    <div>
        <h1>Manajemen Armada Kapal</h1>
        <p>Kelola data kapal penyeberangan, kapasitas muat, operator pelayaran, dan lintasan yang dilayani</p>
    </div>
    <a href="{{ route('admin.armada.create') }}" class="btn-primary">
        <span>+</span> Tambah Armada Baru
    </a>
</div>

<div class="content-card">
    <div class="content-header">
        <h2>Daftar Armada Kapal Laut ({{ $armadas->count() }})</h2>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Kapal</th>
                    <th>Jenis & Operator</th>
                    <th>Kapasitas</th>
                    <th>Lintasan yang Dilayani</th>
                    <th>Status Operasional</th>
                    <th style="width: 140px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($armadas as $index => $a)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong style="color: #102c4e; font-size: 14px;">🚢 {{ $a->nama_kapal }}</strong>
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $a->jenis_kapal }}</div>
                        <small style="color: #64748b;">{{ $a->operator_pemilik ?? 'Operator belum diset' }}</small>
                    </td>
                    <td>
                        <div>👥 {{ number_format($a->kapasitas_penumpang) }} Penumpang</div>
                        <small style="color: #64748b;">🚗 {{ number_format($a->kapasitas_kendaraan) }} Kendaraan</small>
                    </td>
                    <td>
                        @if($a->lintasans->isNotEmpty())
                            <div style="display: flex; flex-direction: column; gap: 3px;">
                                @foreach($a->lintasans as $lintasan)
                                    <span style="font-size: 12px; color: #1e293b;">• {{ $lintasan->nama_lintasan }}</span>
                                @endforeach
                            </div>
                        @else
                            <span style="color: #94a3b8; font-size: 12px;">Belum terhubung lintasan</span>
                        @endif
                    </td>
                    <td>
                        @if($a->status == 'Beroperasi')
                            <span class="badge badge-success">✓ Beroperasi</span>
                        @elseif($a->status == 'Dalam Perbaikan')
                            <span class="badge badge-warning">🛠 Dalam Perbaikan</span>
                        @elseif($a->status == 'Jadwal Berubah')
                            <span class="badge badge-info">⏱ Jadwal Berubah</span>
                        @else
                            <span class="badge badge-danger">✕ Tidak Beroperasi</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <div style="display: inline-flex; gap: 6px;">
                            <a href="{{ route('admin.armada.edit', $a->id) }}" class="btn-action-edit">
                                ✎ Edit
                            </a>
                            <form action="{{ route('admin.armada.destroy', $a->id) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus armada {{ $a->nama_kapal }}?')">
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
                        Belum ada data armada kapal yang tersimpan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
