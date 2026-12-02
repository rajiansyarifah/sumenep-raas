@extends('layouts.public')

@section('title', 'Informasi Penyeberangan')

@section('content')
<!-- Page Header -->
<x-page-header
    eyebrow="Panduan Layanan"
    icon="info"
    title="Informasi & Panduan Penyeberangan"
    subtitle="Informasi resmi mengenai layanan penyeberangan, fasilitas pelabuhan, serta panduan perjalanan laut di Kabupaten Sumenep."
    :breadcrumbs="[['label' => 'Informasi']]"
    stat-label="Artikel Tersedia"
    :stat-value="$informasis->count() . ' Informasi'"
    action-label="Hubungi Kami"
    :action-url="route('kontak')"
/>

<div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-6">

    <!-- Informasi Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($informasis as $informasi)
            <article class="card-hover group bg-white border border-slate-200/90 rounded-xl overflow-hidden flex flex-col shadow-sm hover:border-ocean/50">
                @if($informasi->gambar)
                    <div class="h-44 overflow-hidden">
                        <img src="{{ asset('storage/'.$informasi->gambar) }}" alt="{{ $informasi->judul }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>
                @else
                    <div class="w-full h-44 bg-slate-50 border-b border-slate-200/80 flex items-center justify-center text-slate-400">
                        <i data-lucide="info" class="w-9 h-9" aria-hidden="true"></i>
                    </div>
                @endif
                <div class="p-5 flex-1 flex flex-col gap-2">
                    <time class="text-xs font-medium text-slate-500 tabular-nums">
                        {{ $informasi->created_at->translatedFormat('d F Y') }}
                    </time>
                    <h2 class="text-base font-bold text-slate-900">{{ $informasi->judul }}</h2>
                    <p class="text-sm text-slate-600 line-clamp-4">
                        {{ $informasi->isi }}
                    </p>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white border border-slate-200/90 rounded-xl p-8 text-center shadow-sm">
                <p class="text-base font-semibold text-slate-900">Belum Ada Informasi</p>
                <p class="text-sm text-slate-500 mt-1">Informasi terbaru mengenai penyeberangan akan ditampilkan di halaman ini.</p>
            </div>
        @endforelse
    </section>

    <!-- Notice -->
    <section class="bg-white border border-slate-200/90 rounded-xl p-5 shadow-sm flex items-start gap-3">
        <i data-lucide="info" class="w-5 h-5 text-ocean shrink-0 mt-0.5" aria-hidden="true"></i>
        <div class="flex flex-col gap-1">
            <h2 class="text-sm font-bold text-slate-900">Pastikan Mendapatkan Informasi Terbaru</h2>
            <p class="text-sm text-slate-600">
                Periksa informasi dan jadwal penyeberangan sebelum berangkat agar perjalanan Anda berjalan lebih lancar.
            </p>
        </div>
    </section>

</div>
@endsection
