@extends('admin.layouts.app')

@section('title', 'Edit Wilayah / Pulau')

@section('content')
<div class="topbar">
    <div>
        <h1>Edit Wilayah / Pulau</h1>
        <p>Perbarui informasi wilayah: {{ $wilayah->nama_wilayah }}</p>
    </div>
    <a href="{{ route('admin.wilayah.index') }}" class="btn-secondary">
        ← Kembali
    </a>
</div>

<div class="content-card" style="max-width: 800px;">
    <form action="{{ route('admin.wilayah.update', $wilayah->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama_wilayah">Nama Wilayah / Pulau *</label>
            <input type="text" name="nama_wilayah" id="nama_wilayah"
                   class="form-control"
                   value="{{ old('nama_wilayah', $wilayah->nama_wilayah) }}" required>
        </div>

        <div class="form-group">
            <label for="status">Status Layanan *</label>
            <select name="status" id="status" class="form-control" required>
                <option value="Aktif" {{ old('status', $wilayah->status) == 'Aktif' ? 'selected' : '' }}>Aktif (Tampil di Publik)</option>
                <option value="Nonaktif" {{ old('status', $wilayah->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif (Disembunyikan)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Wilayah</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control">{{ old('deskripsi', $wilayah->deskripsi) }}</textarea>
        </div>

        <div style="margin-top: 25px; display: flex; gap: 10px;">
            <button type="submit" class="btn-primary">
                💾 Simpan Perubahan
            </button>
            <a href="{{ route('admin.wilayah.index') }}" class="btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
