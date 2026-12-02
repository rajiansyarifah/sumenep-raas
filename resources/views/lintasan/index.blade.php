@extends('layouts.public')

@section('title', 'Rute & Lintasan Maritim')

@section('content')
<!-- Page Header -->
<x-page-header
    eyebrow="Jaringan Rute"
    icon="navigation"
    title="Lintasan Rute Antarpulau Kabupaten Sumenep"
    subtitle="Daftar lengkap rute pelayaran laut antarpelabuhan, jarak tempuh mil laut, estimasi waktu perjalanan, dan armada kapal yang melayani."
    :breadcrumbs="[['label' => 'Rute & Lintasan']]"
    stat-label="Jaringan Rute"
    :stat-value="$lintasans->count() . ' Lintasan'"
    action-label="Cek Jadwal"
    :action-url="route('jadwal')"
/>

<div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Lintasan Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($lintasans as $l)
            @php
                $badgeClass = match($l->status) {
                    'Aktif' => 'bg-success-container text-on-success-container',
                    'Beroperasi Terbatas' => 'bg-warning-container text-on-warning-container',
                    default => 'bg-danger-container text-on-danger-container',
                };
            @endphp
            <article class="card-hover bg-white border border-slate-200/90 rounded-xl p-5 flex flex-col justify-between gap-4 shadow-sm hover:border-ocean/50">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-ocean text-xs font-semibold tabular-nums">
                            {{ $l->estimasi_waktu ?? '-' }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full {{ $badgeClass }} text-xs font-semibold">
                            {{ $l->status }}
                        </span>
                    </div>

                    <h2 class="text-base font-bold text-slate-900">{{ $l->nama_lintasan }}</h2>

                    <div class="bg-slate-50 border border-slate-200/80 rounded-lg p-3.5 flex flex-col gap-2 text-sm">
                        <div>
                            <span class="text-xs font-medium text-slate-500 block">Pelabuhan Asal</span>
                            <span class="font-semibold text-slate-900">
                                {{ $l->pelabuhanAsal->nama_pelabuhan ?? '-' }}
                                @if($l->pelabuhanAsal?->wilayah)
                                    ({{ $l->pelabuhanAsal->wilayah->nama_wilayah }})
                                @endif
                            </span>
                        </div>
                        <div>
                            <span class="text-xs font-medium text-slate-500 block">Pelabuhan Tujuan</span>
                            <span class="font-semibold text-slate-900">
                                {{ $l->pelabuhanTujuan->nama_pelabuhan ?? '-' }}
                                @if($l->pelabuhanTujuan?->wilayah)
                                    ({{ $l->pelabuhanTujuan->wilayah->nama_wilayah }})
                                @endif
                            </span>
                        </div>
                        @if($l->jarak)
                            <div class="pt-1.5 border-t border-slate-200/80 text-xs font-semibold text-ocean tabular-nums">
                                Jarak Tempuh: {{ $l->jarak }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex flex-col gap-3">
                    <div>
                        <span class="text-xs font-semibold text-slate-500 block mb-1.5">Armada yang Melayani</span>
                        <div class="flex flex-wrap gap-1.5">
                            @forelse($l->armadas as $armada)
                                <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-xs font-medium text-slate-700">
                                    {{ $armada->nama_kapal }}
                                </span>
                            @empty
                                <span class="text-xs text-slate-400">Kapal Penyeberangan Reguler</span>
                            @endforelse
                        </div>
                    </div>

                    <a href="{{ route('jadwal', ['q' => $l->nama_lintasan]) }}" class="text-xs font-semibold text-ocean hover:text-navy text-right">
                        Lihat Jadwal Lintasan Ini →
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white border border-slate-200/90 rounded-xl p-8 text-center shadow-sm">
                <p class="text-base font-semibold text-slate-900">Belum ada lintasan terdaftar</p>
                <p class="text-sm text-slate-500 mt-1">Data lintasan rute antarpulau belum tersedia saat ini.</p>
            </div>
        @endforelse
    </section>

</div>
@endsection
