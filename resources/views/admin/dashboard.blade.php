@extends('admin.layouts.app')

@section('title', 'Ringkasan Operasional')

@section('content')

<!-- Page Heading + Primary Action -->
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="font-headline text-headline-lg text-on-surface">Ringkasan Sistem Transportasi Laut</h1>
        <p class="font-body text-body-md text-on-surface-variant mt-1">
            Pantau data master pelabuhan, armada kapal, dan kelola jadwal keberangkatan operasional.
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.armada.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded border border-outline bg-surface text-on-surface font-label text-label-lg hover:bg-surface-container transition-colors duration-state-change">
            <i data-lucide="ship" class="w-4 h-4" aria-hidden="true"></i>
            <span>Tambah Armada</span>
        </a>
        <a href="{{ route('admin.jadwal-kapal.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-secondary transition-colors duration-state-change">
            <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
            <span>Tambah Jadwal</span>
        </a>
    </div>
</div>

<!-- Overview Metric Grid -->
<section aria-label="Statistik Data Master" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-gutter-md">
    <article class="bg-surface border border-outline-variant rounded-md p-4 flex flex-col gap-1.5">
        <span class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Kepulauan</span>
        <p class="font-headline text-headline-md text-on-surface tabular-nums">{{ $stats['totalWilayah'] }}</p>
        <span class="font-body text-body-sm text-on-surface-variant">Wilayah aktif</span>
    </article>

    <article class="bg-surface border border-outline-variant rounded-md p-4 flex flex-col gap-1.5">
        <span class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Pelabuhan</span>
        <p class="font-headline text-headline-md text-on-surface tabular-nums">{{ $stats['totalPelabuhan'] }}</p>
        <span class="font-body text-body-sm text-on-surface-variant">Terdaftar</span>
    </article>

    <article class="bg-surface border border-outline-variant rounded-md p-4 flex flex-col gap-1.5">
        <span class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Lintasan</span>
        <p class="font-headline text-headline-md text-on-surface tabular-nums">{{ $stats['totalLintasan'] }}</p>
        <span class="font-body text-body-sm text-on-surface-variant">Rute antarpulau</span>
    </article>

    <article class="bg-surface border border-outline-variant rounded-md p-4 flex flex-col gap-1.5">
        <span class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Armada</span>
        <p class="font-headline text-headline-md text-on-surface tabular-nums">{{ $stats['totalArmada'] }}</p>
        <span class="font-body text-body-sm text-success tabular-nums">{{ $stats['armadaBeroperasi'] }} operasi • {{ $stats['armadaPerbaikan'] }} dok</span>
    </article>

    <article class="bg-surface border border-outline-variant rounded-md p-4 flex flex-col gap-1.5">
        <span class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Jadwal</span>
        <p class="font-headline text-headline-md text-on-surface tabular-nums">{{ $stats['totalJadwal'] }}</p>
        <span class="font-body text-body-sm text-on-surface-variant">Keberangkatan</span>
    </article>

    <article class="bg-surface border border-outline-variant rounded-md p-4 flex flex-col gap-1.5">
        <span class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Pesan Masuk</span>
        <p class="font-headline text-headline-md text-on-surface tabular-nums">{{ $stats['totalPesan'] }}</p>
        <span class="font-body text-body-sm text-on-surface-variant">Laporan publik</span>
    </article>
</section>

<!-- Analytics Charts -->
<section class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
    <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between gap-2">
            <h2 class="font-headline text-title-md text-on-surface">Status Operasional Armada</h2>
            <span class="px-2.5 py-0.5 rounded bg-secondary-container text-on-secondary-container font-label text-label-md tabular-nums">
                {{ $stats['totalArmada'] }} Kapal
            </span>
        </div>
        <div class="p-5 flex flex-col items-center">
            <div class="w-full max-w-[240px]">
                <canvas id="statusArmadaChart"></canvas>
            </div>
            <div class="flex flex-wrap justify-center gap-4 mt-4 font-body text-body-sm text-on-surface-variant">
                <span class="inline-flex items-center gap-1.5 tabular-nums">
                    <span class="w-2.5 h-2.5 rounded-full bg-success"></span>
                    Beroperasi ({{ $stats['armadaBeroperasi'] }})
                </span>
                <span class="inline-flex items-center gap-1.5 tabular-nums">
                    <span class="w-2.5 h-2.5 rounded-full bg-warning"></span>
                    Perbaikan ({{ $stats['armadaPerbaikan'] }})
                </span>
                <span class="inline-flex items-center gap-1.5 tabular-nums">
                    <span class="w-2.5 h-2.5 rounded-full bg-secondary"></span>
                    Berubah ({{ $stats['armadaBerubah'] }})
                </span>
                <span class="inline-flex items-center gap-1.5 tabular-nums">
                    <span class="w-2.5 h-2.5 rounded-full bg-danger"></span>
                    Tidak Aktif ({{ $stats['armadaTidakAktif'] }})
                </span>
            </div>
        </div>
    </div>

    <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
        <div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between gap-2">
            <h2 class="font-headline text-title-md text-on-surface">Komposisi Jenis Armada</h2>
            <span class="px-2.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label text-label-md">
                Tipe Kapal
            </span>
        </div>
        <div class="p-5">
            <div class="w-full h-[250px]">
                <canvas id="jenisKapalChart"></canvas>
            </div>
        </div>
    </div>
