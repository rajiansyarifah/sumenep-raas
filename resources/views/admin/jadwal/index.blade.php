@extends('admin.layouts.app')

@section('title', 'Jadwal Kapal')

@section('content')
<div class="topbar">
    <div>
        <h1>Manajemen Jadwal Kapal</h1>
        <p>Kelola jadwal keberangkatan armada pada lintasan transportasi laut Kabupaten Sumenep</p>
    </div>
    <a href="{{ route('admin.jadwal-kapal.create') }}" class="btn-primary">
        <span>+</span> Tambah Jadwal Baru
    </a>
</div>

<div class="content-card">
    <div class="content-header">
        <h2>Daftar Jadwal Keberangkatan Kapal ({{ $jadwals->count() }})</h2>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Armada</th>
                    <th>Lintasan / Rute</th>
                    <th>Hari & Jam</th>
                    <th>Tanggal Berlaku</th>
                    <th>Status Jadwal</th>
                    <th style="width: 140px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $index => $j)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong style="color: #102c4e; font-size: 14px;">🚢 {{ $j->armada->nama_kapal ?? $j->nama_kapal }}</strong>
                        <div style="font-size: 11.5px; color: #64748b;">
                            {{ $j->armada->operator_pemilik ?? $j->armada->jenis_kapal ?? 'Pelayaran Lokal' }}
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 600; color: #1e293b;">
                            🔄 {{ $j->lintasan->nama_lintasan ?? $j->rute }}
                        </div>
                        @if($j->lintasan)
                            <small style="color: #64748b;">
                                Estimasi: {{ $j->lintasan->estimasi_waktu ?? '-' }}
                            </small>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 600; color: #0f172a;">
                            {{ $j->hari_operasional ?? 'Setiap Hari' }}
                        </div>
                        <div style="font-size: 12px; color: #0284c7; margin-top: 2px;">
                            Berangkat: <b>{{ substr($j->jam_keberangkatan, 0, 5) }} WIB</b>
                            @if($j->jam_kedatangan)
                                &nbsp;→&nbsp; Tiba: <b>{{ substr($j->jam_kedatangan, 0, 5) }} WIB</b>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($j->tanggal_keberangkatan)
                            <span>{{ \Carbon\Carbon::parse($j->tanggal_keberangkatan)->translatedFormat('d M Y') }}</span>
                        @else
                            <span style="color: #64748b; font-size: 12px;">Reguler Mingguan</span>
                        @endif
                    </td>
                    <td>
                        @if($j->status == 'Beroperasi' || $j->status == 'Terjadwal' || $j->status == 'Aktif')
                            <span class="badge badge-success">✓ {{ $j->status }}</span>
                        @elseif($j->status == 'Jadwal Berubah' || $j->status == 'Ditunda')
                            <span class="badge badge-warning">⏱ {{ $j->status }}</span>
                        @elseif($j->status == 'Dalam Perbaikan')
                            <span class="badge badge-info">🛠 {{ $j->status }}</span>
                        @else
                            <span class="badge badge-danger">✕ {{ $j->status }}</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <div style="display: inline-flex; gap: 6px;">
                            <a href="{{ route('admin.jadwal-kapal.edit', $j->id) }}" class="btn-action-edit">
                                ✎ Edit
                            </a>
                            <form action="{{ route('admin.jadwal-kapal.destroy', $j->id) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">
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
                        Belum ada jadwal keberangkatan yang tersimpan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
