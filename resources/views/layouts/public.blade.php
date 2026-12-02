<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Informasi Transportasi Laut') — Disperkimhub Kabupaten Sumenep</title>
    <meta name="description" content="@yield('description', 'Portal Resmi Sistem Informasi Armada dan Jadwal Transportasi Laut Kabupaten Sumenep - Dinas Perumahan Rakyat, Kawasan Permukiman dan Perhubungan.')">

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'primary': '#12304A',
                        'on-primary': '#FFFFFF',
                        'primary-container': '#E9F1FF',
                        'on-primary-container': '#12304A',
                        'secondary': '#256D9B',
                        'on-secondary': '#FFFFFF',
                        'secondary-container': '#E6F2FF',
                        'on-secondary-container': '#003450',
                        'accent': '#3B82B6',
                        'background': '#F5F7FA',
                        'on-background': '#1E293B',
                        'surface': '#FFFFFF',
                        'on-surface': '#1E293B',
                        'surface-container': '#F1F5F9',
                        'on-surface-variant': '#475569',
                        'outline': '#CBD5E1',
                        'outline-variant': '#E2E8F0',
                        'success': '#15803D',
                        'on-success': '#FFFFFF',
                        'success-container': '#DCFCE7',
                        'on-success-container': '#14532D',
                        'warning': '#D97706',
                        'on-warning': '#000000',
                        'warning-container': '#FEF3C7',
                        'on-warning-container': '#78350F',
                        'danger': '#DC2626',
                        'on-danger': '#FFFFFF',
                        'danger-container': '#FEE2E2',
                        'on-danger-container': '#7F1D1D',
                    },
                    borderRadius: {
                        'sm': '4px',
                        'DEFAULT': '6px',
                        'md': '8px',
                        'lg': '12px',
                        'full': '9999px',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '48px',
                        'page-margin': '24px',
                    },
                    fontFamily: {
                        'display': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'title': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'body': ['"Open Sans"', 'sans-serif'],
                        'label': ['"Plus Jakarta Sans"', 'sans-serif'],
                        'mono': ['"Fira Code"', 'monospace'],
                    },
                    fontSize: {
                        'display-lg': ['40px', { lineHeight: '48px', letterSpacing: '-0.5px', fontWeight: '700' }],
                        'display-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'headline-lg': ['28px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'headline-md': ['22px', { lineHeight: '30px', letterSpacing: '-0.15px', fontWeight: '600' }],
                        'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
                        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
                        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
                        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
                        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
                        'mono-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
                    },
                    transitionDuration: {
                        'state-change': '120ms',
                        'surface-enter': '200ms',
                        'surface-exit': '150ms',
                    },
                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@500&family=Open+Sans:wght@400;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
    <style>
        /* Smooth Maritime Motion System */
        @keyframes heroFadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-hero {
            opacity: 0;
            animation: heroFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .animate-hero-delay-1 { animation-delay: 0.08s; }
        .animate-hero-delay-2 { animation-delay: 0.16s; }
        .animate-hero-delay-3 { animation-delay: 0.24s; }
        .animate-hero-delay-4 { animation-delay: 0.32s; }

        .reveal-item {
            opacity: 0;
            transform: translateY(16px);
            transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1), transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-item.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .nav-link-animated {
            position: relative;
        }
        .nav-link-animated::after {
            content: '';
            position: absolute;
            left: 12px;
            right: 12px;
            bottom: 4px;
            height: 2px;
            background-color: #256D9B;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
            border-radius: 2px;
        }
        .nav-link-animated:hover::after,
        .nav-link-animated[aria-current="page"]::after {
            transform: scaleX(1);
        }

        .card-hover {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px -8px rgba(18, 48, 74, 0.10);
        }

        header#main-header {
            transition: box-shadow 0.25s ease, background-color 0.25s ease;
        }
        header#main-header.is-scrolled {
            box-shadow: 0 4px 20px rgba(18, 48, 74, 0.08);
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-hero,
            .reveal-item {
                opacity: 1 !important;
                transform: none !important;
                animation: none !important;
                transition: none !important;
            }
            .card-hover:hover {
                transform: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-background text-on-background font-body antialiased">
<div class="min-h-screen flex flex-col">

    <!-- Top Utility Bar -->
    <div class="bg-primary text-on-primary border-b border-secondary">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-2 flex flex-wrap items-center justify-between gap-gutter-sm">
            <p class="font-body text-body-sm text-primary-container">
                Pemerintah Kabupaten Sumenep — Dinas Perumahan Rakyat, Kawasan Permukiman dan Perhubungan
            </p>
            <div class="flex items-center gap-gutter-md">
                <a href="{{ route('pengumuman') }}" class="font-label text-label-md text-on-primary hover:underline">Informasi Cuaca Maritim</a>
                <span class="text-outline opacity-40" aria-hidden="true">|</span>
                <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-on-primary hover:underline">
                    <i data-lucide="lock" class="w-3.5 h-3.5" aria-hidden="true"></i>
                    <span>Portal Admin</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Institutional Header -->
    <header id="main-header" class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="flex items-center justify-between h-16 gap-gutter-md">
                <!-- Brand Identity -->
                <a href="{{ route('beranda') }}" class="flex items-center gap-3 shrink-0">
                    <div class="w-10 h-10 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
                        <i data-lucide="anchor" class="w-5 h-5" aria-hidden="true"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-md text-primary leading-tight">DISPERKIMHUB</span>
                        <span class="font-body text-body-sm text-on-surface-variant leading-tight">Transportasi Laut Sumenep</span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav aria-label="Navigasi Utama" class="hidden xl:flex items-center gap-1">
                    @php
                        $navItems = [
                            ['label' => 'Beranda', 'route' => 'beranda', 'active' => request()->routeIs('beranda')],
                            ['label' => 'Jadwal Kapal', 'route' => 'jadwal', 'active' => request()->routeIs('jadwal')],
                            ['label' => 'Kepulauan', 'route' => 'wilayah', 'active' => request()->routeIs('wilayah*')],
                            ['label' => 'Pelabuhan', 'route' => 'pelabuhan', 'active' => request()->routeIs('pelabuhan')],
                            ['label' => 'Rute & Lintasan', 'route' => 'lintasan', 'active' => request()->routeIs('lintasan')],
                            ['label' => 'Armada', 'route' => 'armada', 'active' => request()->routeIs('armada')],
                            ['label' => 'Informasi', 'route' => 'informasi', 'active' => request()->routeIs('informasi')],
                            ['label' => 'Pengumuman', 'route' => 'pengumuman', 'active' => request()->routeIs('pengumuman')],
                            ['label' => 'Kontak', 'route' => 'kontak', 'active' => request()->routeIs('kontak')],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           @if($item['active']) aria-current="page" @endif
                           class="nav-link-animated px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'bg-primary-container text-on-primary-container' : 'text-on-surface hover:bg-surface-container' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-nav-drawer" class="xl:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant bg-surface text-on-surface hover:bg-surface-container">
                    <i data-lucide="menu" class="w-5 h-5" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <nav id="mobile-nav-drawer" aria-label="Navigasi Mobile" class="hidden xl:hidden border-t border-outline-variant bg-surface px-gutter-md py-3">
            <div class="flex flex-col gap-1">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       @if($item['active']) aria-current="page" @endif
                       class="px-3 py-2.5 rounded font-label text-label-lg {{ $item['active'] ? 'bg-primary-container text-on-primary-container' : 'text-on-surface hover:bg-surface-container' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Institutional Footer -->
    <footer class="bg-primary text-on-primary border-t border-secondary mt-auto">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-10 grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
            <div class="flex flex-col gap-2">
                <h2 class="font-headline text-title-lg text-on-primary">Disperkimhub Kabupaten Sumenep</h2>
                <p class="font-body text-body-sm text-primary-container max-w-sm">
                    Dinas Perumahan Rakyat, Kawasan Permukiman dan Perhubungan Kabupaten Sumenep. Portal resmi informasi transportasi laut dan kepulauan.
                </p>
            </div>
            <div class="flex flex-col gap-2">
                <h3 class="font-label text-label-lg text-on-primary">Navigasi Layanan</h3>
                <ul class="flex flex-col gap-1.5 font-body text-body-sm text-primary-container">
                    <li><a href="{{ route('jadwal') }}" class="hover:underline">Jadwal Keberangkatan Kapal</a></li>
                    <li><a href="{{ route('pelabuhan') }}" class="hover:underline">Informasi Pelabuhan</a></li>
                    <li><a href="{{ route('wilayah') }}" class="hover:underline">Wilayah Kepulauan</a></li>
                    <li><a href="{{ route('lintasan') }}" class="hover:underline">Rute &amp; Lintasan</a></li>
                    <li><a href="{{ route('pengumuman') }}" class="hover:underline">Pengumuman Resmi</a></li>
                </ul>
            </div>
            <div class="flex flex-col gap-2">
                <h3 class="font-label text-label-lg text-on-primary">Alamat Kantor</h3>
                <p class="font-body text-body-sm text-primary-container">
                    Jl. Urip Sumoharjo No. 5, Kabupaten Sumenep, Jawa Timur<br>
                    Jam Layanan: Senin – Jumat, 08:00 – 15:30 WIB<br>
                    Telepon: (0328) 662123
                </p>
            </div>
        </div>
        <div class="border-t border-secondary">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-4 flex flex-wrap items-center justify-between gap-2 font-body text-body-sm text-primary-container">
                <span>© {{ date('Y') }} Disperkimhub Kabupaten Sumenep. Hak Cipta Dilindungi.</span>
                <a href="{{ route('admin.login') }}" class="hover:underline">Dasbor Administrasi</a>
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
</script>
@stack('scripts')
</body>
</html>
