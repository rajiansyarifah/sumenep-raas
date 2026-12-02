@extends('admin.layouts.app')

@section('title', 'Edit Armada Kapal')

@section('content')
<div class="topbar">
    <div>
        <h1>Edit Data Armada Kapal</h1>
        <p>Perbarui informasi armada: {{ $armada->nama_kapal }}</p>
    </div>
    <a href="{{ route('admin.armada.index') }}" class="btn-secondary">
        ← Kembali
    </a>
</div>

<div class="content-card" style="max-width: 850px;">
    <form action="{{ route('admin.armada.update', $armada->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="nama_kapal">Nama Kapal *</label>
                <input type="text" name="nama_kapal" id="nama_kapal"
                       class="form-control"
                       value="{{ old('nama_kapal', $armada->nama_kapal) }}" required>
            </div>

            <div class="form-group">
                <label for="jenis_kapal">Jenis Armada *</label>
                <select name="jenis_kapal" id="jenis_kapal" class="form-control" required>
                    @php $jk = old('jenis_kapal', $armada->jenis_kapal); @endphp
                    <option value="Kapal Ferry Ro-Ro" {{ $jk == 'Kapal Ferry Ro-Ro' ? 'selected' : '' }}>Kapal Ferry Ro-Ro</option>
                    <option value="Kapal Cepat (Fast Boat)" {{ $jk == 'Kapal Cepat (Fast Boat)' ? 'selected' : '' }}>Kapal Cepat (Fast Boat)</option>
                    <option value="Kapal Perintis (Tol Laut)" {{ $jk == 'Kapal Perintis (Tol Laut)' ? 'selected' : '' }}>Kapal Perintis (Tol Laut)</option>
                    <option value="Kapal Penumpang Ro-Ro" {{ $jk == 'Kapal Penumpang Ro-Ro' ? 'selected' : '' }}>Kapal Penumpang Ro-Ro</option>
                    <option value="Kapal Motor Tradisional / Rakyat" {{ $jk == 'Kapal Motor Tradisional / Rakyat' ? 'selected' : '' }}>Kapal Motor Tradisional / Rakyat</option>
                </select>
            </div>

            <div class="form-group">
                <label for="operator_pemilik">Operator / Perusahaan Pelayaran</label>
                <input type="text" name="operator_pemilik" id="operator_pemilik"
                       class="form-control"
                       value="{{ old('operator_pemilik', $armada->operator_pemilik) }}">
            </div>

            <div class="form-group">
                <label for="status">Status Operasional *</label>
                <select name="status" id="status" class="form-control" required>
                    @php $st = old('status', $armada->status); @endphp
                    <option value="Beroperasi" {{ $st == 'Beroperasi' ? 'selected' : '' }}>Beroperasi (Aktif Berlayar)</option>
                    <option value="Dalam Perbaikan" {{ $st == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan / Docking</option>
                    <option value="Jadwal Berubah" {{ $st == 'Jadwal Berubah' ? 'selected' : '' }}>Jadwal Berubah / Penyesuaian</option>
                    <option value="Tidak Beroperasi" {{ $st == 'Tidak Beroperasi' ? 'selected' : '' }}>Tidak Beroperasi</option>
                </select>
            </div>

            <div class="form-group">
                <label for="kapasitas_penumpang">Kapasitas Penumpang (Orang) *</label>
                <input type="number" name="kapasitas_penumpang" id="kapasitas_penumpang"
                       class="form-control" min="0"
                       value="{{ old('kapasitas_penumpang', $armada->kapasitas_penumpang) }}" required>
            </div>

            <div class="form-group">
                <label for="kapasitas_kendaraan">Kapasitas Kendaraan (Unit) *</label>
                <input type="number" name="kapasitas_kendaraan" id="kapasitas_kendaraan"
                       class="form-control" min="0"
                       value="{{ old('kapasitas_kendaraan', $armada->kapasitas_kendaraan) }}" required>
            </div>

            @php
                $selectedLintasans = old('lintasan_ids', $armada->lintasans->pluck('id')->toArray());
            @endphp

            <div class="form-group full-width">
                <label>Lintasan yang Dilayani Armada Ini</label>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 10px; background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    @foreach($lintasans as $lintasan)
                        <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; margin: 0; cursor: pointer;">
                            <input type="checkbox" name="lintasan_ids[]" value="{{ $lintasan->id }}"
                                   {{ in_array($lintasan->id, $selectedLintasans) ? 'checked' : '' }}>
                            <span>🔄 <strong>{{ $lintasan->nama_lintasan }}</strong></span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group full-width">
                <label for="keterangan">Keterangan / Fasilitas Kapal</label>
                <textarea name="keterangan" id="keterangan" class="form-control">{{ old('keterangan', $armada->keterangan) }}</textarea>
            </div>
        </div>

        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <button type="submit" class="btn-primary">
                💾 Simpan Perubahan
            </button>
            <a href="{{ route('admin.armada.index') }}" class="btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
