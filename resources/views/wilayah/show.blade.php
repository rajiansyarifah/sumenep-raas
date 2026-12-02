@extends('layouts.public')

@section('title', $wilayah->nama_wilayah)

@section('content')
<div class="max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-lg py-8 flex flex-col gap-gutter-xl">

    <!-- Page Header & Breadcrumb -->
    <div class="border-b border-outline-variant pb-6 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('wilayah') }}" class="hover:text-primary">Wilayah Kepulauan</a>
            <span aria-hidden="true">/</span>
            <span class="text-on-surface font-semibold">{{ $wilayah->nama_wilayah }}</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-on-surface">{{ $wilayah->nama_wilayah }}</h1>
        <p class="font-body text-body-md text-on-surface-variant max-w-3xl">
            {{ $wilayah->deskripsi ?? 'Informasi lengkap simpul transportasi laut, pelabuhan, lintasan, armada, dan jadwal keberangkatan untuk wilayah ini.' }}
        </p>
    </div>

    <!-- Pelabuhan di Wilayah Ini -->
    <section class="flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <h2 class="font-headline text-headline-md text-on-surface">
                Pelabuhan di {{ $wilayah->nama_wilayah }} ({{ $wilayah->pelabahans->count() }})
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
            @forelse($wilayah->pelabahans as $p)
                <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="font-title text-title-md text-on-surface">{{ $p->nama_pelabuhan }}</h3>
                        <span class="px-2 py-0.5 rounded font-label text-label-md {{ $p->status == 'Aktif' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                            {{ $p->status }}
                        </span>
                    </div>
                    <p class="font-body text-body-sm text-secondary flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 shrink-0" aria-hidden="true"></i>
                        <span>{{ $p->lokasi ?? 'Kabupaten Sumenep' }}</span>
                    </p>
                    <p class="font-body text-body-sm text-on-surface-variant">
                        {{ $p->deskripsi ?? 'Dermaga sandar penyeberangan kapal penumpang dan logistik kepulauan.' }}
                    </p>
                </article>
            @empty
                <div class="col-span-full bg-surface border border-outline-variant rounded-md p-6 font-body text-body-md text-on-surface-variant">
                    Belum ada pelabuhan yang terdaftar di wilayah ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Lintasan / Rute Terhubung -->
    <section class="flex flex-col gap-4">
        <h2 class="font-headline text-headline-md text-on-surface">
            Lintasan Rute Penyeberangan ({{ $lintasans->count() }})
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
            @forelse($lintasans as $l)
                <article class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4">
                    <div class="flex flex-col gap-2">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-title text-title-md text-on-surface">{{ $l->nama_lintasan }}</h3>
                            <span class="px-2 py-0.5 rounded font-label text-label-md {{ $l->status == 'Aktif' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                {{ $l->status }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 font-mono text-mono-sm text-on-surface-variant tabular-nums">
                            <span>{{ $l->estimasi_waktu ?? '-' }}</span>
                            @if($l->jarak)
                                <span>• {{ $l->jarak }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="pt-3 border-t border-outline-variant flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface-variant">Armada Pelayaran:</span>
                        <div class="flex flex-wrap gap-1.5">
                            @forelse($l->armadas as $armada)
                                <span class="px-2 py-0.5 rounded bg-surface-container border border-outline-variant font-body text-body-sm text-on-surface">
                                    {{ $armada->nama_kapal }}
                                </span>
                            @empty
                                <span class="font-body text-body-sm text-on-surface-variant">Belum ditentukan</span>
                            @endforelse
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-surface border border-outline-variant rounded-md p-6 font-body text-body-md text-on-surface-variant">
                    Belum ada lintasan rute terhubung untuk wilayah ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Jadwal Keberangkatan -->
    <section class="flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-headline text-headline-md text-on-surface">
                Jadwal Keberangkatan Terkini ({{ $jadwals->count() }})
            </h2>
            <a href="{{ route('jadwal') }}" class="font-label text-label-lg text-secondary hover:text-primary">
                Semua Jadwal Sumenep →
            </a>
        </div>

        <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Armada Kapal</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Lintasan</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Hari &amp; Waktu</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse($jadwals as $j)
                            <tr class="hover:bg-background transition-colors duration-state-change">
                                <td class="px-4 py-3.5 font-body text-body-md text-on-surface font-semibold">
                                    {{ $j->armada->nama_kapal ?? $j->nama_kapal }}
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-md text-on-surface">
                                    {{ $j->lintasan->nama_lintasan ?? $j->rute }}
                                </td>
                                <td class="px-4 py-3.5 font-mono text-mono-sm text-on-surface tabular-nums">
                                    {{ $j->hari_operasional ?? 'Reguler' }} • {{ substr($j->jam_keberangkatan, 0, 5) }} WIB
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded font-label text-label-md {{ ($j->status == 'Beroperasi' || $j->status == 'Terjadwal') ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                                        {{ $j->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-sm text-on-surface-variant">
                                    {{ $j->keterangan ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center font-body text-body-md text-on-surface-variant">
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
