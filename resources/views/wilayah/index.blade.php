@extends('layouts.public')

@section('title', 'Wilayah Kepulauan')

@section('content')
<!-- Page Header -->
<x-page-header
    eyebrow="Cakupan Layanan"
    icon="map"
    title="Wilayah Kepulauan Kabupaten Sumenep"
    subtitle="Daftar pulau dan kawasan layanan transportasi laut terpadu di lingkungan Pemerintah Kabupaten Sumenep."
    :breadcrumbs="[['label' => 'Wilayah Kepulauan']]"
    stat-label="Wilayah Aktif"
    :stat-value="$wilayahs->count() . ' Pulau / Kawasan'"
    action-label="Cek Jadwal"
    :action-url="route('jadwal')"
/>

<div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-6">

    <!-- Search Bar -->
    <section aria-label="Cari Wilayah" class="bg-white border border-slate-200/90 rounded-xl p-5 shadow-sm">
        <form action="{{ route('wilayah') }}" method="GET" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
            <label class="flex-1 flex flex-col gap-1.5">
                <span class="text-xs font-semibold text-slate-700">Cari Pulau atau Wilayah</span>
                <div class="relative flex items-center">
                    <span aria-hidden="true" class="absolute left-3 text-slate-400 pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Contoh: Raas, Kangean, Sapudi..."
                           class="w-full h-10 pl-9 pr-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm placeholder:text-slate-400 focus:border-ocean focus:ring-1 focus:ring-ocean">
                </div>
            </label>
            <div class="flex items-center gap-2">
                <button type="submit" class="h-10 inline-flex items-center justify-center gap-2 px-5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-ocean transition-colors">
                    <span>Cari Wilayah</span>
                </button>
                @if(request('q'))
                    <a href="{{ route('wilayah') }}" class="h-10 inline-flex items-center justify-center px-4 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Islands Grid (4-col balanced grid on desktop) -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse($wilayahs as $w)
            <a href="{{ route('wilayah.show', $w->slug) }}" class="card-hover group bg-white border border-slate-200/90 rounded-xl p-5 flex flex-col justify-between gap-4 shadow-sm hover:border-ocean/50">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-ocean text-xs font-semibold tabular-nums">
                            {{ $w->pelabahans->count() }} Pelabuhan
                        </span>
                        <i data-lucide="map-pin" class="w-4 h-4 text-slate-400 group-hover:text-ocean transition-colors" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">{{ $w->nama_wilayah }}</h2>
                        <p class="text-sm text-slate-600 mt-1.5 line-clamp-3">
                            {{ $w->deskripsi ?? 'Wilayah kepulauan dengan layanan simpul transportasi laut terpadu Kabupaten Sumenep.' }}
                        </p>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-ocean group-hover:text-navy">
                    <span>Lihat Detail Rute</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white border border-slate-200/90 rounded-xl p-8 text-center shadow-sm">
                <p class="text-base font-semibold text-slate-900">Wilayah tidak ditemukan</p>
                <p class="text-sm text-slate-500 mt-1">Belum ada data wilayah yang sesuai dengan kata kunci pencarian Anda.</p>
            </div>
        @endforelse
    </section>

</div>
@endsection
