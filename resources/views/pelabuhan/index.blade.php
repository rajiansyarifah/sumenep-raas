@extends('layouts.public')

@section('title', 'Informasi Pelabuhan')

@section('content')
<div class="max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-lg py-8 flex flex-col gap-gutter-lg">

    <!-- Page Header & Breadcrumb -->
    <div class="border-b border-outline-variant pb-6 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-on-surface font-semibold">Pelabuhan</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-on-surface">
            Daftar Pelabuhan di Kabupaten Sumenep
        </h1>
        <p class="font-body text-body-md text-on-surface-variant max-w-3xl">
            Informasi dermaga sandar, pelabuhan Ro-Ro ferry, dan pelabuhan penyeberangan rakyat di seluruh daratan dan kepulauan Sumenep.
        </p>
    </div>

    <!-- Filter Bar -->
    <section aria-label="Filter Pelabuhan" class="bg-surface border border-outline-variant rounded-md p-5">
        <form action="{{ route('pelabuhan') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md items-end">
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Cari Pelabuhan atau Lokasi</span>
                <div class="relative flex items-center">
                    <span aria-hidden="true" class="absolute left-3 text-on-surface-variant pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Ketik nama pelabuhan atau lokasi..."
                           class="w-full h-10 pl-9 pr-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                </div>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Filter Berdasarkan Pulau</span>
                <select name="wilayah_id" class="h-10 px-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                    <option value="">Semua Pulau / Wilayah</option>
                    @foreach($wilayahs as $w)
                        <option value="{{ $w->id }}" {{ request('wilayah_id') == $w->id ? 'selected' : '' }}>
                            {{ $w->nama_wilayah }}
                        </option>
                    @endforeach
                </select>
            </label>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 h-10 inline-flex items-center justify-center gap-2 px-5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-secondary transition-colors duration-state-change">
                    <span>Terapkan Filter</span>
                </button>
                @if(request()->hasAny(['q', 'wilayah_id']))
                    <a href="{{ route('pelabuhan') }}" class="h-10 inline-flex items-center justify-center px-4 rounded border border-outline bg-surface text-primary font-label text-label-lg hover:bg-surface-container">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Pelabuhan Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
        @forelse($pelabahans as $p)
            @php
                $badgeClass = match($p->status) {
                    'Aktif' => 'bg-success-container text-on-success-container',
                    'Perbaikan' => 'bg-warning-container text-on-warning-container',
                    default => 'bg-danger-container text-on-danger-container',
                };
            @endphp
            <article class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded bg-primary-container text-on-primary-container font-label text-label-md">
                            {{ $p->wilayah->nama_wilayah ?? 'Sumenep' }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded {{ $badgeClass }} font-label text-label-md">
                            {{ $p->status }}
                        </span>
                    </div>
                    <h2 class="font-headline text-title-lg text-on-surface">{{ $p->nama_pelabuhan }}</h2>
                    <p class="font-body text-body-sm text-secondary flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 shrink-0" aria-hidden="true"></i>
                        <span>{{ $p->lokasi ?? 'Kabupaten Sumenep' }}</span>
                    </p>
                    <p class="font-body text-body-md text-on-surface-variant">
                        {{ $p->deskripsi ?? 'Pelabuhan penyeberangan penumpang dan logistik kepulauan.' }}
                    </p>
                </div>

                <div class="pt-4 border-t border-outline-variant flex items-center justify-between gap-2">
                    <span class="font-body text-body-sm text-on-surface-variant tabular-nums">
                        {{ $p->lintasanAsal->count() + $p->lintasanTujuan->count() }} Lintasan
                    </span>
                    <a href="{{ route('jadwal', ['asal_id' => $p->id]) }}" class="font-label text-label-md text-secondary hover:text-primary">
                        Lihat Jadwal →
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-surface border border-outline-variant rounded-md p-8 text-center">
                <p class="font-title text-title-md text-on-surface">Pelabuhan tidak ditemukan</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-1">Tidak ditemukan data pelabuhan yang sesuai dengan pencarian Anda.</p>
            </div>
        @endforelse
    </section>

</div>
@endsection
