
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | LINTAS RAAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f6f9;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #102c4e;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            padding: 5px 12px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            margin-bottom: 25px;
        }

        .brand h2 { font-size: 20px; font-weight: 800; letter-spacing: .5px; }
        .brand p { font-size: 11px; color: #a9bfd6; margin-top: 7px; letter-spacing: 1px; }

        .sidebar-title {
            font-size: 11px;
            color: #91a9c2;
            font-weight: 700;
            padding: 0 12px;
            margin-bottom: 12px;
            letter-spacing: 1px;
        }

        .sidebar-menu { display: flex; flex-direction: column; gap: 7px; }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #24466d;
            color: #fff;
        }

        .menu-icon { width: 22px; text-align: center; font-size: 17px; }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.15);
            padding-top: 18px;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            border: none;
            border-radius: 9px;
            background: transparent;
            color: #fca5a5;
            cursor: pointer;
            font-size: 14px;
            font-family: inherit;
            text-align: left;
        }

        .logout-btn:hover { background: #7f1d1d; color: white; }

        /* MAIN */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar h1 { font-size: 24px; color: #102c4e; font-weight: 800; }
        .topbar p { color: #64748b; font-size: 13px; margin-top: 7px; }

        /* DROPDOWN ADMIN */
        .admin-dropdown { position: relative; }

        .admin-label {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 9px 14px;
            border: 1px solid #e8edf3;
            border-radius: 9px;
            font-size: 13px;
            color: #102c4e;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
            transition: .2s;
        }

        .admin-label:hover { background: #f8fafc; }

        .admin-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #102c4e;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .dropdown-arrow { font-size: 12px; transition: .2s; }
        .admin-label.active .dropdown-arrow { transform: rotate(180deg); }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 53px;
            right: 0;
            width: 230px;
            background: white;
            border: 1px solid #e8edf3;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,.12);
            padding: 9px;
            z-index: 999;
        }

        .dropdown-menu.show {
            display: block;
            animation: dropdownShow .2s ease;
        }

        @keyframes dropdownShow {
            from { opacity: 0; transform: translateY(-7px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dropdown-header {
            padding: 12px;
            border-bottom: 1px solid #edf0f4;
            margin-bottom: 7px;
        }

        .dropdown-header strong {
            display: block;
            color: #102c4e;
            font-size: 13px;
        }

        .dropdown-header small {
            display: block;
            color: #64748b;
            font-size: 11px;
            margin-top: 5px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            padding: 11px 12px;
            border: none;
            background: white;
            color: #334155;
            text-decoration: none;
            font-size: 13px;
            border-radius: 8px;
            text-align: left;
            font-family: inherit;
        }

        .dropdown-item:hover { background: #f1f5f9; }
        .dropdown-divider { border-top: 1px solid #edf0f4; margin: 7px 0; }
        .dropdown-logout { width: 100%; cursor: pointer; color: #dc2626; }
        .dropdown-logout:hover { background: #fef2f2; }

        /* WELCOME */
        .welcome-card {
            background: linear-gradient(120deg, #102c4e, #24527c);
            padding: 30px;
            border-radius: 12px;
            color: white;
            margin-bottom: 25px;
        }

        .welcome-card h2 { font-size: 21px; margin-bottom: 10px; }
        .welcome-card p { color: #d4e2f0; font-size: 13px; line-height: 1.7; }

        /* STATISTIK */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e8edf3;
            box-shadow: 0 2px 10px rgba(0,0,0,.03);
        }

        .stat-card .icon { font-size: 24px; margin-bottom: 14px; }
        .stat-card h3 { font-size: 27px; color: #102c4e; margin-bottom: 6px; }
        .stat-card p { font-size: 13px; color: #64748b; }

        /* TABEL */
        .content-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #e8edf3;
            box-shadow: 0 2px 10px rgba(0,0,0,.03);
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .content-header h2 { font-size: 17px; color: #102c4e; }

        .content-header a {
            color: #24527c;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .table-wrapper { width: 100%; overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; min-width: 550px; }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #edf1f5;
            font-size: 12px;
        }

        th { color: #64748b; background: #f8fafc; font-weight: 700; }
        td { color: #334155; }
        .empty-data { text-align: center; color: #94a3b8; padding: 30px; }

        @media(max-width: 900px) {
            .sidebar { width: 220px; }
            .main-content { margin-left: 220px; padding: 22px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 600px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-content { margin-left: 0; padding: 18px; }
            .stats-grid { grid-template-columns: 1fr; }
            .topbar { align-items: flex-start; flex-direction: column; gap: 15px; }
            .admin-dropdown { align-self: flex-end; }
        }
    </style>
</head>

<body>

@php
    // Mengambil admin yang sedang login melalui guard admin
    $adminLogin = auth('admin')->user();

    // Mengambil data statistik
    $totalJadwal = \App\Models\JadwalKapal::count();
    $totalArmada = \App\Models\Armada::count();
    $totalInformasi = \App\Models\Informasi::count();
    $totalPengumuman = \App\Models\Pengumuman::count();
    $totalPesan = \App\Models\PesanMasuk::count();

    $pesanTerbaru = \App\Models\PesanMasuk::latest()->take(5)->get();

    // Nama dan username admin
    $namaAdmin = $adminLogin ? $adminLogin->name : 'Administrator';
    $usernameAdmin = $adminLogin ? $adminLogin->username : 'admin';
    $inisialAdmin = strtoupper(substr($namaAdmin, 0, 1));
@endphp

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <h2>🚢 LINTAS RAAS</h2>
        <p>SISTEM INFORMASI PELAYARAN</p>
    </div>

    <div class="sidebar-title">ADMINISTRATOR PANEL</div>

    <nav class="sidebar-menu">

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">🏠</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.jadwal-kapal.index') }}"
           class="{{ request()->routeIs('admin.jadwal-kapal.*') ? 'active' : '' }}">
            <span class="menu-icon">📅</span>
            <span>Jadwal Kapal</span>
        </a>

        <a href="{{ route('admin.armada.index') }}"
           class="{{ request()->routeIs('admin.armada.*') ? 'active' : '' }}">
            <span class="menu-icon">🚢</span>
            <span>Data Armada</span>
        </a>

        <a href="{{ route('admin.informasi.index') }}"
           class="{{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}">
            <span class="menu-icon">ℹ️</span>
            <span>Informasi</span>
        </a>

        <a href="{{ route('admin.pengumuman.index') }}"
           class="{{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">
            <span class="menu-icon">📢</span>
            <span>Pengumuman</span>
        </a>

        <a href="{{ route('admin.pesan-masuk.index') }}"
           class="{{ request()->routeIs('admin.pesan-masuk.*') ? 'active' : '' }}">
            <span class="menu-icon">✉️</span>
            <span>Pesan Masuk</span>
        </a>

    </nav>

    <div class="sidebar-bottom">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <span class="menu-icon">🚪</span>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>

<!-- KONTEN UTAMA -->
<main class="main-content">

    <div class="topbar">

        <div>
            <h1>Dashboard</h1>
            <p>{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        <!-- DROPDOWN ADMINISTRATOR -->
        <div class="admin-dropdown">

            <button type="button"
                    class="admin-label"
                    id="adminDropdownButton"
                    onclick="toggleAdminDropdown()">

                <span class="admin-avatar">{{ $inisialAdmin }}</span>
                <span>{{ $namaAdmin }}</span>
                <span class="dropdown-arrow">⌄</span>

            </button>

            <div class="dropdown-menu" id="adminDropdown">

                <div class="dropdown-header">
                    <strong>{{ $namaAdmin }}</strong>
                    <small>{{ '@' . $usernameAdmin }}</small>
                </div>

                <a href="#" class="dropdown-item"
                   onclick="event.preventDefault();">
                    <span>👤</span>
                    <span>Profil Administrator</span>
                </a>

                <a href="#" class="dropdown-item"
                   onclick="event.preventDefault();">
                    <span>⚙️</span>
                    <span>Pengaturan Akun</span>
                </a>

                <div class="dropdown-divider"></div>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item dropdown-logout">
                        <span>🚪</span>
                        <span>Logout</span>
                    </button>
                </form>

            </div>
        </div>

    </div>

    <section class="welcome-card">
        <h2>Selamat Datang, {{ $namaAdmin }} 👋</h2>
        <p>
            Selamat datang di halaman administrator LINTAS RAAS.
            Kelola jadwal kapal, data armada, informasi, pengumuman,
            dan pesan masuk melalui panel ini.
        </p>
    </section>

    <section class="stats-grid">

        <div class="stat-card">
            <div class="icon">📅</div>
            <h3>{{ $totalJadwal }}</h3>
            <p>Total Jadwal Kapal</p>
        </div>

        <div class="stat-card">
            <div class="icon">🚢</div>
            <h3>{{ $totalArmada }}</h3>
            <p>Total Data Armada</p>
        </div>

        <div class="stat-card">
            <div class="icon">ℹ️</div>
            <h3>{{ $totalInformasi }}</h3>
            <p>Total Informasi</p>
        </div>

        <div class="stat-card">
            <div class="icon">📢</div>
            <h3>{{ $totalPengumuman }}</h3>
            <p>Total Pengumuman</p>
        </div>

        <div class="stat-card">
            <div class="icon">✉️</div>
            <h3>{{ $totalPesan }}</h3>
            <p>Total Pesan Masuk</p>
        </div>

    </section>

    <section class="content-card">

        <div class="content-header">
            <h2>Pesan Masuk Terbaru</h2>
            <a href="{{ route('admin.pesan-masuk.index') }}">Lihat Semua →</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Subjek</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesanTerbaru as $pesan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pesan->nama }}</td>
                            <td>{{ $pesan->email }}</td>
                            <td>{{ $pesan->subjek ?? '-' }}</td>
                            <td>
                                {{ $pesan->created_at ? $pesan->created_at->format('d-m-Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-data">
                                Belum ada pesan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</main>

<script>
    function toggleAdminDropdown() {
        const menu = document.getElementById('adminDropdown');
        const button = document.getElementById('adminDropdownButton');

        menu.classList.toggle('show');
        button.classList.toggle('active');
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.querySelector('.admin-dropdown');
        const menu = document.getElementById('adminDropdown');
        const button = document.getElementById('adminDropdownButton');

        if (!dropdown.contains(event.target)) {
            menu.classList.remove('show');
            button.classList.remove('active');
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.getElementById('adminDropdown').classList.remove('show');
            document.getElementById('adminDropdownButton').classList.remove('active');
        }
    });
</script>

</body>
</html>
