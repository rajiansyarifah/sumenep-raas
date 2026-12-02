@extends('layouts.public')

@section('title', 'Kontak & Pengaduan')

@section('content')
<!-- Page Header -->
<x-page-header
    eyebrow="Layanan Pengaduan"
    icon="mail"
    title="Hubungi Disperkimhub Kabupaten Sumenep"
    subtitle="Sampaikan pertanyaan, masukan, atau pengaduan terkait layanan transportasi laut dan jadwal kapal di Kabupaten Sumenep."
    :breadcrumbs="[['label' => 'Kontak']]"
    stat-label="Jam Layanan"
    stat-value="Senin–Jumat • 08:00–15:30 WIB"
/>

<div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Contact Info -->
        <aside class="lg:col-span-5 bg-white border border-slate-200/90 rounded-xl p-6 shadow-sm flex flex-col gap-5">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Informasi Kontak Instansi</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Dinas Perumahan Rakyat, Kawasan Permukiman dan Perhubungan Kabupaten Sumenep.
                </p>
            </div>

            <div class="flex flex-col gap-4 pt-3 border-t border-slate-100">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-sky-50 text-ocean flex items-center justify-center shrink-0">
                        <i data-lucide="map-pin" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-slate-900">Alamat Kantor</h3>
                        <p class="text-sm text-slate-600 mt-0.5">
                            Jl. Urip Sumoharjo No. 5, Kabupaten Sumenep, Jawa Timur
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-sky-50 text-ocean flex items-center justify-center shrink-0">
                        <i data-lucide="phone" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-slate-900">Telepon Layanan</h3>
                        <p class="text-sm text-slate-600 tabular-nums mt-0.5">(0328) 662123</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-sky-50 text-ocean flex items-center justify-center shrink-0">
                        <i data-lucide="clock" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-semibold text-slate-900">Jam Operasional Kantor</h3>
                        <p class="text-sm text-slate-600 mt-0.5">Senin – Jumat, 08:00 – 15:30 WIB</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Contact Form -->
        <section class="lg:col-span-7 bg-white border border-slate-200/90 rounded-xl p-6 shadow-sm flex flex-col gap-5">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Kirim Pesan</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Isi formulir di bawah ini untuk mengirimkan pesan kepada pengelola portal transportasi laut.
                </p>
            </div>

            @if(session('success'))
                <div class="p-4 rounded-lg bg-success-container text-on-success-container text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('pesan-masuk.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold text-slate-700">Nama Lengkap <span class="text-danger">*</span></span>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required
                           class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    @error('nama')
                        <span class="text-xs text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold text-slate-700">Alamat Email <span class="text-danger">*</span></span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan alamat email" required
                           class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    @error('email')
                        <span class="text-xs text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold text-slate-700">Subjek <span class="text-danger">*</span></span>
                    <input type="text" name="subjek" value="{{ old('subjek') }}" placeholder="Masukkan subjek pesan" required
                           class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    @error('subjek')
                        <span class="text-xs text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold text-slate-700">Isi Pesan <span class="text-danger">*</span></span>
                    <textarea name="pesan" rows="4" placeholder="Tuliskan pesan atau pertanyaan Anda..." required
                              class="p-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">{{ old('pesan') }}</textarea>
                    @error('pesan')
                        <span class="text-xs text-danger">{{ $message }}</span>
                    @enderror
                </label>

                <div class="pt-1">
                    <button type="submit" class="h-10 inline-flex items-center justify-center gap-2 px-6 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-ocean transition-colors">
                        <i data-lucide="send" class="w-4 h-4" aria-hidden="true"></i>
                        <span>Kirim Pesan</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

</div>
@endsection
