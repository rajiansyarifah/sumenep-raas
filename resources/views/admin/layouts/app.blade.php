<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dasbor Administrasi') — Disperkimhub Kabupaten Sumenep</title>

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
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@500&family=Open+Sans:wght@400;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>

    <!-- Stitch Design System Component Layer for Admin CRUD Views -->
    <style>
        .topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }
        .topbar h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: #1E293B;
            line-height: 1.3;
        }
        .topbar p {
            font-size: 14px;
            color: #475569;
            margin-top: 2px;
        }
        .content-card, .card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .content-header, .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #FFFFFF;
        }
        .content-header h2, .card-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
            font-weight: 600;
            color: #1E293B;
            margin: 0;
        }
        .card-body {
            padding: 20px;
        }
        .table-wrapper, .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        .table-wrapper table, .table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        .table-wrapper th, .table th {
            background: #F1F5F9;
            color: #475569;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.25px;
            padding: 12px 16px;
            border-bottom: 1px solid #E2E8F0;
        }
        .table-wrapper td, .table td {
            padding: 14px 16px;
            border-bottom: 1px solid #E2E8F0;
            color: #1E293B;
            vertical-align: middle;
        }
        .table-wrapper tbody tr:hover, .table tbody tr:hover {
            background: #F5F7FA;
        }
        .btn, .btn-primary, .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 6px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 120ms ease-out, color 120ms ease-out;
        }
        .btn-primary {
            background: #12304A;
            color: #FFFFFF;
            border: 1px solid #12304A;
        }
        .btn-primary:hover {
            background: #256D9B;
            border-color: #256D9B;
        }
        .btn-secondary {
            background: #FFFFFF;
            color: #1E293B;
            border: 1px solid #CBD5E1;
        }
        .btn-secondary:hover {
            background: #F1F5F9;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        .btn-action-edit {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #1E293B;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }
        .btn-action-edit:hover {
            background: #F1F5F9;
        }
        .btn-action-delete {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #DC2626;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-action-delete:hover {
            background: #FEE2E2;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 6px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-success { background: #DCFCE7; color: #14532D; }
        .badge-warning { background: #FEF3C7; color: #78350F; }
        .badge-danger { background: #FEE2E2; color: #7F1D1D; }
        .badge-info { background: #E6F2FF; color: #003450; }
        .badge-secondary { background: #F1F5F9; color: #475569; }
        .form-group { margin-bottom: 16px; }
        .form-label, .form-group label {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: #1E293B;
            margin-bottom: 6px;
        }
        .form-control, .form-group input[type="text"], .form-group input[type="email"], .form-group input[type="password"], .form-group input[type="number"], .form-group input[type="time"], .form-group input[type="date"], .form-group select, .form-group textarea {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            background: #FFFFFF;
            color: #1E293B;
            font-size: 14px;
        }
        .form-control:focus, .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #256D9B;
            box-shadow: 0 0 0 1px #256D9B;
        }
        @keyframes adminFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        main > * {
            animation: adminFadeIn 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        #admin-sidebar nav a {
            transition: transform 0.18s ease-out, background-color 0.15s ease, color 0.15s ease;
        }
        #admin-sidebar nav a:hover {
            transform: translateX(3px);
        }
        .content-card, .card {
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-background text-on-background font-body antialiased">
<div class="min-h-screen flex">

    @include('admin.layouts.sidebar')

    <!-- Main Admin Workspace -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="sticky top-0 z-20 h-16 bg-surface border-b border-outline-variant px-gutter-md lg:px-gutter-lg flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button id="sidebar-toggle-btn" type="button" aria-label="Buka navigasi admin" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant bg-surface text-on-surface hover:bg-surface-container">
                    <i data-lucide="menu" class="w-4 h-4" aria-hidden="true"></i>
                </button>
                <nav aria-label="Breadcrumb" class="font-body text-body-sm text-on-surface-variant">
                    <span>Dasbor</span> <span aria-hidden="true">/</span> <span class="text-on-surface font-semibold">@yield('title', 'Ringkasan Operasional')</span>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-outline-variant bg-background text-on-surface-variant font-mono text-mono-sm tabular-nums">
                    <i data-lucide="calendar-clock" class="w-3.5 h-3.5 text-secondary" aria-hidden="true"></i>
                    <span data-realtime-clock>{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y • H:i:s') }} WIB</span>
                </span>
                <a href="{{ route('admin.status-operasional.index') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:bg-surface-container transition-colors duration-state-change">
                    <i data-lucide="activity" class="w-3.5 h-3.5 text-secondary" aria-hidden="true"></i>
                    <span>Status Cepat</span>
                </a>
                <div class="relative" id="admin-profile-dropdown-wrapper">
                    <button type="button" id="admin-profile-btn" onclick="document.getElementById('admin-profile-menu').classList.toggle('hidden')"
                            class="flex items-center gap-2.5 px-2 py-1 rounded-md hover:bg-surface-container transition-colors cursor-pointer">
                        <div class="hidden sm:flex flex-col items-end">
                            <span class="font-label text-label-md text-on-surface">{{ auth('admin')->user()->name ?? 'Operator Bidang Pelayaran' }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant">Disperkimhub Sumenep</span>
                        </div>
                        <div class="w-9 h-9 rounded bg-primary-container text-on-primary-container flex items-center justify-center font-label text-label-md">
                            {{ strtoupper(substr(auth('admin')->user()->name ?? 'AD', 0, 2)) }}
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-on-surface-variant" aria-hidden="true"></i>
                    </button>

                    <div id="admin-profile-menu" class="hidden absolute right-0 mt-2 w-48 bg-surface border border-outline-variant rounded-md shadow-lg py-1 z-50">
                        <button type="button" onclick="document.getElementById('admin-profile-menu').classList.add('hidden'); document.getElementById('admin-password-modal').classList.remove('hidden');"
                                class="w-full px-4 py-2 text-left text-sm text-on-surface hover:bg-surface-container flex items-center gap-2">
                            <i data-lucide="key-round" class="w-4 h-4 text-secondary" aria-hidden="true"></i>
                            <span>Ubah Password</span>
                        </button>
                        <div class="border-t border-outline-variant my-1"></div>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full px-4 py-2 text-left text-sm text-danger hover:bg-danger-container/40 flex items-center gap-2 font-semibold">
                                <i data-lucide="log-out" class="w-4 h-4" aria-hidden="true"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Admin Content -->
        <main class="flex-1 p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-lg max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="p-4 rounded bg-success-container text-on-success-container font-body text-body-md flex items-center gap-2 border border-success/20">
                    <i data-lucide="check-circle" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded bg-danger-container text-on-danger-container font-body text-body-md flex items-center gap-2 border border-danger/20">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded bg-danger-container text-on-danger-container font-body text-body-md border border-danger/20">
                    <strong class="font-label text-label-lg block mb-1">Terdapat kesalahan input:</strong>
                    <ul class="list-disc pl-5 text-body-sm">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</div>

<script>
    const sidebar = document.getElementById('admin-sidebar');
    const toggleBtn = document.getElementById('sidebar-toggle-btn');
    const closeSidebarBtn = document.getElementById('sidebar-close-btn');
    function toggleAdminSidebar() {
        if (!sidebar) return;
        sidebar.classList.toggle('hidden');
        sidebar.classList.toggle('fixed');
        sidebar.classList.toggle('inset-y-0');
        sidebar.classList.toggle('left-0');
        sidebar.classList.toggle('z-40');
    }
    if (toggleBtn) toggleBtn.addEventListener('click', toggleAdminSidebar);
    if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', toggleAdminSidebar);

    function updateAdminRealtimeClock() {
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
    }
    updateAdminRealtimeClock();
    setInterval(updateAdminRealtimeClock, 1000);

    // Close profile dropdown when clicking outside
    document.addEventListener('click', function (e) {
        const wrapper = document.getElementById('admin-profile-dropdown-wrapper');
        const menu = document.getElementById('admin-profile-menu');
        if (wrapper && menu && !wrapper.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });

    // Keterangan wajib diisi + tombol reset pada setiap formulir input
    document.querySelectorAll('main form').forEach(function (form) {
        const hasInput = form.querySelector('input[type="text"], input[type="email"], input[type="password"], input[type="number"], input[type="date"], input[type="time"], input[type="file"], select, textarea');
        if (!hasInput) return;

        // Legend wajib diisi
        if (!form.dataset.hasRequiredLegend && !form.closest('#admin-profile-dropdown-wrapper')) {
            form.dataset.hasRequiredLegend = '1';
            const legend = document.createElement('div');
            legend.className = 'mb-4 px-3 py-2 rounded bg-slate-50 border border-slate-200 text-xs text-slate-600';
            legend.innerHTML = '<span class="text-danger font-bold">*</span> <strong>Wajib diisi.</strong> Kolom bertanda bintang merah wajib dilengkapi, kolom tanpa tanda bintang bersifat opsional.';
            form.prepend(legend);
        }

        // Tambahkan keterangan "wajib diisi" pada setiap label bertanda bintang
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

        // Tombol reset untuk setiap form yang memiliki tombol submit
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        const hasReset = form.querySelector('button[type="reset"], input[type="reset"]');
        if (submitBtn && !hasReset) {
            const resetBtn = document.createElement('button');
            resetBtn.type = 'reset';
            resetBtn.className = 'btn btn-secondary';
            resetBtn.innerHTML = '<span>Reset</span>';
            if (submitBtn.tagName === 'BUTTON') {
                submitBtn.insertAdjacentElement('afterend', resetBtn);
            } else {
                submitBtn.parentNode.insertBefore(resetBtn, submitBtn.nextSibling);
            }
        }
    });

    // Peningkatan tabel admin: pencarian, urutkan, dan unduh PDF
    document.querySelectorAll('main table').forEach(function (table, idx) {
        if (table.dataset.enhanced) return;
        table.dataset.enhanced = '1';

        const toolbar = document.createElement('div');
        toolbar.className = 'flex flex-wrap items-center justify-between gap-3 mb-3 p-3 bg-slate-50 border border-slate-200 rounded-md';

        const searchWrap = document.createElement('div');
        searchWrap.className = 'flex items-center gap-2 flex-1 min-w-[220px]';
        const searchInput = document.createElement('input');
        searchInput.type = 'search';
        searchInput.placeholder = 'Cari data di tabel...';
        searchInput.className = 'w-full max-w-xs h-9 px-3 rounded border border-slate-300 bg-white text-sm text-slate-800 focus:border-secondary focus:ring-1 focus:ring-secondary';
        searchWrap.appendChild(searchInput);

        const actionsWrap = document.createElement('div');
        actionsWrap.className = 'flex items-center gap-2';

        const sortHint = document.createElement('span');
        sortHint.className = 'hidden sm:inline text-xs text-slate-500';
        sortHint.textContent = 'Klik header kolom untuk urutkan (Asc/Desc)';

        const downloadBtn = document.createElement('button');
        downloadBtn.type = 'button';
        downloadBtn.className = 'h-9 inline-flex items-center gap-1.5 px-3 rounded bg-primary text-white text-xs font-semibold hover:bg-secondary transition-colors cursor-pointer';
        downloadBtn.innerHTML = '<span>Download PDF</span>';

        actionsWrap.appendChild(sortHint);
        actionsWrap.appendChild(downloadBtn);
        toolbar.appendChild(searchWrap);
        toolbar.appendChild(actionsWrap);

        table.parentNode.insertBefore(toolbar, table);

        const tbody = table.querySelector('tbody');
        if (!tbody) return;

        // Search filter
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            Array.from(tbody.querySelectorAll('tr')).forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(q) ? '' : 'none';
            });
        });

        // Ascending / Descending sort on header click
        const headers = table.querySelectorAll('thead th');
        headers.forEach(function (th, colIndex) {
            if (th.textContent.trim().toLowerCase() === 'aksi') return;
            th.style.cursor = 'pointer';
            th.title = 'Klik untuk mengurutkan Ascending / Descending';
            let asc = true;
            const indicator = document.createElement('span');
            indicator.className = 'ml-1 text-xs text-slate-400';
            indicator.textContent = '↕';
            th.appendChild(indicator);

            th.addEventListener('click', function () {
                const rows = Array.from(tbody.querySelectorAll('tr'));
                rows.sort(function (a, b) {
                    const aText = (a.children[colIndex]?.textContent || '').trim();
                    const bText = (b.children[colIndex]?.textContent || '').trim();
                    const aNum = parseFloat(aText.replace(/[^0-9.-]/g, ''));
                    const bNum = parseFloat(bText.replace(/[^0-9.-]/g, ''));
                    if (!isNaN(aNum) && !isNaN(bNum) && aText !== '' && bText !== '') {
                        return asc ? aNum - bNum : bNum - aNum;
                    }
                    return asc ? aText.localeCompare(bText, 'id') : bText.localeCompare(aText, 'id');
                });
                headers.forEach(function (h) {
                    const ind = h.querySelector('span:last-child');
                    if (ind && ['↕', '↑', '↓'].includes(ind.textContent)) ind.textContent = '↕';
                });
                indicator.textContent = asc ? '↑' : '↓';
                asc = !asc;
                rows.forEach(function (r) { tbody.appendChild(r); });
            });
        });

        // Download PDF rapi
        downloadBtn.addEventListener('click', function () {
            if (!window.jspdf || !window.jspdf.jsPDF) {
                alert('Pustaka PDF belum termuat. Periksa koneksi internet Anda lalu coba lagi.');
                return;
            }

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });

            const title = (document.querySelector('main h1')?.innerText || document.title || 'Data Admin').trim();
            const now = new Date().toLocaleString('id-ID', { timeZone: 'Asia/Jakarta' });

            doc.setFontSize(16);
            doc.setTextColor(18, 48, 74);
            doc.text('DISPERKIMHUB KABUPATEN SUMENEP', 40, 40);
            doc.setFontSize(11);
            doc.setTextColor(71, 85, 105);
            doc.text(title, 40, 58);
            doc.setFontSize(9);
            doc.text('Dicetak: ' + now + ' WIB', 40, 74);

            const head = [];
            const body = [];

            Array.from(table.querySelectorAll('thead tr')).forEach(function (tr) {
                head.push(Array.from(tr.querySelectorAll('th')).map(function (th) {
                    return th.innerText.replace(/\s+/g, ' ').trim();
                }));
            });

            Array.from(tbody.querySelectorAll('tr')).forEach(function (row) {
                if (row.style.display === 'none') return;
                body.push(Array.from(row.querySelectorAll('td')).map(function (cell) {
                    return cell.innerText.replace(/\s+/g, ' ').trim();
                }));
            });

            if (body.length === 0) {
                doc.setFontSize(11);
                doc.text('Tidak ada data untuk diunduh.', 40, 100);
            } else if (doc.autoTable) {
                doc.autoTable({
                    head: head,
                    body: body,
                    startY: 90,
                    margin: { left: 40, right: 40 },
                    styles: { fontSize: 8, cellPadding: 5, overflow: 'linebreak', textColor: [30, 41, 59] },
                    headStyles: { fillColor: [18, 48, 74], textColor: 255, fontStyle: 'bold' },
                    alternateRowStyles: { fillColor: [245, 247, 250] },
                    columnStyles: { 0: { cellWidth: 30 } },
                });
            }

            const totalPages = doc.internal.getNumberOfPages();
            for (let i = 1; i <= totalPages; i++) {
                doc.setPage(i);
                doc.setFontSize(8);
                doc.setTextColor(100, 116, 139);
                doc.text('Halaman ' + i + ' dari ' + totalPages, doc.internal.pageSize.getWidth() - 100, doc.internal.pageSize.getHeight() - 20);
            }

            const safeName = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '') || 'data-admin';
            doc.save('data-' + safeName + '.pdf');
        });
    });
</script>

<!-- Modal Ubah Password Admin -->
<div id="admin-password-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-surface border border-outline-variant rounded-md max-w-md w-full p-6 shadow-lg flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <h3 class="font-headline text-lg font-bold text-on-surface">Ubah Password</h3>
            <button type="button" onclick="document.getElementById('admin-password-modal').classList.add('hidden')" class="text-on-surface-variant hover:text-on-surface">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <p class="text-sm text-on-surface-variant leading-relaxed">
            Masukkan password lama Anda, lalu tentukan password baru.
        </p>

        <form action="{{ route('admin.ubah-password') }}" method="POST" class="flex flex-col gap-3" data-no-enhance="1">
            @csrf

            <label class="flex flex-col gap-1">
                <span class="font-label text-xs font-semibold text-on-surface">Masukkan Password Lama <span class="text-danger">*</span></span>
                <input type="password" name="password_lama" required
                       class="h-10 px-3 rounded border border-outline bg-surface text-on-surface text-sm focus:border-secondary focus:ring-1 focus:ring-secondary">
            </label>

            <label class="flex flex-col gap-1">
                <span class="font-label text-xs font-semibold text-on-surface">Masukkan Password Baru <span class="text-danger">*</span></span>
                <input type="password" name="password_baru" required minlength="6"
                       class="h-10 px-3 rounded border border-outline bg-surface text-on-surface text-sm focus:border-secondary focus:ring-1 focus:ring-secondary">
            </label>

            <label class="flex flex-col gap-1">
                <span class="font-label text-xs font-semibold text-on-surface">Konfirmasi Password Baru <span class="text-danger">*</span></span>
                <input type="password" name="password_baru_confirmation" required minlength="6"
                       class="h-10 px-3 rounded border border-outline bg-surface text-on-surface text-sm focus:border-secondary focus:ring-1 focus:ring-secondary">
            </label>

            <span class="text-[11px] text-danger">(wajib diisi)</span>

            <div class="flex items-center justify-end gap-2 pt-1">
                <button type="reset" class="px-4 py-2 rounded border border-outline bg-surface text-on-surface text-xs font-semibold hover:bg-background">
                    Reset
                </button>
                <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary text-xs font-semibold hover:bg-secondary">
                    Simpan Password Baru
                </button>
            </div>
        </form>
    </div>
</div>
@stack('scripts')
</body>
</html>
