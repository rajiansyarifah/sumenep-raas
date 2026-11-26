
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kapal Admin | LINTAS RAAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f6f9;
            color: #1e293b;
        }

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

        .brand h2 { font-size: 20px; font-weight: 800; }
        .brand p { font-size: 11px; color: #a9bfd6; margin-top: 7px; letter-spacing: 1px; }

        .sidebar-title {
            font-size: 11px;
            color: #91a9c2;
            font-weight: 700;
            padding: 0 12px;
            margin-bottom: 12px;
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
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #24466d;
            color: white;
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
        }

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
        }

        .dropdown-arrow { font-size: 12px; }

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

        .dropdown-menu.show { display: block; }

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
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .content-header h2 {
            font-size: 18px;
            color: #102c4e;
        }

        .btn-add {
            background: #102c4e;
            color: white;
            padding: 11px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-add:hover { background: #24527c; }

        .table-wrapper { width: 100%; overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #edf1f5;
            font-size: 12px;
        }

        th {
            color: #64748b;
            background: #f8fafc;
            font-weight: 700;
        }

        td { color: #334155; }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: #dcfce7;
            color: #15803d;
        }

        .status.batal {
            background: #fee2e2;
            color: #dc2626;
        }

        .action {
            display: flex;
            gap: 7px;
        }

        .btn-edit, .btn-delete {
            padding: 7px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 11px;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .empty-data {
            text-align: center;
            color: #94a3b8;
            padding: 30px;
        }

        .alert-success {
            padding: 13px 16px;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        @media(max-width: 900px) {
            .sidebar { width: 220px; }
            .main-content { margin-left: 220px; padding: 22px; }
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content { margin-left: 0; padding: 18px; }
            .topbar { align-items: flex-start; flex-direction: column; gap: 15px; }
            .admin-dropdown { align-self: flex-end; }
        }
    </style>
</head>

<body>

@php
    $adminLogin = auth('admin')->user();
    $namaAdmin = $adminLogin ? $adminLogin->name : 'Administrator';
    $usernameAdmin = $adminLogin ? $adminLogin->username : 'admin';
    $inisialAdmin = strtoupper(substr($namaAdmin, 0, 1));
@endphp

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

<main class="main-content">

    <div class="topbar">
        <div>
            <h1>Jadwal Kapal</h1>
            <p>{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        <div class="admin-dropdown">
            <button type="button" class="admin-label"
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

                <a href="#" class="dropdown-item" onclick="event.preventDefault();">
                    <span>👤</span>
                    <span>Profil Administrator</span>
                </a>

                <a href="#" class="dropdown-item" onclick="event.preventDefault();">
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

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <section class="content-card">

        <div class="content-header">
            <h2>Daftar Jadwal Kapal</h2>

            <a href="{{ route('admin.jadwal-kapal.create') }}" class="btn-add">
                + Tambah Jadwal
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kapal</th>
                        <th>Rute</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jadwals as $jadwal)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $jadwal->nama_kapal }}</td>
                            <td>{{ $jadwal->rute }}</td>
                            <td>
                                {{ $jadwal->tanggal_keberangkatan
                                    ? \Carbon\Carbon::parse($jadwal->tanggal_keberangkatan)->format('d-m-Y')
                                    : '-' }}
                            </td>
                            <td>{{ $jadwal->jam_keberangkatan }}</td>
                            <td>
                                <span class="status {{ strtolower($jadwal->status) == 'batal' ? 'batal' : '' }}">
                                    {{ $jadwal->status }}
                                </span>
                            </td>
                            <td>{{ $jadwal->keterangan ?? '-' }}</td>
                            <td>
                                <div class="action">
                                    <a href="{{ route('admin.jadwal-kapal.edit', $jadwal->id) }}"
                                       class="btn-edit">Edit</a>

                                    <form action="{{ route('admin.jadwal-kapal.destroy', $jadwal->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-data">
                                Belum ada data jadwal kapal.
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
        menu.classList.toggle('show');
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.querySelector('.admin-dropdown');
        const menu = document.getElementById('adminDropdown');

        if (!dropdown.contains(event.target)) {
            menu.classList.remove('show');
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.getElementById('adminDropdown').classList.remove('show');
        }
    });
</script>

</body>
</html>
