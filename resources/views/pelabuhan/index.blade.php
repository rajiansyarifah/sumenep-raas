@extends('layouts.public')

@section('title', 'Informasi Pelabuhan')

@section('content')
<!-- Page Header -->
<x-page-header
    eyebrow="Simpul Transportasi"
    icon="anchor"
    title="Daftar Pelabuhan di Kabupaten Sumenep"
    subtitle="Informasi dermaga sandar, pelabuhan Ro-Ro ferry, dan pelabuhan penyeberangan rakyat di seluruh daratan dan kepulauan Sumenep."
    :breadcrumbs="[['label' => 'Pelabuhan']]"
    stat-label="Pelabuhan Terdaftar"
    :stat-value="$pelabahans->count() . ' Pelabuhan'"
    action-label="Lihat Lintasan"
    :action-url="route('lintasan')"
/>

<div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-6">

    <!-- Filter Bar -->
    <section aria-label="Filter Pelabuhan" class="bg-white border border-slate-200/90 rounded-xl p-5 shadow-sm">
        <form action="{{ route('pelabuhan') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <label class="flex flex-col gap-1.5">
                <span class="text-xs font-semibold text-slate-700">Cari Pelabuhan atau Lokasi</span>
                <div class="relative flex items-center">
                    <span aria-hidden="true" class="absolute left-3 text-slate-400 pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Ketik nama pelabuhan atau lokasi..."
                           class="w-full h-10 pl-9 pr-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                </div>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="text-xs font-semibold text-slate-700">Filter Berdasarkan Pulau</span>
                <select name="wilayah_id" class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    <option value="">Semua Pulau / Wilayah</option>
                    @foreach($wilayahs as $w)
                        <option value="{{ $w->id }}" {{ request('wilayah_id') == $w->id ? 'selected' : '' }}>
                            {{ $w->nama_wilayah }}
                        </option>
                    @endforeach
                </select>
            </label>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 h-10 inline-flex items-center justify-center gap-2 px-5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-ocean transition-colors">
                    <span>Terapkan Filter</span>
                </button>
                @if(request()->hasAny(['q', 'wilayah_id']))
                    <a href="{{ route('pelabuhan') }}" class="h-10 inline-flex items-center justify-center px-4 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Pelabuhan Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($pelabahans as $p)
            @php
                $badgeClass = match($p->status) {
                    'Aktif' => 'bg-success-container text-on-success-container',
                    'Perbaikan' => 'bg-warning-container text-on-warning-container',
                    default => 'bg-danger-container text-on-danger-container',
                };
            @endphp
            <article class="card-hover group bg-white border border-slate-200/90 rounded-xl p-5 flex flex-col justify-between gap-4 shadow-sm hover:border-ocean/50">
                <div class="flex flex-col gap-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-ocean text-xs font-semibold">
                            {{ $p->wilayah->nama_wilayah ?? 'Sumenep' }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full {{ $badgeClass }} text-xs font-semibold">
                            {{ $p->status }}
                        </span>
                    </div>
                    <h2 class="text-base font-bold text-slate-900">{{ $p->nama_pelabuhan }}</h2>
                    <p class="text-xs font-medium text-ocean flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 shrink-0" aria-hidden="true"></i>
                        <span>{{ $p->lokasi ?? 'Kabupaten Sumenep' }}</span>
                    </p>
                    <p class="text-sm text-slate-600 line-clamp-3">
                        {{ $p->deskripsi ?? 'Pelabuhan penyeberangan penumpang dan logistik kepulauan.' }}
                    </p>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                    <span class="text-slate-500 tabular-nums">
                        {{ $p->lintasanAsal->count() + $p->lintasanTujuan->count() }} Lintasan Terhubung
                    </span>
                    <a href="{{ route('jadwal', ['asal_id' => $p->id]) }}" class="font-semibold text-ocean hover:text-navy">
                        Lihat Jadwal →
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white border border-slate-200/90 rounded-xl p-8 text-center shadow-sm">
                <p class="text-base font-semibold text-slate-900">Pelabuhan tidak ditemukan</p>
                <p class="text-sm text-slate-500 mt-1">Tidak ditemukan data pelabuhan yang sesuai dengan pencarian Anda.</p>
            </div>
        @endforelse
    </section>

</div>
@endsection
