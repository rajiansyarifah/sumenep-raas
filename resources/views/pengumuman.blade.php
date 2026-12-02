@extends('layouts.public')

@section('title', 'Pengumuman Resmi')

@section('content')
<!-- Page Header -->
<x-page-header
    eyebrow="Pemberitahuan Resmi"
    icon="megaphone"
    title="Pengumuman Resmi & Cuaca Maritim"
    subtitle="Pemberitahuan resmi terkait penyesuaian jadwal kapal, kondisi cuaca perairan BMKG, dan operasional pelabuhan di Kabupaten Sumenep."
    :breadcrumbs="[['label' => 'Pengumuman']]"
    stat-label="Total Pemberitahuan"
    :stat-value="$pengumumans->count() . ' Pengumuman'"
    action-label="Cek Jadwal"
    :action-url="route('jadwal')"
/>

<div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-6">

    <!-- Pengumuman Grid -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($pengumumans as $pengumuman)
            <article class="card-hover group bg-white border border-slate-200/90 rounded-xl overflow-hidden flex flex-col shadow-sm hover:border-ocean/50">
                @if($pengumuman->gambar)
                    <div class="h-44 overflow-hidden">
                        <img src="{{ asset('storage/'.$pengumuman->gambar) }}" alt="{{ $pengumuman->judul }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>
                @else
                    <div class="w-full h-44 bg-slate-50 border-b border-slate-200/80 flex items-center justify-center text-slate-400">
                        <i data-lucide="megaphone" class="w-9 h-9" aria-hidden="true"></i>
                    </div>
                @endif
                <div class="p-5 flex-1 flex flex-col gap-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-ocean text-xs font-semibold">
                            {{ $pengumuman->kategori ?: 'Pengumuman' }}
                        </span>
                        <time class="text-xs text-slate-500 tabular-nums">
                            {{ $pengumuman->created_at->translatedFormat('d F Y') }}
                        </time>
                    </div>
                    <h2 class="text-base font-bold text-slate-900">{{ $pengumuman->judul }}</h2>
                    <p class="text-sm text-slate-600 line-clamp-4">
                        {{ $pengumuman->isi }}
                    </p>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white border border-slate-200/90 rounded-xl p-8 text-center shadow-sm">
                <p class="text-base font-semibold text-slate-900">Belum Ada Pengumuman</p>
                <p class="text-sm text-slate-500 mt-1">Pengumuman terbaru akan ditampilkan di halaman ini.</p>
            </div>
        @endforelse
    </section>

    <!-- Notice -->
    <section class="bg-white border border-slate-200/90 rounded-xl p-5 shadow-sm flex items-start gap-3">
        <i data-lucide="info" class="w-5 h-5 text-ocean shrink-0 mt-0.5" aria-hidden="true"></i>
        <div class="flex flex-col gap-1">
            <h2 class="text-sm font-bold text-slate-900">Pantau Pemberitahuan Secara Berkala</h2>
            <p class="text-sm text-slate-600">
                Selalu periksa pengumuman terbaru sebelum melakukan perjalanan agar Anda mengetahui perubahan jadwal atau kondisi cuaca maritim terkini.
            </p>
        </div>
    </section>

</div>
@endsection
