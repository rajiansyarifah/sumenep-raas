@extends('layouts.public')

@section('title', 'Beranda — Portal Informasi Transportasi Laut')

@section('content')

<!-- Hero Section -->
<section class="relative bg-primary text-on-primary">
    <div class="relative min-h-[500px] lg:min-h-[560px] flex items-center overflow-hidden">
        <img src="{{ asset('images/hero-beranda.jpg') }}"
             alt="Kapal penyeberangan Ro-Pax menuju dermaga kepulauan Kabupaten Sumenep"
             class="absolute inset-0 w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-primary/90 via-primary/65 to-primary/15" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-lg py-16 lg:py-20">
            <div class="max-w-xl flex flex-col gap-5">
                <p class="animate-hero font-label text-label-md uppercase tracking-wider text-secondary-container">
                    Sistem Informasi Transportasi Laut Terpadu
                </p>
                <h1 class="animate-hero animate-hero-delay-1 font-display text-display-lg-mobile lg:text-display-lg text-on-primary text-balance">
                    Layanan Informasi Pelayaran Kepulauan Kabupaten Sumenep
                </h1>
                <p class="animate-hero animate-hero-delay-2 font-body text-body-lg text-primary-container/95 text-pretty">
                    Akses resmi jadwal keberangkatan kapal, informasi pelabuhan, rute penyeberangan antar-pulau, dan pengumuman operasional pelayaran Disperkimhub Kabupaten Sumenep.
                </p>
                <div class="animate-hero animate-hero-delay-3 flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('jadwal') }}" class="group inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-surface text-primary font-label text-label-lg hover:bg-primary-container transition-all duration-200">
                        <span>Lihat Semua Jadwal</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('pelabuhan') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded border border-on-primary/60 text-on-primary font-label text-label-lg hover:bg-surface/10 transition-colors duration-200">
                        <span>Jelajahi Pelabuhan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Quick Schedule Lookup Bar -->
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg relative -mt-12 z-20 pb-8">
        <form action="{{ route('jadwal') }}" method="GET"
              class="animate-hero animate-hero-delay-4 bg-surface text-on-surface border border-outline-variant rounded-md p-5 lg:p-6 grid grid-cols-1 md:grid-cols-4 gap-4 items-end shadow-[0_12px_32px_rgba(18,48,74,0.08)]">
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Pelabuhan Asal</span>
                <select name="asal_id" class="h-10 px-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                    <option value="">Semua Pelabuhan Asal</option>
                    @foreach($pelabahans as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_pelabuhan }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Pelabuhan Tujuan</span>
                <select name="tujuan_id" class="h-10 px-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                    <option value="">Semua Pelabuhan Tujuan</option>
                    @foreach($pelabahans as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_pelabuhan }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Status Operasional</span>
                <select name="status" class="h-10 px-3 rounded border border-outline bg-surface text-on-surface font-body text-body-md focus:border-secondary focus:ring-1 focus:ring-secondary">
                    <option value="">Semua Status Operasi</option>
                    <option value="Beroperasi">Beroperasi</option>
                    <option value="Jadwal Berubah">Jadwal Berubah</option>
                    <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                </select>
            </label>

            <button type="submit" class="h-10 inline-flex items-center justify-center gap-2 px-5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent transition-colors duration-200">
                <i data-lucide="search" class="w-4 h-4" aria-hidden="true"></i>
                <span>Cari Jadwal</span>
            </button>
        </form>
    </div>
</section>

<!-- Key Maritime Infrastructure Summary -->
<section id="kepulauan" class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-10">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        <a href="{{ route('wilayah') }}" class="card-hover group bg-surface border border-outline-variant rounded-md p-5 flex flex-col gap-3 hover:border-secondary">
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Wilayah</span>
                <span class="w-8 h-8 rounded bg-primary-container text-primary flex items-center justify-center transition-colors duration-200 group-hover:bg-primary group-hover:text-on-primary">
                    <i data-lucide="map-pin" class="w-4 h-4" aria-hidden="true"></i>
                </span>
            </div>
            <div>
                <p class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['totalWilayah'] }}</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-0.5">Kepulauan &amp; daratan aktif</p>
            </div>
        </a>

        <a href="{{ route('pelabuhan') }}" class="card-hover group bg-surface border border-outline-variant rounded-md p-5 flex flex-col gap-3 hover:border-secondary">
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Pelabuhan</span>
                <span class="w-8 h-8 rounded bg-primary-container text-primary flex items-center justify-center transition-colors duration-200 group-hover:bg-primary group-hover:text-on-primary">
                    <i data-lucide="anchor" class="w-4 h-4" aria-hidden="true"></i>
                </span>
            </div>
            <div>
                <p class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['totalPelabuhan'] }}</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-0.5">Dermaga feri &amp; perintis</p>
            </div>
        </a>

        <a href="{{ route('lintasan') }}" class="card-hover group bg-surface border border-outline-variant rounded-md p-5 flex flex-col gap-3 hover:border-secondary">
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Lintasan</span>
                <span class="w-8 h-8 rounded bg-primary-container text-primary flex items-center justify-center transition-colors duration-200 group-hover:bg-primary group-hover:text-on-primary">
                    <i data-lucide="navigation" class="w-4 h-4" aria-hidden="true"></i>
                </span>
            </div>
            <div>
                <p class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['totalLintasan'] }}</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-0.5">Rute laut antar-pulau</p>
            </div>
        </a>

        <a href="{{ route('armada') }}" class="card-hover group bg-surface border border-outline-variant rounded-md p-5 flex flex-col gap-3 hover:border-secondary">
            <div class="flex items-center justify-between gap-2">
                <span class="font-label text-label-md text-on-surface-variant uppercase tracking-wider">Armada</span>
                <span class="w-8 h-8 rounded bg-primary-container text-primary flex items-center justify-center transition-colors duration-200 group-hover:bg-primary group-hover:text-on-primary">
                    <i data-lucide="ship" class="w-4 h-4" aria-hidden="true"></i>
                </span>
            </div>
            <div>
                <p class="font-headline text-headline-lg text-primary tabular-nums">{{ $stats['totalArmada'] }}</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-0.5 tabular-nums">{{ $stats['armadaAktif'] }} beroperasi • {{ $stats['armadaDocking'] }} dok</p>
            </div>
        </a>
    </div>
