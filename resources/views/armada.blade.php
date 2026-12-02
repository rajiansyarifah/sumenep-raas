@extends('layouts.public')

@section('title', 'Armada Kapal')

@section('content')
<div class="max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-lg py-8 flex flex-col gap-gutter-lg">

    <!-- Page Header & Breadcrumb -->
    <div class="border-b border-outline-variant pb-6 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-on-surface font-semibold">Armada Kapal</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-on-surface">
            Armada Transportasi Laut Kabupaten Sumenep
        </h1>
        <p class="font-body text-body-md text-on-surface-variant max-w-3xl">
            Daftar kapal ferry Ro-Pax, kapal cepat ekspres, dan kapal perintis yang melayani rute penyeberangan antar-pulau di Kabupaten Sumenep.
        </p>
    </div>

    <!-- Filter Bar -->
    <section aria-label="Filter Armada" class="bg-surface border border-outline-variant rounded-md p-5">
        <form action="{{ route('armada') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md items-end">
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Cari Nama Kapal atau Operator</span>
                <div class="relative flex items-center">
                    <span aria-hidden="true" class="absolute left-3 text-on-surface-variant pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Ketik nama kapal, tipe, atau operator..."
                           class="w-full h-10 pl-9 pr-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                </div>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Status Operasional</span>
                <select name="status" class="h-10 px-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                    <option value="">Semua Status</option>
                    <option value="Beroperasi" {{ request('status') == 'Beroperasi' ? 'selected' : '' }}>Beroperasi</option>
                    <option value="Dalam Perbaikan" {{ request('status') == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                    <option value="Jadwal Berubah" {{ request('status') == 'Jadwal Berubah' ? 'selected' : '' }}>Jadwal Berubah</option>
                    <option value="Tidak Beroperasi" {{ request('status') == 'Tidak Beroperasi' ? 'selected' : '' }}>Tidak Beroperasi</option>
                </select>
            </label>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 h-10 inline-flex items-center justify-center gap-2 px-5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-secondary transition-colors duration-state-change">
                    <span>Terapkan Filter</span>
                </button>
                @if(request()->hasAny(['q', 'status', 'jenis_kapal']))
                    <a href="{{ route('armada') }}" class="h-10 inline-flex items-center justify-center px-4 rounded border border-outline bg-surface text-primary font-label text-label-lg hover:bg-surface-container">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Armada Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
        @forelse($armadas as $a)
            @php
                $badgeClass = match($a->status) {
                    'Beroperasi' => 'bg-success-container text-on-success-container',
                    'Dalam Perbaikan', 'Jadwal Berubah' => 'bg-warning-container text-on-warning-container',
                    default => 'bg-danger-container text-on-danger-container',
                };
            @endphp
            <article class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="font-headline text-title-lg text-on-surface">{{ $a->nama_kapal }}</h2>
                            <p class="font-label text-label-md text-secondary mt-0.5">{{ $a->operator_pemilik ?? 'Operator Maritim' }}</p>
                        </div>
                        <span class="shrink-0 px-2.5 py-0.5 rounded {{ $badgeClass }} font-label text-label-md">
                            {{ $a->status }}
                        </span>
                    </div>

                    <p class="font-body text-body-sm text-on-surface-variant">
                        Tipe Armada: <strong class="text-on-surface">{{ $a->jenis_kapal ?? 'Kapal Penyeberangan' }}</strong>
                    </p>

                    <div class="grid grid-cols-2 gap-3 bg-surface-container border border-outline-variant rounded p-3">
                        <div>
                            <span class="font-label text-label-md text-on-surface-variant block">Penumpang</span>
                            <span class="font-headline text-title-md text-primary tabular-nums">{{ number_format($a->kapasitas_penumpang ?? 0) }} Org</span>
                        </div>
                        <div>
                            <span class="font-label text-label-md text-on-surface-variant block">Kendaraan</span>
                            <span class="font-headline text-title-md text-primary tabular-nums">{{ number_format($a->kapasitas_kendaraan ?? 0) }} Unit</span>
                        </div>
                    </div>

                    <p class="font-body text-body-sm text-on-surface-variant">
                        {{ $a->keterangan ?? 'Armada resmi transportasi laut kepulauan Kabupaten Sumenep.' }}
                    </p>
                </div>

                @if($a->lintasans && $a->lintasans->count() > 0)
                    <div class="pt-3 border-t border-outline-variant">
                        <span class="font-label text-label-md text-on-surface-variant block mb-1.5">Lintasan Dilayani:</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($a->lintasans as $l)
                                <span class="px-2 py-0.5 rounded bg-primary-container text-on-primary-container font-body text-body-sm">
                                    {{ $l->nama_lintasan }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>
        @empty
            <div class="col-span-full bg-surface border border-outline-variant rounded-md p-8 text-center">
                <p class="font-title text-title-md text-on-surface">Armada tidak ditemukan</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-1">Belum ada data armada kapal yang sesuai dengan pencarian Anda.</p>
            </div>
        @endforelse
    </section>

</div>
@endsection
