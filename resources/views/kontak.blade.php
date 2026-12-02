@extends('layouts.public')

@section('title', 'Kontak & Pengaduan')

@section('content')
<div class="max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-lg py-8 flex flex-col gap-gutter-lg">

    <!-- Page Header & Breadcrumb -->
    <div class="border-b border-outline-variant pb-6 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-on-surface font-semibold">Kontak</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-on-surface">
            Hubungi Disperkimhub Kabupaten Sumenep
        </h1>
        <p class="font-body text-body-md text-on-surface-variant max-w-3xl">
            Sampaikan pertanyaan, masukan, atau pengaduan terkait layanan transportasi laut dan jadwal kapal di Kabupaten Sumenep.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <!-- Contact Info -->
        <aside class="lg:col-span-5 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-5">
            <div>
                <h2 class="font-headline text-title-lg text-on-surface">Informasi Kontak Instansi</h2>
                <p class="font-body text-body-sm text-on-surface-variant mt-1">
                    Dinas Perumahan Rakyat, Kawasan Permukiman dan Perhubungan Kabupaten Sumenep.
                </p>
            </div>

            <div class="flex flex-col gap-4 pt-2 border-t border-outline-variant">
                <div class="flex items-start gap-3">
                    <i data-lucide="map-pin" class="w-5 h-5 text-secondary shrink-0 mt-0.5" aria-hidden="true"></i>
                    <div>
                        <h3 class="font-label text-label-md text-on-surface">Alamat Kantor</h3>
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Jl. Urip Sumoharjo No. 5, Kabupaten Sumenep, Jawa Timur
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <i data-lucide="phone" class="w-5 h-5 text-secondary shrink-0 mt-0.5" aria-hidden="true"></i>
                    <div>
                        <h3 class="font-label text-label-md text-on-surface">Telepon Layanan</h3>
                        <p class="font-mono text-mono-sm text-on-surface-variant tabular-nums">(0328) 662123</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <i data-lucide="clock" class="w-5 h-5 text-secondary shrink-0 mt-0.5" aria-hidden="true"></i>
                    <div>
                        <h3 class="font-label text-label-md text-on-surface">Jam Operasional Kantor</h3>
                        <p class="font-body text-body-sm text-on-surface-variant">Senin – Jumat, 08:00 – 15:30 WIB</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Contact Form -->
        <section class="lg:col-span-7 bg-surface border border-outline-variant rounded-md p-6 flex flex-col gap-5">
            <div>
                <h2 class="font-headline text-title-lg text-on-surface">Kirim Pesan</h2>
                <p class="font-body text-body-sm text-on-surface-variant mt-1">
                    Isi formulir di bawah ini untuk mengirimkan pesan kepada pengelola portal transportasi laut.
                </p>
            </div>

            @if(session('success'))
                <div class="p-4 rounded bg-success-container text-on-success-container font-body text-body-md border border-success/20">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('pesan-masuk.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Nama Lengkap <span class="text-danger">*</span></span>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required
                           class="h-10 px-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                    @error('nama')
                        <span class="font-body text-body-sm text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Alamat Email <span class="text-danger">*</span></span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan alamat email" required
                           class="h-10 px-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                    @error('email')
                        <span class="font-body text-body-sm text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Subjek <span class="text-danger">*</span></span>
                    <input type="text" name="subjek" value="{{ old('subjek') }}" placeholder="Masukkan subjek pesan" required
                           class="h-10 px-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                    @error('subjek')
                        <span class="font-body text-body-sm text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Isi Pesan <span class="text-danger">*</span></span>
                    <textarea name="pesan" rows="5" placeholder="Tuliskan pesan atau pertanyaan Anda..." required
                              class="p-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">{{ old('pesan') }}</textarea>
                    @error('pesan')
                        <span class="font-body text-body-sm text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <div class="pt-2">
                    <button type="submit" class="h-10 inline-flex items-center justify-center gap-2 px-6 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-secondary transition-colors duration-state-change">
                        <i data-lucide="send" class="w-4 h-4" aria-hidden="true"></i>
                        <span>Kirim Pesan</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

</div>
@endsection
