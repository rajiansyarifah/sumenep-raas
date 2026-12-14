@extends('admin.layouts.app')

@section('title', 'Detail Pesan Masuk')

@section('content')
<div class="topbar">
    <div>
        <h1>Detail Pesan Masuk</h1>
        <p>Informasi lengkap pesan dan formulir balasan untuk pengunjung.</p>
    </div>
    <a href="{{ route('admin.pesan-masuk.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
        <span>Kembali</span>
    </a>
</div>

<div class="content-card">
    <div class="content-header">
        <h2>Informasi Pesan</h2>
        @if($pesanMasuk->status == 'Belum Dibaca')
            <span class="badge badge-warning">Belum Dibaca</span>
        @else
            <span class="badge badge-success">Sudah Dibaca</span>
        @endif
    </div>
    <div class="card-body">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded bg-slate-50 border border-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nama Pengirim</p>
                <p class="mt-1 text-sm text-slate-800">{{ $pesanMasuk->nama }}</p>
            </div>
            <div class="p-4 rounded bg-slate-50 border border-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Email Pengirim</p>
                <p class="mt-1 text-sm text-slate-800 break-all">{{ $pesanMasuk->email }}</p>
            </div>
            <div class="p-4 rounded bg-slate-50 border border-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Subjek Pesan</p>
                <p class="mt-1 text-sm text-slate-800">{{ $pesanMasuk->subjek ?? '-' }}</p>
            </div>
            <div class="p-4 rounded bg-slate-50 border border-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Dikirim</p>
                <p class="mt-1 text-sm text-slate-800">{{ $pesanMasuk->created_at ? $pesanMasuk->created_at->format('d-m-Y H:i') : '-' }}</p>
            </div>
            <div class="p-4 rounded bg-slate-50 border border-slate-200 sm:col-span-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Isi Pesan</p>
                <p class="mt-1 text-sm text-slate-800 whitespace-pre-line">{{ $pesanMasuk->pesan }}</p>
            </div>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="content-header">
        <h2>Balas Pesan</h2>
        @if($pesanMasuk->balasan)
            <span class="badge badge-success">Sudah Dibalas</span>
        @endif
    </div>
    <div class="card-body">
        @if($pesanMasuk->balasan)
            <div class="mb-4 p-4 rounded border border-sky-200 bg-sky-50">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-700">Balasan Saat Ini</p>
                <p class="mt-1 text-sm text-slate-800 whitespace-pre-line">{{ $pesanMasuk->balasan }}</p>
                @if($pesanMasuk->balasan_at)
                    <p class="mt-2 text-xs text-slate-500">{{ $pesanMasuk->balasan_at->translatedFormat('d F Y, H:i') }} WIB</p>
                @endif
            </div>
        @endif

        <form action="{{ route('admin.pesan-masuk.reply', $pesanMasuk->id) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="balasan">Tulis Balasan <span class="text-danger">*</span></label>
                <textarea name="balasan" id="balasan" class="form-control" rows="5"
                          placeholder="Tuliskan balasan resmi untuk pengunjung..." required>{{ old('balasan', $pesanMasuk->balasan) }}</textarea>
                @error('balasan') <span class="text-xs text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="flex flex-wrap items-center gap-2 pt-1">
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="send" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Kirim Balasan</span>
                </button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>

        <form action="{{ route('admin.pesan-masuk.destroy', $pesanMasuk->id) }}" method="POST"
              onsubmit="return confirm('Yakin ingin menghapus pesan ini?')" class="mt-4 pt-4 border-t border-slate-200">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-action-delete">Hapus Pesan</button>
        </form>
    </div>
</div>
@endsection
