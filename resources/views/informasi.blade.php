@extends('layouts.public')

@section('title', 'Informasi Penyeberangan')

@section('content')
<div class="max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-lg py-8 flex flex-col gap-gutter-lg">

    <!-- Page Header & Breadcrumb -->
    <div class="border-b border-outline-variant pb-6 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-on-surface font-semibold">Informasi</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-on-surface">
            Informasi &amp; Panduan Penyeberangan
        </h1>
        <p class="font-body text-body-md text-on-surface-variant max-w-3xl">
            Informasi resmi mengenai layanan penyeberangan, fasilitas pelabuhan, serta panduan perjalanan laut di Kabupaten Sumenep.
        </p>
    </div>

    <!-- Informasi Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
        @forelse($informasis as $informasi)
            <article class="bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col">
                @if($informasi->gambar)
                    <img src="{{ asset('storage/'.$informasi->gambar) }}" alt="{{ $informasi->judul }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-surface-container border-b border-outline-variant flex items-center justify-center text-on-surface-variant">
                        <i data-lucide="info" class="w-10 h-10" aria-hidden="true"></i>
                    </div>
                @endif
                <div class="p-6 flex-1 flex flex-col gap-2">
                    <time class="font-mono text-mono-sm text-on-surface-variant tabular-nums">
                        {{ $informasi->created_at->translatedFormat('d F Y') }}
                    </time>
                    <h2 class="font-headline text-title-lg text-on-surface">{{ $informasi->judul }}</h2>
                    <p class="font-body text-body-md text-on-surface-variant">
                        {{ $informasi->isi }}
                    </p>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-surface border border-outline-variant rounded-md p-8 text-center">
                <p class="font-title text-title-md text-on-surface">Belum Ada Informasi</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-1">Informasi terbaru mengenai penyeberangan akan ditampilkan di halaman ini.</p>
            </div>
        @endforelse
    </section>

    <!-- Notice -->
    <section class="bg-surface border border-outline-variant rounded-md p-5 flex items-start gap-3">
        <i data-lucide="info" class="w-5 h-5 text-secondary shrink-0 mt-0.5" aria-hidden="true"></i>
        <div class="flex flex-col gap-1">
            <h2 class="font-title text-title-md text-on-surface">Pastikan Mendapatkan Informasi Terbaru</h2>
            <p class="font-body text-body-sm text-on-surface-variant">
                Periksa informasi dan jadwal penyeberangan sebelum berangkat agar perjalanan Anda berjalan lebih lancar.
            </p>
        </div>
    </section>

</div>
@endsection
