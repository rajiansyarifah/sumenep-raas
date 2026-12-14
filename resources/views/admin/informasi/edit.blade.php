@extends('admin.layouts.app')

@section('title', 'Edit Informasi')

@section('content')
<div class="topbar">
    <div>
        <h1>Edit Informasi</h1>
        <p>Perbarui data informasi yang tampil pada portal publik.</p>
    </div>
    <a href="{{ route('admin.informasi.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="content-card">
    <div class="content-header">
        <h2>Formulir Edit Informasi</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.informasi.update', $informasi->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="judul">Judul Informasi <span class="text-danger">*</span></label>
                <input type="text" name="judul" id="judul" class="form-control"
                       value="{{ old('judul', $informasi->judul) }}" required>
                @error('judul') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="isi">Isi Informasi <span class="text-danger">*</span></label>
                <textarea name="isi" id="isi" class="form-control" rows="6" required>{{ old('isi', $informasi->isi) }}</textarea>
                @error('isi') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            @if($informasi->gambar)
                <div class="form-group">
                    <label>Gambar Saat Ini</label>
                    <img src="{{ asset('storage/' . $informasi->gambar) }}" alt="Gambar informasi"
                         style="width:180px;max-height:130px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;">
                </div>
            @endif

            <div class="form-group">
                <label for="gambar">Ganti Gambar (opsional)</label>
                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                <small class="text-xs text-slate-500">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.</small>
                @error('gambar') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
                <a href="{{ route('admin.informasi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
