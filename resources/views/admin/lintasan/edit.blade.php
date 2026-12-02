@extends('admin.layouts.app')

@section('title', 'Edit Lintasan')

@section('content')
<div class="topbar">
    <div>
        <h1>Edit Lintasan & Rute</h1>
        <p>Perbarui rute: {{ $lintasan->nama_lintasan }}</p>
    </div>
    <a href="{{ route('admin.lintasan.index') }}" class="btn-secondary">
        ← Kembali
    </a>
</div>

<div class="content-card" style="max-width: 850px;">
    <form action="{{ route('admin.lintasan.update', $lintasan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="pelabuhan_asal_id">Pelabuhan Asal *</label>
                <select name="pelabuhan_asal_id" id="pelabuhan_asal_id" class="form-control" required>
                    <option value="">-- Pilih Pelabuhan Asal --</option>
                    @foreach($pelabahans as $p)
                        <option value="{{ $p->id }}" {{ old('pelabuhan_asal_id', $lintasan->pelabuhan_asal_id) == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_pelabuhan }} ({{ $p->wilayah->nama_wilayah ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="pelabuhan_tujuan_id">Pelabuhan Tujuan *</label>
                <select name="pelabuhan_tujuan_id" id="pelabuhan_tujuan_id" class="form-control" required>
                    <option value="">-- Pilih Pelabuhan Tujuan --</option>
                    @foreach($pelabahans as $p)
                        <option value="{{ $p->id }}" {{ old('pelabuhan_tujuan_id', $lintasan->pelabuhan_tujuan_id) == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_pelabuhan }} ({{ $p->wilayah->nama_wilayah ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="nama_lintasan">Nama Lintasan</label>
                <input type="text" name="nama_lintasan" id="nama_lintasan"
                       class="form-control"
                       value="{{ old('nama_lintasan', $lintasan->nama_lintasan) }}">
            </div>

            <div class="form-group">
                <label for="status">Status Operasional Lintasan *</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="Aktif" {{ old('status', $lintasan->status) == 'Aktif' ? 'selected' : '' }}>Aktif (Beroperasi Normal)</option>
                    <option value="Beroperasi Terbatas" {{ old('status', $lintasan->status) == 'Beroperasi Terbatas' ? 'selected' : '' }}>Beroperasi Terbatas / Kondisional</option>
                    <option value="Ditutup Sementara" {{ old('status', $lintasan->status) == 'Ditutup Sementara' ? 'selected' : '' }}>Ditutup Sementara (Cuaca/Perbaikan)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="estimasi_waktu">Estimasi Waktu Tempuh</label>
                <input type="text" name="estimasi_waktu" id="estimasi_waktu"
                       class="form-control"
                       value="{{ old('estimasi_waktu', $lintasan->estimasi_waktu) }}">
            </div>

            <div class="form-group">
                <label for="jarak">Jarak Tempuh</label>
                <input type="text" name="jarak" id="jarak"
                       class="form-control"
                       value="{{ old('jarak', $lintasan->jarak) }}">
            </div>

            @php
                $selectedArmadas = old('armada_ids', $lintasan->armadas->pluck('id')->toArray());
            @endphp

            <div class="form-group full-width">
                <label>Pilih Armada yang Melayani Lintasan Ini</label>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 10px; background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    @foreach($armadas as $armada)
                        <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; margin: 0; cursor: pointer;">
                            <input type="checkbox" name="armada_ids[]" value="{{ $armada->id }}"
                                   {{ in_array($armada->id, $selectedArmadas) ? 'checked' : '' }}>
                            <span><strong>{{ $armada->nama_kapal }}</strong> ({{ $armada->jenis_kapal }})</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group full-width">
                <label for="keterangan">Keterangan Tambahan</label>
                <textarea name="keterangan" id="keterangan" class="form-control">{{ old('keterangan', $lintasan->keterangan) }}</textarea>
            </div>
        </div>

        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <button type="submit" class="btn-primary">
                💾 Simpan Perubahan
            </button>
            <a href="{{ route('admin.lintasan.index') }}" class="btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