</section>

<!-- Schedule Management Table & Islands List -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
    <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md overflow-hidden">
        <div class="p-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-headline text-title-lg text-on-surface">Jadwal Keberangkatan Terkini</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Daftar jadwal keberangkatan yang ditampilkan pada portal publik.</p>
            </div>
            <a href="{{ route('admin.jadwal-kapal.index') }}" class="px-3 py-1.5 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:bg-surface-container">
                Kelola Semua →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container border-b border-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Jam</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Lintasan</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Kapal</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse($jadwalTerbaru as $j)
                        @php
                            $status = $j->status ?? 'Beroperasi';
                            $badgeClass = match($status) {
                                'Beroperasi', 'Terjadwal' => 'bg-success-container text-on-success-container',
                                'Jadwal Berubah', 'Dalam Perbaikan' => 'bg-warning-container text-on-warning-container',
                                default => 'bg-danger-container text-on-danger-container',
                            };
                        @endphp
                        <tr class="hover:bg-background transition-colors duration-state-change">
                            <td class="px-4 py-3.5 font-mono text-mono-sm text-on-surface tabular-nums whitespace-nowrap">
                                {{ substr($j->jam_keberangkatan, 0, 5) }} WIB
                            </td>
                            <td class="px-4 py-3.5 font-body text-body-md text-on-surface">
                                {{ $j->lintasan->nama_lintasan ?? $j->rute }}
                            </td>
                            <td class="px-4 py-3.5 font-body text-body-md text-on-surface font-semibold">
                                {{ $j->armada->nama_kapal ?? $j->nama_kapal }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded {{ $badgeClass }} font-label text-label-md">
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center font-body text-body-sm text-on-surface-variant">
                                Belum ada jadwal pelayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="lg:col-span-4 bg-surface border border-outline-variant rounded-md overflow-hidden">
        <div class="p-4 border-b border-outline-variant flex items-center justify-between gap-2">
            <h2 class="font-headline text-title-lg text-on-surface">Wilayah Kepulauan</h2>
            <a href="{{ route('admin.wilayah.index') }}" class="font-label text-label-md text-secondary hover:text-primary">
                Lihat Semua →
            </a>
        </div>
        <div class="p-4 flex flex-col gap-2.5">
            @foreach($wilayahList as $w)
                <div class="p-3 rounded border border-outline-variant bg-background flex items-center justify-between gap-2">
                    <div>
                        <p class="font-label text-label-lg text-on-surface">{{ $w->nama_wilayah }}</p>
                        <p class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $w->pelabahans_count }} Pelabuhan Terdaftar</p>
                    </div>
                    <a href="{{ route('admin.wilayah.edit', $w->id) }}" class="px-2.5 py-1 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:bg-surface-container">
                        Ubah
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var ctxStatus = document.getElementById('statusArmadaChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($chartData['statusLabels']) !!},
            datasets: [{
                data: {!! json_encode($chartData['statusValues']) !!},
                backgroundColor: ['#15803D', '#D97706', '#256D9B', '#DC2626'],
                borderWidth: 2,
                borderColor: '#FFFFFF'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            cutout: '68%'
        }
    });

    var ctxJenis = document.getElementById('jenisKapalChart').getContext('2d');
    new Chart(ctxJenis, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($chartData['jenisKapal'])) !!},
            datasets: [{
                label: 'Jumlah Kapal',
                data: {!! json_encode(array_values($chartData['jenisKapal'])) !!},
                backgroundColor: '#12304A',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            plugins: { legend: { display: false } }
        }
    });
});
</script>
@endpush

@endsection
