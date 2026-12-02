@extends('admin.layouts.app')

@section('title', 'Tambah Pelabuhan')

@section('content')
<div class="topbar">
    <div>
        <h1>Tambah Pelabuhan Baru</h1>
        <p>Hubungkan pelabuhan dengan wilayah pulau terkait dan lengkapi deskripsinya</p>
    </div>
    <a href="{{ route('admin.pelabuhan.index') }}" class="btn-secondary">
        ← Kembali
    </a>
</div>

<div class="content-card" style="max-width: 800px;">
    <form action="{{ route('admin.pelabuhan.store') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="nama_pelabuhan">Nama Pelabuhan *</label>
                <input type="text" name="nama_pelabuhan" id="nama_pelabuhan"
                       class="form-control"
                       placeholder="Contoh: Pelabuhan Kalianget, Pelabuhan Brakas"
                       value="{{ old('nama_pelabuhan') }}" required>
            </div>

            <div class="form-group">
                <label for="wilayah_id">Wilayah / Pulau Terkait *</label>
                <select name="wilayah_id" id="wilayah_id" class="form-control" required>
                    <option value="">-- Pilih Wilayah / Pulau --</option>
                    @foreach($wilayahs as $w)
                        <option value="{{ $w->id }}" {{ old('wilayah_id') == $w->id ? 'selected' : '' }}>
                            {{ $w->nama_wilayah }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi / Alamat</label>
                <input type="text" name="lokasi" id="lokasi"
                       class="form-control"
                       placeholder="Contoh: Desa Brakas, Kec. Raas"
                       value="{{ old('lokasi') }}">
            </div>

            <div class="form-group">
                <label for="status">Status Operasional Pelabuhan *</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif Beroperasi</option>
                    <option value="Perbaikan" {{ old('status') == 'Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan / Renovasi</option>
                    <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif / Ditutup</option>
                </select>
            </div>

            <div class="form-group full-width">
                <label for="deskripsi">Fasilitas & Deskripsi Pelabuhan</label>
                <textarea name="deskripsi" id="deskripsi" class="form-control"
                          placeholder="Jelaskan jenis dermaga (Ro-Ro, Plengsengan, Rakyat), kapasitas sandar, dan fasilitas penumpang...">{{ old('deskripsi') }}</textarea>
            </div>
        </div>

        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <button type="submit" class="btn-primary">
                💾 Simpan Pelabuhan
            </button>
            <a href="{{ route('admin.pelabuhan.index') }}" class="btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
