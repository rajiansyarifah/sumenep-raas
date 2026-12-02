@extends('layouts.public')

@section('title', 'Jadwal Keberangkatan Kapal')

@section('content')
<!-- Page Header -->
<x-page-header
    eyebrow="Jadwal Pelayaran"
    icon="calendar-clock"
    title="Jadwal Keberangkatan Kapal Kabupaten Sumenep"
    subtitle="Informasi jam keberangkatan, estimasi kedatangan, hari operasi, dan status operasional kapal penyeberangan serta perintis antar-pulau."
    :breadcrumbs="[['label' => 'Jadwal Keberangkatan Kapal']]"
    stat-label="Total Data"
    :stat-value="$jadwals->count() . ' Jadwal Aktif'"
    action-label="Lihat Armada"
    :action-url="route('armada')"
/>

<div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-6">

    <!-- Filter Controls -->
    <section aria-label="Filter Jadwal" class="bg-white border border-slate-200/90 rounded-xl p-5 shadow-sm">
        <form action="{{ route('jadwal') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            <label class="flex flex-col gap-1.5">
                <span class="text-xs font-semibold text-slate-700">Cari Kapal atau Rute</span>
                <div class="relative flex items-center">
                    <span aria-hidden="true" class="absolute left-3 text-slate-400 pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama kapal atau rute..."
                           class="w-full h-10 pl-9 pr-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm placeholder:text-slate-400 focus:border-ocean focus:ring-1 focus:ring-ocean">
                </div>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="text-xs font-semibold text-slate-700">Pelabuhan Asal</span>
                <select name="asal_id" class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    <option value="">Semua Pelabuhan Asal</option>
                    @foreach($pelabahans as $p)
                        <option value="{{ $p->id }}" {{ request('asal_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_pelabuhan }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="text-xs font-semibold text-slate-700">Pelabuhan Tujuan</span>
                <select name="tujuan_id" class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    <option value="">Semua Pelabuhan Tujuan</option>
                    @foreach($pelabahans as $p)
                        <option value="{{ $p->id }}" {{ request('tujuan_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_pelabuhan }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="text-xs font-semibold text-slate-700">Status Operasional</span>
                <select name="status" class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    <option value="">Semua Status</option>
                    <option value="Beroperasi" {{ request('status') == 'Beroperasi' ? 'selected' : '' }}>Beroperasi</option>
                    <option value="Jadwal Berubah" {{ request('status') == 'Jadwal Berubah' ? 'selected' : '' }}>Jadwal Berubah</option>
                    <option value="Dalam Perbaikan" {{ request('status') == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                    <option value="Tidak Beroperasi" {{ request('status') == 'Tidak Beroperasi' ? 'selected' : '' }}>Tidak Beroperasi</option>
                </select>
            </label>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 h-10 inline-flex items-center justify-center gap-2 px-4 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-ocean transition-colors">
                    <i data-lucide="filter" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Terapkan</span>
                </button>
                @if(request()->hasAny(['q', 'asal_id', 'tujuan_id', 'wilayah_id', 'status']))
                    <a href="{{ route('jadwal') }}" class="h-10 inline-flex items-center justify-center px-3 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 transition-colors" title="Reset Filter">
                        <i data-lucide="rotate-ccw" class="w-4 h-4" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Schedule Table -->
    <section aria-label="Daftar Jadwal Keberangkatan">
        <div class="bg-white border border-slate-200/90 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Berangkat</th>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Estimasi Tiba</th>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Pelabuhan Asal</th>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Pelabuhan Tujuan</th>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Kapal</th>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Hari Operasi</th>
                            <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 text-sm">
                        @forelse($jadwals as $j)
                            @php
                                $status = $j->status ?? 'Beroperasi';
                                $isOperating = in_array($status, ['Beroperasi', 'Terjadwal']);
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
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-3.5 font-semibold text-slate-900 tabular-nums whitespace-nowrap">
                                    {{ substr($j->jam_keberangkatan, 0, 5) }} WIB
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 tabular-nums whitespace-nowrap">
                                    {{ $j->jam_kedatangan ? substr($j->jam_kedatangan, 0, 5) . ' WIB' : '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">
                                    {{ $j->lintasan->pelabuhanAsal->nama_pelabuhan ?? ($j->lintasan->nama_lintasan ?? $j->rute) }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">
                                    {{ $j->lintasan->pelabuhanTujuan->nama_pelabuhan ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-slate-900">
                                    {{ $j->armada->nama_kapal ?? $j->nama_kapal }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">
                                    <span class="font-medium text-slate-800">{{ $j->hari_operasional ?? 'Reguler' }}</span>
                                    @if($j->keberangkatan_berikutnya)
                                        @php $isToday = $j->keberangkatan_berikutnya->isToday(); @endphp
                                        <span class="block text-xs tabular-nums mt-0.5 {{ $isToday ? 'text-ocean font-semibold' : 'text-slate-500' }}">
                                            {{ $isToday ? 'Hari ini, ' : 'Berikutnya: ' }}{{ $j->keberangkatan_berikutnya->translatedFormat('d M Y') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $badgeClass }} text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }} {{ $isOperating ? 'animate-pulse' : '' }}" aria-hidden="true"></span>
                                        <span>{{ $status }}</span>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center">
                                    <p class="text-base font-semibold text-slate-900">Tidak ada jadwal yang sesuai</p>
                                    <p class="text-sm text-slate-500 mt-1">Ubah kata kunci pencarian atau pilih ulang pelabuhan asal dan status operasional.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                <span class="tabular-nums font-medium">Menampilkan {{ $jadwals->count() }} jadwal pelayaran</span>
                <span>Seluruh waktu dalam Waktu Indonesia Barat (WIB)</span>
            </div>
        </div>
    </section>

    <!-- Safety Notice -->
    <section class="bg-white border border-slate-200/90 rounded-xl p-5 shadow-sm flex items-start gap-3">
        <i data-lucide="info" class="w-5 h-5 text-ocean shrink-0 mt-0.5" aria-hidden="true"></i>
        <div class="flex flex-col gap-1">
            <h2 class="text-sm font-bold text-slate-900">Catatan Keselamatan Pelayaran</h2>
            <p class="text-sm text-slate-600">
                Jadwal keberangkatan kapal dapat berubah sewaktu-waktu menyesuaikan kondisi cuaca perairan dan rekomendasi Syahbandar setempat. Penumpang dimohon hadir di pelabuhan minimal 60 menit sebelum waktu keberangkatan.
            </p>
        </div>
    </section>

</div>
@endsection
