@extends('admin.layouts.app')

@section('title', 'Tambah Wilayah / Pulau')

@section('content')
<div class="topbar">
    <div>
        <h1>Tambah Wilayah / Pulau Baru</h1>
        <p>Tambahkan pulau atau wilayah layanan transportasi laut di Kabupaten Sumenep</p>
    </div>
    <a href="{{ route('admin.wilayah.index') }}" class="btn-secondary">
        ← Kembali
    </a>
</div>

<div class="content-card" style="max-width: 800px;">
    <form action="{{ route('admin.wilayah.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nama_wilayah">Nama Wilayah / Pulau *</label>
            <input type="text" name="nama_wilayah" id="nama_wilayah"
                   class="form-control"
                   placeholder="Contoh: Pulau Raas, Pulau Kangean, Pulau Sapudi"
                   value="{{ old('nama_wilayah') }}" required>
            <div class="form-hint">Slug URL akan dibuat secara otomatis dari nama wilayah.</div>
        </div>

        <div class="form-group">
            <label for="status">Status Layanan *</label>
            <select name="status" id="status" class="form-control" required>
                <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif (Tampil di Publik)</option>
                <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif (Disembunyikan)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Wilayah / Karakteristik Transportasi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control"
                      placeholder="Tuliskan gambaran singkat wilayah, peran strategis transportasi laut, atau aksesibilitasnya...">{{ old('deskripsi') }}</textarea>
        </div>

        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <button type="submit" class="btn-primary">
                💾 Simpan Wilayah
            </button>
            <a href="{{ route('admin.wilayah.index') }}" class="btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
