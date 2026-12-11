@extends('layouts.public')

@section('title', 'Beranda — Portal Informasi Transportasi Laut')

@section('content')

<!-- Berita Baru & Pengumuman Terkini (Di Bawah Header) -->
<section class="bg-amber-50 border-b border-amber-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-start sm:items-center gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-600 text-white text-xs font-bold uppercase tracking-wider shrink-0">
                    <i data-lucide="megaphone" class="w-3.5 h-3.5" aria-hidden="true"></i>
                    <span>Berita Baru</span>
                </span>
                @if(isset($pengumumans) && $pengumumans->count() > 0)
                    <p class="text-sm font-medium text-amber-950">
                        <span class="font-bold">{{ $pengumumans->first()->judul ?? 'Pengumuman Operasional' }}:</span>
                        {{ \Illuminate\Support\Str::limit(strip_tags($pengumumans->first()->isi ?? 'Cuaca buruk hari ini kapal tidak bisa berangkat. Harap pantau pembaruan jadwal pelayaran.'), 140) }}
                    </p>
                @else
                    <p class="text-sm font-medium text-amber-950">
                        <span class="font-bold">Peringatan Cuaca Maritim:</span>
                        Cuaca buruk hari ini kapal tidak bisa berangkat pada beberapa lintasan. Harap pantau jadwal dan informasi pelabuhan terbaru.
                    </p>
                @endif
            </div>
            <a href="#informasi-pengumuman" class="inline-flex items-center gap-1 text-xs font-bold text-amber-800 hover:text-amber-950 shrink-0">
                <span>Lihat Selengkapnya</span>
                <i data-lucide="arrow-down" class="w-3.5 h-3.5" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

<!-- Cari Jadwal (Di Bawah Berita Baru) -->
<section class="bg-slate-100 border-b border-slate-200 py-5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('jadwal') }}" method="GET"
              class="bg-white text-slate-900 border border-slate-200 rounded-xl p-5 grid grid-cols-1 md:grid-cols-4 gap-4 items-end shadow-sm">
            <label class="flex flex-col gap-1.5">
                <span class="text-xs font-semibold text-slate-700">Pelabuhan Asal</span>
                <select name="asal_id" class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    <option value="">Semua Pelabuhan Asal</option>
                    @foreach($pelabahans as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_pelabuhan }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="text-xs font-semibold text-slate-700">Pelabuhan Tujuan</span>
                <select name="tujuan_id" class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    <option value="">Semua Pelabuhan Tujuan</option>
                    @foreach($pelabahans as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_pelabuhan }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="text-xs font-semibold text-slate-700">Status Operasional</span>
                <select name="status" class="h-10 px-3 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm focus:border-ocean focus:ring-1 focus:ring-ocean">
                    <option value="">Semua Status Operasi</option>
                    <option value="Beroperasi">Beroperasi</option>
                    <option value="Jadwal Berubah">Jadwal Berubah</option>
                    <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                </select>
            </label>

            <button type="submit" class="h-10 inline-flex items-center justify-center gap-2 px-5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-ocean transition-colors">
                <i data-lucide="search" class="w-4 h-4" aria-hidden="true"></i>
                <span>Cari Jadwal</span>
            </button>
        </form>
    </div>
</section>

