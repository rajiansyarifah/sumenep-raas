@extends('admin.layouts.app')

@section('title', 'Tambah Armada Kapal')

@section('content')
<div class="topbar">
    <div>
        <h1>Tambah Data Armada Kapal</h1>
        <p>Lengkapi spesifikasi kapal, kapasitas muat, operator, dan lintasan rute</p>
    </div>
    <a href="{{ route('admin.armada.index') }}" class="btn-secondary">
        ← Kembali
    </a>
</div>

<div class="content-card" style="max-width: 850px;">
    <form action="{{ route('admin.armada.store') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="nama_kapal">Nama Kapal *</label>
                <input type="text" name="nama_kapal" id="nama_kapal"
                       class="form-control"
                       placeholder="Contoh: KMP Dharma Kartika, KM Sabuk Nusantara 91"
                       value="{{ old('nama_kapal') }}" required>
            </div>

            <div class="form-group">
                <label for="jenis_kapal">Jenis Armada *</label>
                <select name="jenis_kapal" id="jenis_kapal" class="form-control" required>
                    <option value="">-- Pilih Jenis Kapal --</option>
                    <option value="Kapal Ferry Ro-Ro" {{ old('jenis_kapal') == 'Kapal Ferry Ro-Ro' ? 'selected' : '' }}>Kapal Ferry Ro-Ro</option>
                    <option value="Kapal Cepat (Fast Boat)" {{ old('jenis_kapal') == 'Kapal Cepat (Fast Boat)' ? 'selected' : '' }}>Kapal Cepat (Fast Boat)</option>
                    <option value="Kapal Perintis (Tol Laut)" {{ old('jenis_kapal') == 'Kapal Perintis (Tol Laut)' ? 'selected' : '' }}>Kapal Perintis (Tol Laut)</option>
                    <option value="Kapal Penumpang Ro-Ro" {{ old('jenis_kapal') == 'Kapal Penumpang Ro-Ro' ? 'selected' : '' }}>Kapal Penumpang Ro-Ro</option>
                    <option value="Kapal Motor Tradisional / Rakyat" {{ old('jenis_kapal') == 'Kapal Motor Tradisional / Rakyat' ? 'selected' : '' }}>Kapal Motor Tradisional / Rakyat</option>
                </select>
            </div>

            <div class="form-group">
                <label for="operator_pemilik">Operator / Perusahaan Pelayaran</label>
                <input type="text" name="operator_pemilik" id="operator_pemilik"
                       class="form-control"
                       placeholder="Contoh: PT Dharma Dwipa Utama, PT Sumekar Line, PT Pelni"
                       value="{{ old('operator_pemilik') }}">
            </div>

            <div class="form-group">
                <label for="status">Status Operasional *</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="Beroperasi" {{ old('status') == 'Beroperasi' ? 'selected' : '' }}>Beroperasi (Aktif Berlayar)</option>
                    <option value="Dalam Perbaikan" {{ old('status') == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan / Docking</option>
                    <option value="Jadwal Berubah" {{ old('status') == 'Jadwal Berubah' ? 'selected' : '' }}>Jadwal Berubah / Penyesuaian</option>
                    <option value="Tidak Beroperasi" {{ old('status') == 'Tidak Beroperasi' ? 'selected' : '' }}>Tidak Beroperasi</option>
                </select>
            </div>

            <div class="form-group">
                <label for="kapasitas_penumpang">Kapasitas Penumpang (Orang) *</label>
                <input type="number" name="kapasitas_penumpang" id="kapasitas_penumpang"
                       class="form-control" min="0"
                       placeholder="0"
                       value="{{ old('kapasitas_penumpang', 0) }}" required>
            </div>

            <div class="form-group">
                <label for="kapasitas_kendaraan">Kapasitas Kendaraan (Unit) *</label>
                <input type="number" name="kapasitas_kendaraan" id="kapasitas_kendaraan"
                       class="form-control" min="0"
                       placeholder="0"
                       value="{{ old('kapasitas_kendaraan', 0) }}" required>
            </div>

            <div class="form-group full-width">
                <label>Lintasan yang Dilayani Armada Ini</label>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 10px; background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    @foreach($lintasans as $lintasan)
                        <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; margin: 0; cursor: pointer;">
                            <input type="checkbox" name="lintasan_ids[]" value="{{ $lintasan->id }}"
                                   {{ is_array(old('lintasan_ids')) && in_array($lintasan->id, old('lintasan_ids')) ? 'checked' : '' }}>
                            <span>🔄 <strong>{{ $lintasan->nama_lintasan }}</strong></span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group full-width">
                <label for="keterangan">Keterangan / Fasilitas Kapal</label>
                <textarea name="keterangan" id="keterangan" class="form-control"
                          placeholder="Fasilitas AC, kafetaria, kamar tidur, atau ketentuan barang bawaan...">{{ old('keterangan') }}</textarea>
            </div>
        </div>

        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <button type="submit" class="btn-primary">
                💾 Simpan Armada
            </button>
            <a href="{{ route('admin.armada.index') }}" class="btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
