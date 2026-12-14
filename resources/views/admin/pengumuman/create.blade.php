@extends('admin.layouts.app')

@section('title', 'Tambah Pengumuman')

@section('content')
<div class="topbar">
    <div>
        <h1>Tambah Pengumuman</h1>
        <p>Buat pengumuman baru untuk ditampilkan pada portal publik.</p>
    </div>
    <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="content-card">
    <div class="content-header">
        <h2>Formulir Pengumuman</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.pengumuman.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="judul">Judul Pengumuman <span class="text-danger">*</span></label>
                <input type="text" name="judul" id="judul" class="form-control"
                       value="{{ old('judul') }}" placeholder="Masukkan judul pengumuman" required>
                @error('judul') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="kategori">Kategori Pengumuman <span class="text-danger">*</span></label>
                <input type="text" name="kategori" id="kategori" class="form-control"
                       value="{{ old('kategori') }}" placeholder="Contoh: Informasi, Jadwal, Pemberitahuan" required>
                @error('kategori') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="isi">Isi Pengumuman <span class="text-danger">*</span></label>
                <textarea name="isi" id="isi" class="form-control" rows="6"
                          placeholder="Tuliskan isi pengumuman di sini..." required>{{ old('isi') }}</textarea>
                @error('isi') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="gambar">Gambar Pengumuman (opsional)</label>
                <input type="file" name="gambar" id="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <small class="text-xs text-slate-500">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                @error('gambar') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Pengumuman</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
                <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