<!-- Hero Section -->
<section class="relative bg-navy text-white">
    <div class="relative min-h-[440px] lg:min-h-[500px] flex items-center overflow-hidden">
        <img src="{{ asset('images/hero-beranda.jpg') }}"
             alt="Kapal penyeberangan Ro-Pax menuju dermaga kepulauan Kabupaten Sumenep"
             class="absolute inset-0 w-full h-full object-cover object-center">
        <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(9, 29, 48, 0.92) 0%, rgba(15, 41, 66, 0.78) 48%, rgba(15, 41, 66, 0.18) 100%);" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="max-w-xl flex flex-col gap-4">
                <span class="animate-hero inline-flex w-fit items-center gap-2 px-3 py-1 rounded-full bg-ocean text-xs font-semibold tracking-wide text-white uppercase shadow-sm">
                    Portal Resmi Transportasi Laut
                </span>
                <h1 class="animate-hero animate-hero-delay-1 text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-white leading-[1.15] tracking-tight drop-shadow-sm">
                    Layanan Informasi Pelayaran Kepulauan Sumenep
                </h1>
                <p class="animate-hero animate-hero-delay-2 text-base text-slate-100 leading-relaxed">
                    Akses jadwal keberangkatan kapal, informasi pelabuhan, rute penyeberangan antar-pulau, dan pengumuman operasional Disperkimhub Kabupaten Sumenep.
                </p>
                <div class="animate-hero animate-hero-delay-3 flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('jadwal') }}" class="group inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-white text-navy text-sm font-semibold hover:bg-sky-50 transition-colors shadow-sm">
                        <span>Silahkan memencet Jadwal Kapal untuk melihat jadwal kapal</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('pelabuhan') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg border border-white/60 bg-navy/40 text-white text-sm font-semibold hover:bg-white/15 transition-colors">
                        <span>Jelajahi Pelabuhan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key Maritime Infrastructure Summary -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        <a href="{{ route('wilayah') }}" class="card-hover group bg-white border border-slate-200/90 rounded-xl p-5 flex items-center gap-4 shadow-sm hover:border-ocean/50">
            <div class="w-11 h-11 rounded-lg bg-sky-50 text-ocean flex items-center justify-center shrink-0 transition-colors group-hover:bg-ocean group-hover:text-white">
                <i data-lucide="map-pin" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900 tabular-nums leading-none">{{ $stats['totalWilayah'] }}</p>
                <p class="text-xs font-semibold text-slate-500 mt-1">Wilayah Kepulauan</p>
            </div>
        </a>

        <a href="{{ route('pelabuhan') }}" class="card-hover group bg-white border border-slate-200/90 rounded-xl p-5 flex items-center gap-4 shadow-sm hover:border-ocean/50">
            <div class="w-11 h-11 rounded-lg bg-sky-50 text-ocean flex items-center justify-center shrink-0 transition-colors group-hover:bg-ocean group-hover:text-white">
                <i data-lucide="anchor" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900 tabular-nums leading-none">{{ $stats['totalPelabuhan'] }}</p>
                <p class="text-xs font-semibold text-slate-500 mt-1">Pelabuhan Aktif</p>
            </div>
        </a>

        <a href="{{ route('lintasan') }}" class="card-hover group bg-white border border-slate-200/90 rounded-xl p-5 flex items-center gap-4 shadow-sm hover:border-ocean/50">
            <div class="w-11 h-11 rounded-lg bg-sky-50 text-ocean flex items-center justify-center shrink-0 transition-colors group-hover:bg-ocean group-hover:text-white">
                <i data-lucide="navigation" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900 tabular-nums leading-none">{{ $stats['totalLintasan'] }}</p>
                <p class="text-xs font-semibold text-slate-500 mt-1">Rute Lintasan</p>
            </div>
        </a>

        <a href="{{ route('armada') }}" class="card-hover group bg-white border border-slate-200/90 rounded-xl p-5 flex items-center gap-4 shadow-sm hover:border-ocean/50">
            <div class="w-11 h-11 rounded-lg bg-sky-50 text-ocean flex items-center justify-center shrink-0 transition-colors group-hover:bg-ocean group-hover:text-white">
                <i data-lucide="ship" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-900 tabular-nums leading-none">{{ $stats['totalArmada'] }}</p>
                <p class="text-xs font-semibold text-slate-500 mt-1 tabular-nums">{{ $stats['armadaAktif'] }} Beroperasi • {{ $stats['armadaDocking'] }} Dok</p>
            </div>
        </a>
    </div>
</section>

