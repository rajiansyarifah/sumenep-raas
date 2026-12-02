@extends('layouts.public')

@section('title', 'Jadwal Keberangkatan Kapal')

@section('content')
<div class="max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-lg py-8 flex flex-col gap-gutter-lg">

    <!-- Page Header & Breadcrumb -->
    <div class="border-b border-outline-variant pb-6 flex flex-col gap-2">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('beranda') }}" class="hover:text-primary">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="text-on-surface font-semibold">Jadwal Keberangkatan Kapal</span>
        </nav>
        <h1 class="font-headline text-headline-lg text-on-surface">
            Jadwal Keberangkatan Kapal Kabupaten Sumenep
        </h1>
        <p class="font-body text-body-md text-on-surface-variant max-w-3xl">
            Informasi jam keberangkatan, estimasi kedatangan, hari operasi, dan status operasional kapal penyeberangan serta perintis antar-pulau.
        </p>
    </div>

    <!-- Filter Controls -->
    <section aria-label="Filter Jadwal" class="bg-surface border border-outline-variant rounded-md p-5">
        <form action="{{ route('jadwal') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-gutter-md items-end">
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Cari Kapal atau Rute</span>
                <div class="relative flex items-center">
                    <span aria-hidden="true" class="absolute left-3 text-on-surface-variant pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama kapal atau rute..."
                           class="w-full h-10 pl-9 pr-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md placeholder:text-on-surface-variant focus:border-secondary focus:ring-1 focus:ring-secondary">
                </div>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Pelabuhan Asal</span>
                <select name="asal_id" class="h-10 px-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                    <option value="">Semua Pelabuhan Asal</option>
                    @foreach($pelabahans as $p)
                        <option value="{{ $p->id }}" {{ request('asal_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_pelabuhan }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Pelabuhan Tujuan</span>
                <select name="tujuan_id" class="h-10 px-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                    <option value="">Semua Pelabuhan Tujuan</option>
                    @foreach($pelabahans as $p)
                        <option value="{{ $p->id }}" {{ request('tujuan_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_pelabuhan }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Status Operasional</span>
                <select name="status" class="h-10 px-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                    <option value="">Semua Status</option>
                    <option value="Beroperasi" {{ request('status') == 'Beroperasi' ? 'selected' : '' }}>Beroperasi</option>
                    <option value="Jadwal Berubah" {{ request('status') == 'Jadwal Berubah' ? 'selected' : '' }}>Jadwal Berubah</option>
                    <option value="Dalam Perbaikan" {{ request('status') == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                    <option value="Tidak Beroperasi" {{ request('status') == 'Tidak Beroperasi' ? 'selected' : '' }}>Tidak Beroperasi</option>
                </select>
            </label>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 h-10 inline-flex items-center justify-center gap-2 px-4 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-secondary transition-colors duration-state-change">
                    <i data-lucide="filter" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Terapkan</span>
                </button>
                @if(request()->hasAny(['q', 'asal_id', 'tujuan_id', 'wilayah_id', 'status']))
                    <a href="{{ route('jadwal') }}" class="h-10 inline-flex items-center justify-center px-3 rounded border border-outline bg-surface text-primary font-label text-label-lg hover:bg-surface-container transition-colors duration-state-change" title="Reset Filter">
                        <i data-lucide="rotate-ccw" class="w-4 h-4" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Schedule Table -->
    <section aria-label="Daftar Jadwal Keberangkatan">
        <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Berangkat</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Estimasi Tiba</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Pelabuhan Asal</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Pelabuhan Tujuan</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Nama Kapal</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Hari Operasi</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse($jadwals as $j)
                            @php
                                $status = $j->status ?? 'Beroperasi';
                                $badgeClass = match($status) {
                                    'Beroperasi', 'Terjadwal' => 'bg-success-container text-on-success-container',
                                    'Jadwal Berubah', 'Siaga Cuaca', 'Dalam Perbaikan' => 'bg-warning-container text-on-warning-container',
                                    default => 'bg-danger-container text-on-danger-container',
                                };
                                $dotClass = match($status) {
                                    'Beroperasi', 'Terjadwal' => 'bg-success',
                                    'Jadwal Berubah', 'Siaga Cuaca', 'Dalam Perbaikan' => 'bg-warning',
                                    default => 'bg-danger',
                                };
                            @endphp
                            <tr class="hover:bg-background transition-colors duration-state-change">
                                <td class="px-4 py-3.5 font-mono text-mono-sm text-on-surface tabular-nums whitespace-nowrap">
                                    {{ substr($j->jam_keberangkatan, 0, 5) }} WIB
                                </td>
                                <td class="px-4 py-3.5 font-mono text-mono-sm text-on-surface-variant tabular-nums whitespace-nowrap">
                                    {{ $j->jam_kedatangan ? substr($j->jam_kedatangan, 0, 5) . ' WIB' : '-' }}
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-md text-on-surface">
                                    {{ $j->lintasan->pelabuhanAsal->nama_pelabuhan ?? ($j->lintasan->nama_lintasan ?? $j->rute) }}
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-md text-on-surface">
                                    {{ $j->lintasan->pelabuhanTujuan->nama_pelabuhan ?? '-' }}
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-md text-on-surface font-semibold">
                                    {{ $j->armada->nama_kapal ?? $j->nama_kapal }}
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-sm text-on-surface-variant">
                                    {{ $j->hari_operasional ?? 'Reguler' }}
                                    @if($j->tanggal_keberangkatan)
                                        <span class="block text-xs text-on-surface-variant tabular-nums">
                                            {{ \Carbon\Carbon::parse($j->tanggal_keberangkatan)->translatedFormat('d M Y') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded {{ $badgeClass }} font-label text-label-md">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}" aria-hidden="true"></span>
                                        <span>{{ $status }}</span>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center">
                                    <p class="font-title text-title-md text-on-surface">Tidak ada jadwal yang sesuai</p>
                                    <p class="font-body text-body-sm text-on-surface-variant mt-1">Ubah kata kunci pencarian atau pilih ulang pelabuhan asal dan status operasional.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 bg-surface-container border-t border-outline-variant flex flex-wrap items-center justify-between gap-2">
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums">Menampilkan {{ $jadwals->count() }} jadwal pelayaran</span>
                <span class="font-body text-body-sm text-on-surface-variant">Seluruh waktu dalam Waktu Indonesia Barat (WIB)</span>
            </div>
        </div>
    </section>

    <!-- Safety Notice -->
    <section class="bg-surface border border-outline-variant rounded-md p-5 flex items-start gap-3">
        <i data-lucide="info" class="w-5 h-5 text-secondary shrink-0 mt-0.5" aria-hidden="true"></i>
        <div class="flex flex-col gap-1">
            <h2 class="font-title text-title-md text-on-surface">Catatan Keselamatan Pelayaran</h2>
            <p class="font-body text-body-sm text-on-surface-variant">
                Jadwal keberangkatan kapal dapat berubah sewaktu-waktu menyesuaikan kondisi cuaca perairan dan rekomendasi Syahbandar setempat. Penumpang dimohon hadir di pelabuhan minimal 60 menit sebelum waktu keberangkatan.
            </p>
        </div>
    </section>

</div>
@endsection
