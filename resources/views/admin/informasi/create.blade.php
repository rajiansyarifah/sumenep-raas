@extends('admin.layouts.app')

@section('title', 'Tambah Informasi')

@section('content')
<div class="topbar">
    <div>
        <h1>Tambah Informasi</h1>
        <p>Tambahkan informasi baru untuk ditampilkan pada portal publik.</p>
    </div>
    <a href="{{ route('admin.informasi.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="content-card">
    <div class="content-header">
        <h2>Formulir Informasi</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.informasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="judul">Judul Informasi <span class="text-danger">*</span></label>
                <input type="text" name="judul" id="judul" class="form-control"
                       placeholder="Masukkan judul informasi" value="{{ old('judul') }}" required>
                @error('judul') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="isi">Isi Informasi <span class="text-danger">*</span></label>
                <textarea name="isi" id="isi" class="form-control" rows="6"
                          placeholder="Tuliskan isi informasi di sini..." required>{{ old('isi') }}</textarea>
                @error('isi') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="gambar">Gambar Informasi (opsional)</label>
                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                <small class="text-xs text-slate-500">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                @error('gambar') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Informasi</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
                <a href="{{ route('admin.informasi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
