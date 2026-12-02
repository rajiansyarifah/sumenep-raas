@extends('layouts.public')

@section('title', 'Wilayah Kepulauan')

@section('content')
<div class="max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-lg py-8 flex flex-col gap-gutter-lg">

    <!-- Page Header & Breadcrumb -->
    <div class="border-b border-outline-variant pb-6 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-on-surface font-semibold">Wilayah Kepulauan</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-on-surface">
            Wilayah Kepulauan Kabupaten Sumenep
        </h1>
        <p class="font-body text-body-md text-on-surface-variant max-w-3xl">
            Daftar pulau dan kawasan layanan transportasi laut terpadu di lingkungan Pemerintah Kabupaten Sumenep.
        </p>
    </div>

    <!-- Search Bar -->
    <section aria-label="Cari Wilayah" class="bg-surface border border-outline-variant rounded-md p-5">
        <form action="{{ route('wilayah') }}" method="GET" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
            <label class="flex-1 flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Cari Pulau atau Wilayah</span>
                <div class="relative flex items-center">
                    <span aria-hidden="true" class="absolute left-3 text-on-surface-variant pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Contoh: Raas, Kangean, Sapudi..."
                           class="w-full h-10 pl-9 pr-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-secondary focus:ring-1 focus:ring-secondary">
                </div>
            </label>
            <div class="flex items-center gap-2">
                <button type="submit" class="h-10 inline-flex items-center justify-center gap-2 px-5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-secondary transition-colors duration-state-change">
                    <span>Cari Wilayah</span>
                </button>
                @if(request('q'))
                    <a href="{{ route('wilayah') }}" class="h-10 inline-flex items-center justify-center px-4 rounded border border-outline bg-surface text-primary font-label text-label-lg hover:bg-surface-container">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Islands Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
        @forelse($wilayahs as $w)
            <a href="{{ route('wilayah.show', $w->slug) }}" class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-5 hover:border-secondary transition-colors duration-state-change">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded bg-primary-container text-on-primary-container font-label text-label-md tabular-nums">
                            {{ $w->pelabahans->count() }} Pelabuhan
                        </span>
                        <i data-lucide="map-pin" class="w-4 h-4 text-on-surface-variant" aria-hidden="true"></i>
                    </div>
                    <h2 class="font-headline text-title-lg text-on-surface">{{ $w->nama_wilayah }}</h2>
                    <p class="font-body text-body-md text-on-surface-variant">
                        {{ $w->deskripsi ?? 'Wilayah kepulauan dengan layanan simpul transportasi laut terpadu Kabupaten Sumenep.' }}
                    </p>

                    @if($w->pelabahans->count() > 0)
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach($w->pelabahans as $p)
                                <span class="px-2 py-0.5 rounded bg-surface-container border border-outline-variant font-body text-body-sm text-on-surface">
                                    {{ $p->nama_pelabuhan }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-outline-variant flex items-center justify-between">
                    <span class="font-label text-label-lg text-secondary">Lihat Detail Rute &amp; Jadwal</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-secondary" aria-hidden="true"></i>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-surface border border-outline-variant rounded-md p-8 text-center">
                <p class="font-title text-title-md text-on-surface">Wilayah tidak ditemukan</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-1">Belum ada data wilayah yang sesuai dengan kata kunci pencarian Anda.</p>
            </div>
        @endforelse
    </section>

</div>
@endsection
