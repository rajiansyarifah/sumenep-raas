<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Informasi Transportasi Laut') — Disperkimhub Kabupaten Sumenep</title>
    <meta name="description" content="@yield('description', 'Portal Resmi Sistem Informasi Armada dan Jadwal Transportasi Laut Kabupaten Sumenep - Dinas Perumahan Rakyat, Kawasan Permukiman dan Perhubungan.')">

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'navy': '#0F2942',
                        'navy-dark': '#091D30',
                        'ocean': '#0E7490',
                        'ocean-light': '#ECFEFF',
                        'primary': '#0F2942',
                        'on-primary': '#FFFFFF',
                        'primary-container': '#E0F2FE',
                        'on-primary-container': '#0F2942',
                        'secondary': '#0E7490',
                        'on-secondary': '#FFFFFF',
                        'secondary-container': '#CFFAFE',
                        'on-secondary-container': '#164E63',
                        'accent': '#0284C7',
                        'background': '#F1F5F9',
                        'on-background': '#0F172A',
                        'surface': '#FFFFFF',
                        'on-surface': '#0F172A',
                        'surface-container': '#F8FAFC',
                        'on-surface-variant': '#475569',
                        'outline': '#CBD5E1',
                        'outline-variant': '#E2E8F0',
                        'success': '#15803D',
                        'success-container': '#DCFCE7',
                        'on-success-container': '#14532D',
                        'warning': '#D97706',
                        'warning-container': '#FEF3C7',
                        'on-warning-container': '#78350F',
                        'danger': '#DC2626',
                        'danger-container': '#FEE2E2',
                        'on-danger-container': '#7F1D1D',
                    },
                    fontFamily: {
                        'sans': ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        'display': ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        'headline': ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        'title': ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        'body': ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        'label': ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        'mono': ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        @keyframes heroFadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-hero {
            opacity: 0;
            animation: heroFadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .animate-hero-delay-1 { animation-delay: 0.08s; }
        .animate-hero-delay-2 { animation-delay: 0.16s; }
        .animate-hero-delay-3 { animation-delay: 0.24s; }
        .animate-hero-delay-4 { animation-delay: 0.32s; }

        .reveal-item {
            opacity: 0;
            transform: translateY(14px);
            transition: opacity 0.5s cubic-bezier(0.22, 1, 0.36, 1), transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-item.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .card-hover {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px -8px rgba(15, 41, 66, 0.12);
        }

        header#main-header {
            transition: box-shadow 0.25s ease;
        }
        header#main-header.is-scrolled {
            box-shadow: 0 6px 24px rgba(9, 29, 48, 0.22);
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-hero, .reveal-item {
                opacity: 1 !important;
                transform: none !important;
                animation: none !important;
                transition: none !important;
            }
            .card-hover:hover { transform: none; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-background text-on-background font-sans antialiased text-sm leading-relaxed">
<div class="min-h-screen flex flex-col">

    <!-- Top Utility Bar -->
    <div class="bg-navy-dark text-slate-300 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2 text-xs">
            <p class="font-medium text-slate-300 flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-sky-400" aria-hidden="true"></span>
                <span>Pemerintah Kabupaten Sumenep — Disperkimhub</span>
            </p>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/5 border border-white/10 text-sky-200 tabular-nums font-medium">
                <i data-lucide="calendar-clock" class="w-3.5 h-3.5 text-sky-300" aria-hidden="true"></i>
                <span data-realtime-clock>{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y • H:i:s') }} WIB</span>
            </div>
        </div>
    </div>

    <!-- Main Institutional Header (Deep Navy — 3-zone balanced layout) -->
    <header id="main-header" class="sticky top-0 z-30 bg-navy text-white border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Left: Brand Identity -->
                <a href="{{ route('beranda') }}" class="flex items-center gap-3 shrink-0 group">
                    <div class="w-9 h-9 rounded-lg bg-ocean text-white flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                        <i data-lucide="anchor" class="w-5 h-5" aria-hidden="true"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-base font-bold tracking-tight text-white leading-tight">DISPERKIMHUB</span>
                        <span class="text-xs text-sky-200/80 leading-tight">Transportasi Laut Sumenep</span>
                    </div>
                </a>

                <!-- Center: Desktop Navigation -->
                <nav aria-label="Navigasi Utama" class="hidden xl:flex items-center gap-1">
                    @php
                        $navItems = [
                            ['label' => 'Jadwal Kapal', 'route' => 'jadwal', 'active' => request()->routeIs('jadwal')],
                            ['label' => 'Kepulauan', 'route' => 'wilayah', 'active' => request()->routeIs('wilayah*')],
                            ['label' => 'Pelabuhan', 'route' => 'pelabuhan', 'active' => request()->routeIs('pelabuhan')],
                            ['label' => 'Lintasan', 'route' => 'lintasan', 'active' => request()->routeIs('lintasan')],
                            ['label' => 'Armada', 'route' => 'armada', 'active' => request()->routeIs('armada')],
                            ['label' => 'Kontak', 'route' => 'kontak', 'active' => request()->routeIs('kontak')],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           @if($item['active']) aria-current="page" @endif
                           class="px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-150 {{ $item['active'] ? 'bg-ocean text-white font-semibold' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <!-- Right: Portal Admin Action & Mobile Toggle -->
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('admin.login') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white/10 border border-white/15 text-white text-xs font-semibold hover:bg-ocean hover:border-ocean transition-colors">
                        <i data-lucide="lock" class="w-3.5 h-3.5" aria-hidden="true"></i>
                        <span>Portal Admin</span>
                    </a>

                    <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-nav-drawer" class="xl:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-white/15 bg-white/5 text-white hover:bg-white/10">
                        <i data-lucide="menu" class="w-5 h-5" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <nav id="mobile-nav-drawer" aria-label="Navigasi Mobile" class="hidden xl:hidden border-t border-white/10 bg-navy-dark px-4 py-3">
            <div class="flex flex-col gap-1">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       @if($item['active']) aria-current="page" @endif
                       class="px-3 py-2.5 rounded-lg text-sm font-medium {{ $item['active'] ? 'bg-ocean text-white font-semibold' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('admin.login') }}" class="mt-2 px-3 py-2.5 rounded-lg bg-white/10 text-white text-sm font-semibold flex items-center gap-2">
                    <i data-lucide="lock" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Portal Admin</span>
                </a>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Institutional Footer -->
    <footer class="bg-navy text-white border-t-2 border-ocean mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">

            <!-- Brand & Agency Identity -->
            <div class="lg:col-span-4 flex flex-col gap-4">
                <a href="{{ route('beranda') }}" class="inline-flex items-center gap-3 w-fit group">
                    <div class="w-9 h-9 rounded-lg bg-ocean text-white flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                        <i data-lucide="anchor" class="w-5 h-5" aria-hidden="true"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-base font-bold tracking-tight text-white leading-tight">DISPERKIMHUB</span>
                        <span class="text-xs text-sky-200/80 leading-tight">Kabupaten Sumenep</span>
                    </div>
                </a>
                <p class="text-sm text-slate-300 leading-relaxed max-w-sm">
                    Dinas Perumahan Rakyat, Kawasan Permukiman dan Perhubungan Kabupaten Sumenep. Portal resmi informasi armada, pelabuhan, lintasan, dan jadwal pelayaran kepulauan.
                </p>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/5 border border-white/10 w-fit text-xs text-sky-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse" aria-hidden="true"></span>
                    <span>Informasi Pelayaran Terpadu</span>
                </div>
            </div>

            <!-- Layanan Utama -->
            <div class="lg:col-span-3 flex flex-col gap-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-sky-200">Layanan Publik</h3>
                <ul class="flex flex-col gap-2 text-sm text-slate-300">
                    <li>
                        <a href="{{ route('jadwal') }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors group">
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-ocean transition-transform group-hover:translate-x-0.5" aria-hidden="true"></i>
                            <span>Jadwal Keberangkatan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pelabuhan') }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors group">
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-ocean transition-transform group-hover:translate-x-0.5" aria-hidden="true"></i>
                            <span>Informasi Pelabuhan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('lintasan') }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors group">
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-ocean transition-transform group-hover:translate-x-0.5" aria-hidden="true"></i>
                            <span>Rute &amp; Lintasan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('armada') }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors group">
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-ocean transition-transform group-hover:translate-x-0.5" aria-hidden="true"></i>
                            <span>Daftar Armada Kapal</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pengumuman') }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors group">
                            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-ocean transition-transform group-hover:translate-x-0.5" aria-hidden="true"></i>
                            <span>Pengumuman &amp; Cuaca</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Wilayah Kepulauan -->
            <div class="lg:col-span-2 flex flex-col gap-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-sky-200">Kepulauan</h3>
                <ul class="flex flex-col gap-2 text-sm text-slate-300">
                    <li><a href="{{ url('/wilayah/kalianget') }}" class="hover:text-white transition-colors">Kalianget</a></li>
                    <li><a href="{{ url('/wilayah/pulau-raas') }}" class="hover:text-white transition-colors">Pulau Raas</a></li>
                    <li><a href="{{ url('/wilayah/pulau-sapudi') }}" class="hover:text-white transition-colors">Pulau Sapudi</a></li>
                    <li><a href="{{ url('/wilayah/pulau-kangean') }}" class="hover:text-white transition-colors">Pulau Kangean</a></li>
                    <li><a href="{{ route('wilayah') }}" class="text-sky-300 font-semibold hover:text-white transition-colors">Semua Wilayah →</a></li>
                </ul>
            </div>

            <!-- Kontak & Alamat Kantor -->
            <div class="lg:col-span-3 flex flex-col gap-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-sky-200">Kontak Instansi</h3>
                <div class="bg-white/5 border border-white/10 rounded-xl p-4 flex flex-col gap-3 text-xs text-slate-300">
                    <div class="flex items-start gap-2.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-sky-300 shrink-0 mt-0.5" aria-hidden="true"></i>
                        <span class="leading-relaxed">Jl. Urip Sumoharjo No. 5, Kabupaten Sumenep, Jawa Timur</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="clock" class="w-4 h-4 text-sky-300 shrink-0" aria-hidden="true"></i>
                        <span>Senin – Jumat, 08:00 – 15:30 WIB</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="phone" class="w-4 h-4 text-sky-300 shrink-0" aria-hidden="true"></i>
                        <span class="tabular-nums">(0328) 662123</span>
                    </div>
                    <a href="{{ route('kontak') }}" class="mt-1 pt-2.5 border-t border-white/10 inline-flex items-center justify-between text-sky-200 font-semibold hover:text-white transition-colors">
                        <span>Kirim Pesan / Pengaduan</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="bg-navy-dark border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-400">
                <span>© {{ date('Y') }} Disperkimhub Kabupaten Sumenep. Hak Cipta Dilindungi.</span>
                <div class="flex items-center gap-4">
                    <a href="{{ route('informasi') }}" class="hover:text-white transition-colors">Panduan Penumpang</a>
                    <span class="text-white/20" aria-hidden="true">•</span>
                    <a href="{{ route('admin.login') }}" class="hover:text-white transition-colors">Dasbor Administrasi</a>
                    <span class="text-white/20" aria-hidden="true">•</span>
                    <button type="button" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" class="inline-flex items-center gap-1 text-sky-300 hover:text-white transition-colors">
                        <span>Ke Atas</span>
                        <i data-lucide="arrow-up" class="w-3.5 h-3.5" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </footer>

</div>

<script>
    const menuBtn = document.getElementById('mobile-menu-btn');
    const drawer = document.getElementById('mobile-nav-drawer');
    if (menuBtn && drawer) {
        menuBtn.addEventListener('click', () => {
            const isHidden = drawer.classList.toggle('hidden');
            menuBtn.setAttribute('aria-expanded', String(!isHidden));
        });
    }

    const mainHeader = document.getElementById('main-header');
    if (mainHeader) {
        window.addEventListener('scroll', () => {
            mainHeader.classList.toggle('is-scrolled', window.scrollY > 12);
        }, { passive: true });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const targets = document.querySelectorAll('main section:not(:first-child), main article, .reveal-on-scroll');
        if (!('IntersectionObserver' in window)) {
            targets.forEach(el => el.classList.add('is-visible'));
            return;
        }
        targets.forEach((el) => {
            if (!el.classList.contains('animate-hero')) {
                el.classList.add('reveal-item');
            }
        });
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

        targets.forEach((el) => {
            if (el.classList.contains('reveal-item')) {
                observer.observe(el);
            }
        });
    });

    function updateRealtimeClock() {
        const now = new Date();
        const dateFmt = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        }).format(now);
        const timeFmt = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        }).format(now).replace(/\./g, ':');

        document.querySelectorAll('[data-realtime-clock]').forEach((el) => {
            el.textContent = `${dateFmt} • ${timeFmt} WIB`;
        });
        document.querySelectorAll('[data-realtime-date]').forEach((el) => {
            el.textContent = dateFmt;
        });
    }
    updateRealtimeClock();
    setInterval(updateRealtimeClock, 1000);

    // Keterangan wajib diisi & tombol reset pada formulir publik
    document.querySelectorAll('main form').forEach(function (form) {
        const hasInput = form.querySelector('input[type="text"], input[type="email"], input[type="search"], select, textarea');
        if (!hasInput) return;

        form.querySelectorAll('label').forEach(function (label) {
            if (label.dataset.wajibNote) return;
            if (label.textContent.indexOf('*') !== -1 && !label.querySelector('.wajib-note')) {
                const note = document.createElement('span');
                note.className = 'wajib-note block text-[11px] font-normal text-danger';
                note.textContent = '(wajib diisi)';
                label.appendChild(note);
                label.dataset.wajibNote = '1';
            }
        });

        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        const hasReset = form.querySelector('button[type="reset"], input[type="reset"]');
        if (submitBtn && !hasReset) {
            const resetBtn = document.createElement('button');
            resetBtn.type = 'reset';
            resetBtn.className = 'h-10 inline-flex items-center justify-center gap-2 px-5 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-100 transition-colors';
            resetBtn.textContent = 'Reset';
            submitBtn.insertAdjacentElement('afterend', resetBtn);
        }
    });
</script>
@stack('scripts')
</body>
</html>
