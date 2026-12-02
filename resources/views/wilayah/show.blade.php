@extends('layouts.public')

@section('title', $wilayah->nama_wilayah)

@section('content')
<!-- Page Header -->
<x-page-header
    eyebrow="Detail Wilayah"
    icon="map-pin"
    :title="$wilayah->nama_wilayah"
    :subtitle="$wilayah->deskripsi ?? 'Informasi lengkap simpul transportasi laut, pelabuhan, lintasan, armada, dan jadwal keberangkatan untuk wilayah ini.'"
    :breadcrumbs="[['label' => 'Wilayah Kepulauan', 'url' => route('wilayah')], ['label' => $wilayah->nama_wilayah]]"
    stat-label="Simpul Terhubung"
    :stat-value="$wilayah->pelabahans->count() . ' Pelabuhan • ' . $lintasans->count() . ' Lintasan'"
    action-label="Semua Jadwal"
    :action-url="route('jadwal')"
/>

<div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-10">

    <!-- Pelabuhan di Wilayah Ini -->
    <section class="flex flex-col gap-4">
        <h2 class="text-lg font-bold text-slate-900">
            Pelabuhan di {{ $wilayah->nama_wilayah }} ({{ $wilayah->pelabahans->count() }})
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($wilayah->pelabahans as $p)
                <article class="card-hover bg-white border border-slate-200/90 rounded-xl p-5 flex flex-col gap-2.5 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="text-base font-bold text-slate-900">{{ $p->nama_pelabuhan }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $p->status == 'Aktif' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                            {{ $p->status }}
                        </span>
                    </div>
                    <p class="text-xs font-medium text-ocean flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 shrink-0" aria-hidden="true"></i>
                        <span>{{ $p->lokasi ?? 'Kabupaten Sumenep' }}</span>
                    </p>
                    <p class="text-sm text-slate-600">
                        {{ $p->deskripsi ?? 'Dermaga sandar penyeberangan kapal penumpang dan logistik kepulauan.' }}
                    </p>
                </article>
            @empty
                <div class="col-span-full bg-white border border-slate-200/90 rounded-xl p-6 text-sm text-slate-500 shadow-sm">
                    Belum ada pelabuhan yang terdaftar di wilayah ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Lintasan / Rute Terhubung -->
    <section class="flex flex-col gap-4">
        <h2 class="text-lg font-bold text-slate-900">
            Lintasan Rute Penyeberangan ({{ $lintasans->count() }})
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($lintasans as $l)
                <article class="card-hover bg-white border border-slate-200/90 rounded-xl p-5 flex flex-col justify-between gap-4 shadow-sm">
                    <div class="flex flex-col gap-2">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-base font-bold text-slate-900">{{ $l->nama_lintasan }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $l->status == 'Aktif' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                {{ $l->status }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-slate-500 tabular-nums">
                            <span>{{ $l->estimasi_waktu ?? '-' }}</span>
                            @if($l->jarak)
                                <span>• {{ $l->jarak }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                        <span class="text-xs font-semibold text-slate-500">Armada Pelayaran:</span>
                        <div class="flex flex-wrap gap-1.5">
                            @forelse($l->armadas as $armada)
                                <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-xs font-medium text-slate-700">
                                    {{ $armada->nama_kapal }}
                                </span>
                            @empty
                                <span class="text-xs text-slate-400">Belum ditentukan</span>
                            @endforelse
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white border border-slate-200/90 rounded-xl p-6 text-sm text-slate-500 shadow-sm">
                    Belum ada lintasan rute terhubung untuk wilayah ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Jadwal Keberangkatan -->
    <section class="flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-lg font-bold text-slate-900">
                Jadwal Keberangkatan Terkini ({{ $jadwals->count() }})
            </h2>
            <a href="{{ route('jadwal') }}" class="text-sm font-semibold text-ocean hover:text-navy">
                Semua Jadwal Sumenep →
            </a>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Armada Kapal</th>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Lintasan</th>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Hari &amp; Waktu</th>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 text-sm">
                        @forelse($jadwals as $j)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-3.5 font-semibold text-slate-900">
                                    {{ $j->armada->nama_kapal ?? $j->nama_kapal }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">
                                    {{ $j->lintasan->nama_lintasan ?? $j->rute }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-700 tabular-nums">
                                    {{ $j->hari_operasional ?? 'Reguler' }} • {{ substr($j->jam_keberangkatan, 0, 5) }} WIB
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ ($j->status == 'Beroperasi' || $j->status == 'Terjadwal') ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                        {{ $j->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-500">
                                    {{ $j->keterangan ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-sm text-slate-500">
                                    Belum ada jadwal keberangkatan untuk wilayah ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>
@endsection