</section>

<!-- Latest Departure Schedules Section -->
<section class="bg-surface border-y border-outline-variant py-12 lg:py-14">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
            <div>
                <span class="font-label text-label-md text-secondary uppercase tracking-wider">Jadwal Terpadu</span>
                <h2 class="font-headline text-headline-md text-on-surface mt-1">Jadwal Keberangkatan Terbaru</h2>
                <p class="font-body text-body-md text-on-surface-variant mt-1">
                    Pembaruan keberangkatan kapal penumpang dan penyeberangan dari Pelabuhan Kalianget dan kepulauan.
                </p>
            </div>
            <a href="{{ route('jadwal') }}" class="group inline-flex items-center gap-1.5 font-label text-label-lg text-secondary hover:text-primary transition-colors">
                <span>Buka Jadwal Lengkap</span>
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
            </a>
        </div>

        <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Berangkat</th>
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
                            <tr class="hover:bg-background transition-colors duration-150">
                                <td class="px-4 py-3.5 font-mono text-mono-sm text-on-surface tabular-nums whitespace-nowrap">
                                    {{ substr($j->jam_keberangkatan, 0, 5) }} WIB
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
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded {{ $badgeClass }} font-label text-label-md">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }} {{ $isOperating ? 'animate-pulse' : '' }}" aria-hidden="true"></span>
                                        <span>{{ $status }}</span>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada jadwal keberangkatan yang tercatat saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Islands Directory Strip -->
@if($wilayahs->count() > 0)
<section class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-12 lg:py-14">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <span class="font-label text-label-md text-secondary uppercase tracking-wider">Cakupan Kepulauan</span>
            <h2 class="font-headline text-headline-md text-on-surface mt-1">Wilayah Kepulauan Layanan</h2>
            <p class="font-body text-body-md text-on-surface-variant mt-1">
                Pilih wilayah kepulauan untuk melihat daftar pelabuhan, rute lintasan, dan armada yang melayani.
            </p>
        </div>
        <a href="{{ route('wilayah') }}" class="group inline-flex items-center gap-1.5 font-label text-label-lg text-secondary hover:text-primary transition-colors">
            <span>Semua Wilayah</span>
            <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        @foreach($wilayahs->take(4) as $w)
            <a href="{{ route('wilayah.show', $w->slug) }}" class="card-hover group bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-4 hover:border-secondary">
                <div class="flex flex-col gap-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2 py-0.5 rounded bg-primary-container text-on-primary-container font-label text-label-md tabular-nums">
                            {{ $w->pelabahans_count }} Pelabuhan
                        </span>
                        <i data-lucide="arrow-up-right" class="w-4 h-4 text-on-surface-variant transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-secondary" aria-hidden="true"></i>
                    </div>
                    <h3 class="font-title text-title-md text-on-surface">{{ $w->nama_wilayah }}</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">
                        {{ Str::limit($w->deskripsi ?? 'Wilayah kepulauan dengan simpul transportasi laut terpadu.', 85) }}
                    </p>
                </div>
                <span class="font-label text-label-md text-secondary">Lihat Rute &amp; Jadwal →</span>
            </a>
        @endforeach
    </div>
</section>
@endif

