@extends('admin.layouts.app')

@section('title', 'Manajemen Status Operasional')

@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h1 style="font-size: 20px; font-weight: 800; color: var(--tblr-navy); margin-bottom: 4px;">
            Pusat Kendali Status Operasional Armada & Pelayaran
        </h1>
        <p style="font-size: 13px; color: var(--tblr-text-muted); margin: 0;">
            Perbarui status kelaikan pelayaran, jadwal tertunda, atau kapal yang sedang docking tanpa perlu membuka form edit armada satu per satu.
        </p>
    </div>
</div>

<!-- RINGKASAN STATUS KESIAPAN -->
<div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
    <div class="stat-widget">
        <div class="stat-icon" style="background: #dcfce7; color: #15803d;">✓</div>
        <div class="stat-info">
            <div class="stat-value">{{ $summary['beroperasi'] }}</div>
            <div class="stat-label">Beroperasi Normal</div>
        </div>
    </div>

    <div class="stat-widget">
        <div class="stat-icon" style="background: #fef3c7; color: #b45309;">🛠</div>
        <div class="stat-info">
            <div class="stat-value">{{ $summary['perbaikan'] }}</div>
            <div class="stat-label">Dalam Perbaikan (Docking)</div>
        </div>
    </div>

    <div class="stat-widget">
        <div class="stat-icon" style="background: #e0f2fe; color: #0369a1;">⏱</div>
        <div class="stat-info">
            <div class="stat-value">{{ $summary['berubah'] }}</div>
            <div class="stat-label">Jadwal Berubah / Cuaca</div>
        </div>
    </div>

    <div class="stat-widget">
        <div class="stat-icon" style="background: #fee2e2; color: #b91c1c;">✕</div>
        <div class="stat-info">
            <div class="stat-value">{{ $summary['tidak_beroperasi'] }}</div>
            <div class="stat-label">Tidak Beroperasi</div>
        </div>
    </div>
</div>

<!-- STATUS OPERASIONAL ARMADA -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Matriks Status Kesiapan Armada Kapal ({{ $armadas->count() }})</h3>
        <span class="badge badge-info">Pembaruan Cepat</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Kapal</th>
                    <th>Operator / Pemilik</th>
                    <th>Lintasan yang Dilayani</th>
                    <th>Status Saat Ini</th>
                    <th style="width: 250px;">Ubah Status Langsung</th>
                </tr>
            </thead>
            <tbody>
                @foreach($armadas as $a)
                <tr>
                    <td>
                        <strong style="color: var(--tblr-navy);">🚢 {{ $a->nama_kapal }}</strong>
                        <small style="display: block; color: var(--tblr-text-muted);">{{ $a->jenis_kapal }}</small>
                    </td>
                    <td>
                        <span style="font-weight: 600;">{{ $a->operator_pemilik ?? 'Operator Maritim' }}</span>
                    </td>
                    <td>
                        @forelse($a->lintasans as $l)
                            <span class="badge badge-secondary" style="margin: 2px;">{{ $l->nama_lintasan }}</span>
                        @empty
                            <span style="color: var(--tblr-text-muted); font-size: 11.5px;">Belum ada lintasan</span>
                        @endforelse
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
                    <td>
                        <form action="{{ route('admin.status-operasional.updateArmada', $a->id) }}" method="POST" style="display: flex; gap: 6px;">
                            @csrf
                            <select name="status" class="form-control" style="font-size: 12px; padding: 6px 10px;">
                                <option value="Beroperasi" {{ $a->status == 'Beroperasi' ? 'selected' : '' }}>Beroperasi</option>
                                <option value="Dalam Perbaikan" {{ $a->status == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                                <option value="Jadwal Berubah" {{ $a->status == 'Jadwal Berubah' ? 'selected' : '' }}>Jadwal Berubah</option>
                                <option value="Tidak Beroperasi" {{ $a->status == 'Tidak Beroperasi' ? 'selected' : '' }}>Tidak Beroperasi</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">
                                Update
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- STATUS JADWAL OPERASIONAL -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Status Pelayaran Terjadwal ({{ $jadwals->count() }})</h3>
        <span class="badge badge-secondary">Terkoneksi Publik</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Kapal & Lintasan</th>
                    <th>Waktu Berangkat</th>
                    <th>Keterangan Sandar</th>
                    <th>Status Jadwal</th>
                    <th style="width: 250px;">Ubah Status Pelayaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jadwals as $j)
                <tr>
                    <td>
                        <strong>🚢 {{ $j->armada->nama_kapal ?? $j->nama_kapal }}</strong>
                        <div style="color: var(--tblr-ocean); font-weight: 600; font-size: 12px;">🔄 {{ $j->lintasan->nama_lintasan ?? $j->rute }}</div>
                    </td>
                    <td>
                        <strong style="color: var(--tblr-navy);">{{ substr($j->jam_keberangkatan, 0, 5) }} WIB</strong>
                        <small style="display: block; color: var(--tblr-text-muted);">{{ $j->hari_operasional ?? 'Reguler' }}</small>
                    </td>
                    <td>
                        <span style="font-size: 12px; color: var(--tblr-text-muted);">{{ $j->keterangan ?? '-' }}</span>
                    </td>
                    <td>
                        @if($j->status == 'Beroperasi' || $j->status == 'Terjadwal')
                            <span class="badge badge-success">✓ Beroperasi</span>
                        @elseif($j->status == 'Jadwal Berubah')
                            <span class="badge badge-warning">⏱ Jadwal Berubah</span>
                        @elseif($j->status == 'Dalam Perbaikan')
                            <span class="badge badge-info">🛠 Docking</span>
                        @else
                            <span class="badge badge-danger">✕ Ditunda/Libur</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.status-operasional.updateJadwal', $j->id) }}" method="POST" style="display: flex; gap: 6px;">
                            @csrf
                            <select name="status" class="form-control" style="font-size: 12px; padding: 6px 10px;">
                                <option value="Beroperasi" {{ $j->status == 'Beroperasi' || $j->status == 'Terjadwal' ? 'selected' : '' }}>Beroperasi</option>
                                <option value="Jadwal Berubah" {{ $j->status == 'Jadwal Berubah' ? 'selected' : '' }}>Jadwal Berubah</option>
                                <option value="Dalam Perbaikan" {{ $j->status == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                                <option value="Tidak Beroperasi" {{ $j->status == 'Tidak Beroperasi' ? 'selected' : '' }}>Tidak Beroperasi</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">
                                Simpan
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
