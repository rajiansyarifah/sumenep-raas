@extends('layouts.public')

@section('title', 'Rute & Lintasan Maritim')

@section('content')
<div class="max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-lg py-8 flex flex-col gap-gutter-lg">

    <!-- Page Header & Breadcrumb -->
    <div class="border-b border-outline-variant pb-6 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-on-surface font-semibold">Rute &amp; Lintasan</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-on-surface">
            Lintasan Rute Antarpulau Kabupaten Sumenep
        </h1>
        <p class="font-body text-body-md text-on-surface-variant max-w-3xl">
            Daftar lengkap rute pelayaran laut antarpelabuhan, jarak tempuh mil laut, estimasi waktu perjalanan, dan armada kapal yang melayani.
        </p>
    </div>

    <!-- Lintasan Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
        @forelse($lintasans as $l)
            @php
                $badgeClass = match($l->status) {
                    'Aktif' => 'bg-success-container text-on-success-container',
                    'Beroperasi Terbatas' => 'bg-warning-container text-on-warning-container',
                    default => 'bg-danger-container text-on-danger-container',
                };
            @endphp
            <article class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded bg-secondary-container text-on-secondary-container font-mono text-mono-sm tabular-nums">
                            {{ $l->estimasi_waktu ?? '-' }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded {{ $badgeClass }} font-label text-label-md">
                            {{ $l->status }}
                        </span>
                    </div>

                    <h2 class="font-headline text-title-lg text-on-surface">{{ $l->nama_lintasan }}</h2>

                    <div class="bg-surface-container border border-outline-variant rounded p-3 flex flex-col gap-2">
                        <div>
                            <span class="font-label text-label-md text-on-surface-variant block">Pelabuhan Asal</span>
                            <span class="font-body text-body-md text-on-surface font-semibold">
                                {{ $l->pelabuhanAsal->nama_pelabuhan ?? '-' }}
                                @if($l->pelabuhanAsal?->wilayah)
                                    ({{ $l->pelabuhanAsal->wilayah->nama_wilayah }})
                                @endif
                            </span>
                        </div>
                        <div>
                            <span class="font-label text-label-md text-on-surface-variant block">Pelabuhan Tujuan</span>
                            <span class="font-body text-body-md text-on-surface font-semibold">
                                {{ $l->pelabuhanTujuan->nama_pelabuhan ?? '-' }}
                                @if($l->pelabuhanTujuan?->wilayah)
                                    ({{ $l->pelabuhanTujuan->wilayah->nama_wilayah }})
                                @endif
                            </span>
                        </div>
                        @if($l->jarak)
                            <div class="pt-1 border-t border-outline-variant font-mono text-mono-sm text-secondary tabular-nums">
                                Jarak Tempuh: {{ $l->jarak }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="pt-4 border-t border-outline-variant flex flex-col gap-3">
                    <div>
                        <span class="font-label text-label-md text-on-surface-variant block mb-1.5">Armada yang Melayani</span>
                        <div class="flex flex-wrap gap-1.5">
                            @forelse($l->armadas as $armada)
                                <span class="px-2 py-0.5 rounded bg-surface-container border border-outline-variant font-body text-body-sm text-on-surface">
                                    {{ $armada->nama_kapal }}
                                </span>
                            @empty
                                <span class="font-body text-body-sm text-on-surface-variant">Kapal Penyeberangan Reguler</span>
                            @endforelse
                        </div>
                    </div>

                    <a href="{{ route('jadwal', ['q' => $l->nama_lintasan]) }}" class="font-label text-label-md text-secondary hover:text-primary text-right">
                        Lihat Jadwal Lintasan Ini →
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-surface border border-outline-variant rounded-md p-8 text-center">
                <p class="font-title text-title-md text-on-surface">Belum ada lintasan terdaftar</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-1">Data lintasan rute antarpulau belum tersedia saat ini.</p>
            </div>
        @endforelse
    </section>

</div>
@endsection
