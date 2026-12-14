@extends('admin.layouts.app')

@section('title', 'Edit Pengumuman')

@section('content')
<div class="topbar">
    <div>
        <h1>Edit Pengumuman</h1>
        <p>Perbarui data pengumuman yang tampil pada portal publik.</p>
    </div>
    <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="content-card">
    <div class="content-header">
        <h2>Formulir Edit Pengumuman</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.pengumuman.update', $pengumuman->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="judul">Judul Pengumuman <span class="text-danger">*</span></label>
                <input type="text" name="judul" id="judul" class="form-control"
                       value="{{ old('judul', $pengumuman->judul) }}" required>
                @error('judul') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="kategori">Kategori Pengumuman <span class="text-danger">*</span></label>
                <input type="text" name="kategori" id="kategori" class="form-control"
                       value="{{ old('kategori', $pengumuman->kategori) }}" required>
                @error('kategori') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="isi">Isi Pengumuman <span class="text-danger">*</span></label>
                <textarea name="isi" id="isi" class="form-control" rows="6" required>{{ old('isi', $pengumuman->isi) }}</textarea>
                @error('isi') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            @if($pengumuman->gambar)
                <div class="form-group">
                    <label>Gambar Saat Ini</label>
                    <img src="{{ asset('storage/' . $pengumuman->gambar) }}" alt="Gambar pengumuman"
                         style="width:180px;max-height:130px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;">
                </div>
            @endif

            <div class="form-group">
                <label for="gambar">Ganti Gambar (opsional)</label>
                <input type="file" name="gambar" id="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                <small class="text-xs text-slate-500">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.</small>
                @error('gambar') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
                <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