<!-- Latest Departure Schedules Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="bg-white border border-slate-200/90 rounded-xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold text-ocean uppercase tracking-wider">Jadwal Terpadu</span>
                <h2 class="text-xl font-bold text-slate-900 mt-0.5">Jadwal Keberangkatan Terbaru</h2>
                <p class="text-sm text-slate-600 mt-1">
                    Pembaruan real-time hari <span data-realtime-date class="font-semibold text-slate-900">{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
                </p>
            </div>
            <a href="{{ route('jadwal') }}" class="group inline-flex items-center gap-1.5 text-sm font-semibold text-ocean hover:text-navy transition-colors">
                <span>Buka Jadwal Lengkap</span>
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Berangkat</th>
                        <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Asal</th>
                        <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tujuan</th>
                        <th scope="col" class="px-5 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Armada Kapal</th>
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
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">
                                Belum ada jadwal keberangkatan yang tercatat saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Islands Directory Strip -->
@if($wilayahs->count() > 0)
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <span class="text-xs font-semibold text-ocean uppercase tracking-wider">Cakupan Kepulauan</span>
            <h2 class="text-xl font-bold text-slate-900 mt-0.5">Wilayah Kepulauan Layanan</h2>
        </div>
        <a href="{{ route('wilayah') }}" class="group inline-flex items-center gap-1.5 text-sm font-semibold text-ocean hover:text-navy transition-colors">
            <span>Semua Wilayah</span>
            <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        @foreach($wilayahs->take(4) as $w)
            <a href="{{ route('wilayah.show', $w->slug) }}" class="card-hover group bg-white border border-slate-200/90 rounded-xl p-5 flex flex-col justify-between gap-4 shadow-sm hover:border-ocean/50">
                <div class="flex flex-col gap-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-ocean text-xs font-semibold tabular-nums">
                            {{ $w->pelabahans_count }} Pelabuhan
                        </span>
                        <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-400 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-ocean" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">{{ $w->nama_wilayah }}</h3>
                    <p class="text-sm text-slate-600 line-clamp-2">
                        {{ $w->deskripsi ?? 'Wilayah kepulauan dengan simpul transportasi laut terpadu.' }}
                    </p>
                </div>
                <span class="text-xs font-semibold text-ocean group-hover:text-navy">Lihat Rute &amp; Jadwal →</span>
            </a>
        @endforeach
    </div>
</section>
@endif

<!-- Featured Ports & Ship Fleet (Horizontal Split Cards) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @php
            $featuredPelabuhan = $pelabahans->first();
            $featuredArmada = $armadas->first();
        @endphp

        <article class="card-hover group bg-white border border-slate-200/90 rounded-xl overflow-hidden shadow-sm grid grid-cols-1 sm:grid-cols-5">
            <div class="sm:col-span-2 h-48 sm:h-full overflow-hidden">
                <img src="{{ asset('images/kapal-1.jpg') }}" alt="Pelabuhan Kabupaten Sumenep"
                     class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
            </div>
            <div class="sm:col-span-3 p-6 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold text-ocean uppercase tracking-wider">Pelabuhan Utama</span>
                    <h3 class="text-lg font-bold text-slate-900">{{ $featuredPelabuhan->nama_pelabuhan ?? 'Pelabuhan Kalianget' }}</h3>
                    <p class="text-sm text-slate-600 line-clamp-3">
                        {{ $featuredPelabuhan->deskripsi ?? 'Simpul transportasi laut utama di daratan Kabupaten Sumenep yang melayani penyeberangan reguler dan perintis.' }}
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                    <span class="text-slate-500 truncate">{{ $featuredPelabuhan->lokasi ?? 'Kabupaten Sumenep' }}</span>
                    <a href="{{ route('pelabuhan') }}" class="shrink-0 font-semibold text-ocean hover:text-navy">Lihat Pelabuhan →</a>
                </div>
            </div>
        </article>

        <article class="card-hover group bg-white border border-slate-200/90 rounded-xl overflow-hidden shadow-sm grid grid-cols-1 sm:grid-cols-5">
            <div class="sm:col-span-2 h-48 sm:h-full overflow-hidden">
                <img src="{{ asset('images/kapal-2.jpeg') }}" alt="Armada Kapal Sumenep"
                     class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
            </div>
            <div class="sm:col-span-3 p-6 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold text-ocean uppercase tracking-wider">Armada Penumpang</span>
                    <h3 class="text-lg font-bold text-slate-900">{{ $featuredArmada->nama_kapal ?? 'KMP Dharma Kartika' }}</h3>
                    <p class="text-sm text-slate-600 line-clamp-3">
                        {{ $featuredArmada->keterangan ?? 'Kapal penyeberangan penumpang dan kendaraan yang melayani rute reguler dan perintis di kepulauan Sumenep.' }}
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                    <span class="text-slate-500 truncate">{{ $featuredArmada->operator_pemilik ?? 'Operator Maritim' }}</span>
                    <a href="{{ route('armada') }}" class="shrink-0 font-semibold text-ocean hover:text-navy">Lihat Armada →</a>
                </div>
            </div>
        </article>
    </div>
</section>

<!-- Merged Informasi & Pengumuman Section -->
<section id="informasi-pengumuman" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pengumuman Resmi -->
        <div class="bg-white border border-slate-200/90 rounded-xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-200 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Peringatan & Pengumuman</span>
                    <h2 class="text-xl font-bold text-slate-900 mt-0.5">Pengumuman Operasional</h2>
                </div>
                <a href="{{ route('pengumuman') }}" class="group inline-flex items-center gap-1.5 text-sm font-semibold text-ocean hover:text-navy transition-colors">
                    <span>Lihat Selengkapnya</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
                </a>
            </div>

            <div class="divide-y divide-slate-200/80 flex-1">
                @forelse($pengumumans as $item)
                    <article class="p-5 sm:p-6 flex flex-col gap-2 hover:bg-slate-50/70 transition-colors">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                {{ $item->kategori ?? 'Cuaca & Operasional' }}
                            </span>
                            <time class="text-xs text-slate-500 tabular-nums">
                                {{ \Carbon\Carbon::parse($item->tanggal ?? $item->created_at)->translatedFormat('d F Y') }}
                            </time>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">{{ $item->judul }}</h3>
                        <p class="text-sm text-slate-600">
                            {{ Str::limit(strip_tags($item->isi), 140) }}
                        </p>
                        <a href="{{ route('pengumuman') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-ocean hover:text-navy w-fit mt-1">
                            <span>Lihat Selengkapnya</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5" aria-hidden="true"></i>
                        </a>
                    </article>
                @empty
                    <article class="p-5 sm:p-6 flex flex-col gap-2 bg-amber-50/40">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">
                                Peringatan Cuaca
                            </span>
                            <time class="text-xs text-slate-500 tabular-nums">{{ now('Asia/Jakarta')->translatedFormat('d F Y') }}</time>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">Cuaca Buruk Hari Ini Kapal Tidak Bisa Berangkat</h3>
                        <p class="text-sm text-slate-600">
                            Berdasarkan informasi cuaca maritim terkini, beberapa jadwal keberangkatan kapal ditunda sementara demi keselamatan pelayaran.
                        </p>
                        <a href="{{ route('pengumuman') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-ocean hover:text-navy w-fit mt-1">
                            <span>Lihat Selengkapnya</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5" aria-hidden="true"></i>
                        </a>
                    </article>
                @endforelse
            </div>
        </div>

        <!-- Informasi & Panduan Pelayaran -->
        <div class="bg-white border border-slate-200/90 rounded-xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-200 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-semibold text-ocean uppercase tracking-wider">Panduan & Berita</span>
                    <h2 class="text-xl font-bold text-slate-900 mt-0.5">Informasi Pelayaran</h2>
                </div>
                <a href="{{ route('informasi') }}" class="group inline-flex items-center gap-1.5 text-sm font-semibold text-ocean hover:text-navy transition-colors">
                    <span>Lihat Selengkapnya</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
                </a>
            </div>

            <div class="divide-y divide-slate-200/80 flex-1">
                @forelse($informasis ?? [] as $info)
                    <article class="p-5 sm:p-6 flex flex-col gap-2 hover:bg-slate-50/70 transition-colors">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-ocean text-xs font-semibold">
                                {{ $info->kategori ?? 'Informasi' }}
                            </span>
                            <time class="text-xs text-slate-500 tabular-nums">
                                {{ \Carbon\Carbon::parse($info->created_at)->translatedFormat('d F Y') }}
                            </time>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">{{ $info->judul }}</h3>
                        <p class="text-sm text-slate-600">
                            {{ Str::limit(strip_tags($info->isi ?? $info->deskripsi ?? ''), 140) }}
                        </p>
                        <a href="{{ route('informasi') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-ocean hover:text-navy w-fit mt-1">
                            <span>Lihat Selengkapnya</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5" aria-hidden="true"></i>
                        </a>
                    </article>
                @empty
                    <div class="p-6 flex flex-col gap-2 text-sm text-slate-500">
                        <p>Informasi panduan penumpang, fasilitas pelabuhan, dan prosedur keberangkatan tersedia di halaman informasi.</p>
                        <a href="{{ route('informasi') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-ocean hover:text-navy w-fit">
                            <span>Lihat Selengkapnya</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5" aria-hidden="true"></i>
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

@endsection