<!-- Featured Ports & Ship Fleet -->
<section id="pelabuhan" class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-6 lg:py-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
        @php
            $featuredPelabuhan = $pelabahans->first();
            $featuredArmada = $armadas->first();
        @endphp

        <!-- Featured Port Card -->
        <article class="card-hover group bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col">
            <div class="overflow-hidden h-56">
                <img src="{{ asset('images/kapal-1.jpg') }}" alt="Dermaga dan terminal penumpang Pelabuhan Kabupaten Sumenep"
                     class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]">
            </div>
            <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-2">
                    <span class="font-label text-label-md text-secondary uppercase tracking-wider">Pelabuhan Utama</span>
                    <h3 class="font-headline text-headline-md text-on-surface">
                        {{ $featuredPelabuhan->nama_pelabuhan ?? 'Pelabuhan Kalianget' }}
                    </h3>
                    <p class="font-body text-body-md text-on-surface-variant">
                        {{ $featuredPelabuhan->deskripsi ?? 'Simpul transportasi laut utama di daratan Kabupaten Sumenep yang melayani penyeberangan reguler dan perintis menuju kepulauan.' }}
                    </p>
                </div>
                <div class="pt-4 border-t border-outline-variant flex flex-wrap items-center justify-between gap-2">
                    <span class="font-body text-body-sm text-on-surface-variant">
                        {{ $featuredPelabuhan->lokasi ?? 'Kabupaten Sumenep' }} • {{ $stats['totalLintasan'] }} Rute
                    </span>
                    <a href="{{ route('pelabuhan') }}" class="font-label text-label-lg text-secondary hover:text-primary">Lihat Pelabuhan →</a>
                </div>
            </div>
        </article>

        <!-- Featured Fleet Card -->
        <article id="armada" class="card-hover group bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col">
            <div class="overflow-hidden h-56">
                <img src="{{ asset('images/kapal-2.jpeg') }}" alt="Kapal penyeberangan penumpang beroperasi di perairan kepulauan Sumenep"
                     class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]">
            </div>
            <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                <div class="flex flex-col gap-2">
                    <span class="font-label text-label-md text-secondary uppercase tracking-wider">Armada Penumpang</span>
                    <h3 class="font-headline text-headline-md text-on-surface text-balance">
                        {{ $featuredArmada->nama_kapal ?? 'KMP Dharma Bahari Sumekar III' }}
                    </h3>
                    <p class="font-body text-body-md text-on-surface-variant">
                        {{ $featuredArmada->keterangan ?? 'Kapal penyeberangan penumpang dan kendaraan yang melayani rute reguler dan perintis di perairan kepulauan Kabupaten Sumenep.' }}
                    </p>
                </div>
                <div class="pt-4 border-t border-outline-variant flex flex-wrap items-center justify-between gap-2">
                    <span class="font-body text-body-sm text-on-surface-variant">
                        Operator: {{ $featuredArmada->operator_pemilik ?? 'Operator Maritim' }} • {{ $featuredArmada->status ?? 'Beroperasi' }}
                    </span>
                    <a href="{{ route('armada') }}" class="font-label text-label-lg text-secondary hover:text-primary">Lihat Armada Kapal →</a>
                </div>
            </div>
        </article>
    </div>
</section>

<!-- Official Announcements Section -->
<section id="pengumuman" class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-12 pb-16">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <span class="font-label text-label-md text-secondary uppercase tracking-wider">Informasi Publik</span>
            <h2 class="font-headline text-headline-md text-on-surface mt-1">Pengumuman Resmi</h2>
            <p class="font-body text-body-md text-on-surface-variant mt-1">
                Pemberitahuan penyesuaian jadwal, informasi cuaca maritim, dan pemeliharaan dermaga.
            </p>
        </div>
        <a href="{{ route('pengumuman') }}" class="group inline-flex items-center gap-1.5 font-label text-label-lg text-secondary hover:text-primary transition-colors">
            <span>Semua Pengumuman</span>
            <i data-lucide="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true"></i>
        </a>
    </div>

    <div class="bg-surface border border-outline-variant rounded-md divide-y divide-outline-variant">
        @forelse($pengumumans as $item)
            <article class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-background/60 transition-colors duration-150">
                <div class="flex flex-col gap-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2 py-0.5 rounded bg-secondary-container text-on-secondary-container font-label text-label-md">
                            {{ $item->kategori ?? 'Operasional' }}
                        </span>
                        <time class="font-mono text-mono-sm text-on-surface-variant tabular-nums">
                            {{ \Carbon\Carbon::parse($item->tanggal ?? $item->created_at)->translatedFormat('d F Y') }}
                        </time>
                    </div>
                    <h3 class="font-title text-title-md text-on-surface">{{ $item->judul }}</h3>
                    <p class="font-body text-body-sm text-on-surface-variant max-w-3xl">
                        {{ Str::limit(strip_tags($item->isi), 180) }}
                    </p>
                </div>
                <a href="{{ route('pengumuman') }}" class="shrink-0 font-label text-label-lg text-secondary hover:text-primary">Baca Selengkapnya →</a>
            </article>
        @empty
            <div class="p-8 text-center font-body text-body-md text-on-surface-variant">
                Belum ada pengumuman terbaru saat ini.
            </div>
        @endforelse
    </div>
</section>

@endsection
