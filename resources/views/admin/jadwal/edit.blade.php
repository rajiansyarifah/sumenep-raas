@extends('admin.layouts.app')

@section('title', 'Edit Jadwal Kapal')

@section('content')
<div class="topbar">
    <div>
        <h1>Edit Jadwal Keberangkatan</h1>
        <p>Perbarui jadwal armada: {{ $jadwal->nama_kapal }} ({{ $jadwal->rute }})</p>
    </div>
    <a href="{{ route('admin.jadwal-kapal.index') }}" class="btn-secondary">
        ← Kembali
    </a>
</div>

<div class="content-card" style="max-width: 850px;">
    <form action="{{ route('admin.jadwal-kapal.update', $jadwal->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="armada_id">Pilih Armada Kapal *</label>
                <select name="armada_id" id="armada_id" class="form-control" required>
                    <option value="">-- Pilih Kapal --</option>
                    @foreach($armadas as $armada)
                        <option value="{{ $armada->id }}" {{ old('armada_id', $jadwal->armada_id) == $armada->id ? 'selected' : '' }}>
                            {{ $armada->nama_kapal }} ({{ $armada->jenis_kapal }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="lintasan_id">Pilih Lintasan / Rute *</label>
                <select name="lintasan_id" id="lintasan_id" class="form-control" required>
                    <option value="">-- Pilih Lintasan Rute --</option>
                    @foreach($lintasans as $lintasan)
                        <option value="{{ $lintasan->id }}" {{ old('lintasan_id', $jadwal->lintasan_id) == $lintasan->id ? 'selected' : '' }}>
                            {{ $lintasan->nama_lintasan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="hari_operasional">Hari Operasional *</label>
                <input type="text" name="hari_operasional" id="hari_operasional"
                       class="form-control"
                       value="{{ old('hari_operasional', $jadwal->hari_operasional) }}" required>
            </div>

            <div class="form-group">
                <label for="status">Status Keberangkatan *</label>
                <select name="status" id="status" class="form-control" required>
                    @php $st = old('status', $jadwal->status); @endphp
                    <option value="Beroperasi" {{ $st == 'Beroperasi' || $st == 'Terjadwal' ? 'selected' : '' }}>Beroperasi (Tepat Waktu)</option>
                    <option value="Jadwal Berubah" {{ $st == 'Jadwal Berubah' || $st == 'Ditunda' ? 'selected' : '' }}>Jadwal Berubah / Penyesuaian</option>
                    <option value="Dalam Perbaikan" {{ $st == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan / Docking</option>
                    <option value="Tidak Beroperasi" {{ $st == 'Tidak Beroperasi' ? 'selected' : '' }}>Tidak Beroperasi (Cuaca Buruk/Libur)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="jam_keberangkatan">Jam Keberangkatan *</label>
                <input type="time" name="jam_keberangkatan" id="jam_keberangkatan"
                       class="form-control"
                       value="{{ old('jam_keberangkatan', substr($jadwal->jam_keberangkatan, 0, 5)) }}" required>
            </div>

            <div class="form-group">
                <label for="jam_kedatangan">Perkiraan Jam Kedatangan</label>
                <input type="time" name="jam_kedatangan" id="jam_kedatangan"
                       class="form-control"
                       value="{{ old('jam_kedatangan', $jadwal->jam_kedatangan ? substr($jadwal->jam_kedatangan, 0, 5) : '') }}">
            </div>

            <div class="form-group">
                <label for="tanggal_keberangkatan">Tanggal Spesifik (Opsional)</label>
                <input type="date" name="tanggal_keberangkatan" id="tanggal_keberangkatan"
                       class="form-control"
                       value="{{ old('tanggal_keberangkatan', $jadwal->tanggal_keberangkatan) }}">
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan / Lokasi Sandar Dermaga</label>
                <input type="text" name="keterangan" id="keterangan"
                       class="form-control"
                       value="{{ old('keterangan', $jadwal->keterangan) }}">
            </div>
        </div>

        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <button type="submit" class="btn-primary">
                💾 Simpan Perubahan
            </button>
            <a href="{{ route('admin.jadwal-kapal.index') }}" class="btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
