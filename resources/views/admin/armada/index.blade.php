
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Armada | LINTAS RAAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family:'Inter',sans-serif;
            background:#f4f6f9;
            color:#1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            width:260px;
            height:100vh;
            position:fixed;
            top:0;
            left:0;
            background:#102c4e;
            color:white;
            padding:25px 18px;
            display:flex;
            flex-direction:column;
            z-index:100;
        }

        .brand {
            padding:5px 12px 25px;
            border-bottom:1px solid rgba(255,255,255,.15);
            margin-bottom:25px;
        }

        .brand h2 {
            font-size:20px;
            font-weight:800;
            letter-spacing:.5px;
        }

        .brand p {
            font-size:11px;
            color:#a9bfd6;
            margin-top:7px;
            letter-spacing:1px;
        }

        .sidebar-title {
            font-size:11px;
            color:#91a9c2;
            font-weight:700;
            padding:0 12px;
            margin-bottom:12px;
            letter-spacing:1px;
        }

        .sidebar-menu {
            display:flex;
            flex-direction:column;
            gap:7px;
        }

        .sidebar-menu a {
            display:flex;
            align-items:center;
            gap:12px;
            padding:13px 15px;
            color:#cbd5e1;
            text-decoration:none;
            border-radius:9px;
            font-size:14px;
            font-weight:500;
            transition:.2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background:#24466d;
            color:#fff;
        }

        .menu-icon {
            width:22px;
            text-align:center;
            font-size:17px;
        }

        .sidebar-bottom {
            margin-top:auto;
            border-top:1px solid rgba(255,255,255,.15);
            padding-top:18px;
        }

        .logout-btn {
            width:100%;
            display:flex;
            align-items:center;
            gap:12px;
            padding:13px 15px;
            border:none;
            border-radius:9px;
            background:transparent;
            color:#fca5a5;
            cursor:pointer;
            font-size:14px;
            font-family:inherit;
            text-align:left;
        }

        .logout-btn:hover {
            background:#7f1d1d;
            color:white;
        }

        /* MAIN */
        .main-content {
            margin-left:260px;
            padding:30px;
            min-height:100vh;
        }

        .topbar {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:28px;
        }

        .topbar h1 {
            font-size:24px;
            color:#102c4e;
            font-weight:800;
        }

        .topbar p {
            color:#64748b;
            font-size:13px;
            margin-top:7px;
        }

        .admin-label {
            background:white;
            padding:11px 17px;
            border-radius:9px;
            font-size:13px;
            color:#102c4e;
            font-weight:700;
            box-shadow:0 2px 10px rgba(0,0,0,.04);
        }

        /* WELCOME */
        .welcome-card {
            background:linear-gradient(120deg,#102c4e,#24527c);
            padding:25px 30px;
            border-radius:12px;
            color:white;
            margin-bottom:25px;
        }

        .welcome-card h2 {
            font-size:20px;
            margin-bottom:8px;
        }

        .welcome-card p {
            color:#d4e2f0;
            font-size:13px;
            line-height:1.7;
        }

        /* STATISTIK */
        .stats-grid {
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:18px;
            margin-bottom:25px;
        }

        .stat-card {
            background:white;
            padding:22px;
            border-radius:12px;
            border:1px solid #e8edf3;
            box-shadow:0 2px 10px rgba(0,0,0,.03);
            transition:.2s;
        }

        .stat-card:hover {
            transform:translateY(-3px);
            box-shadow:0 5px 15px rgba(16,44,78,.08);
        }

        .stat-card .icon {
            font-size:24px;
            margin-bottom:14px;
            background:#eaf2fb;
            width:45px;
            height:45px;
            border-radius:10px;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .stat-card h3 {
            font-size:27px;
            color:#102c4e;
            margin-bottom:6px;
        }

        .stat-card p {
            font-size:13px;
            color:#64748b;
        }

        /* TABEL */
        .content-card {
            background:white;
            border-radius:12px;
            padding:24px;
            border:1px solid #e8edf3;
            box-shadow:0 2px 10px rgba(0,0,0,.03);
        }

        .content-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }

        .content-header h2 {
            font-size:17px;
            color:#102c4e;
        }

        .btn-tambah {
            background:linear-gradient(120deg,#102c4e,#24527c);
            color:white;
            padding:11px 16px;
            border-radius:8px;
            font-size:12px;
            font-weight:700;
            text-decoration:none;
            transition:.2s;
        }

        .btn-tambah:hover {
            background:#102c4e;
            box-shadow:0 3px 10px rgba(16,44,78,.2);
        }

        .table-wrapper {
            width:100%;
            overflow-x:auto;
        }

        table {
            width:100%;
            border-collapse:collapse;
            min-width:750px;
        }

        th,td {
            padding:14px 12px;
            text-align:left;
            border-bottom:1px solid #edf1f5;
            font-size:12px;
        }

        th {
            color:#102c4e;
            background:#eaf2fb;
            font-weight:700;
        }

        td {
            color:#334155;
        }

        tbody tr:hover {
            background:#f3f8fd;
        }

        .empty-data {
            text-align:center;
            color:#94a3b8;
            padding:30px;
        }

        /* STATUS */
        .status {
            display:inline-block;
            padding:6px 10px;
            border-radius:20px;
            font-size:11px;
            font-weight:700;
        }

        .status-aktif {
            background:#dbeafe;
            color:#1e40af;
        }

        .status-nonaktif {
            background:#fee2e2;
            color:#991b1b;
        }

        /* AKSI */
        .action {
            display:flex;
            align-items:center;
            gap:7px;
        }

        .btn-edit,
        .btn-hapus {
            padding:7px 10px;
            border:none;
            border-radius:6px;
            font-size:11px;
            font-weight:700;
            text-decoration:none;
            cursor:pointer;
            font-family:inherit;
        }

        .btn-edit {
            background:#dbeafe;
            color:#1d4ed8;
        }

        .btn-edit:hover {
            background:#bfdbfe;
        }

        .btn-hapus {
            background:#fee2e2;
            color:#b91c1c;
        }

        .btn-hapus:hover {
            background:#fecaca;
        }

        @media(max-width:900px) {
            .sidebar { width:220px; }
            .main-content { margin-left:220px; padding:22px; }
            .stats-grid { grid-template-columns:repeat(2,1fr); }
        }

        @media(max-width:600px) {
            .sidebar {
                width:100%;
                height:auto;
                position:relative;
            }

            .main-content {
                margin-left:0;
                padding:18px;
            }

            .stats-grid {
                grid-template-columns:1fr;
            }

            .topbar {
                align-items:flex-start;
                flex-direction:column;
                gap:15px;
            }

            .content-header {
                align-items:flex-start;
                flex-direction:column;
                gap:15px;
            }
        }
    </style>
</head>

<body>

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
            <h1>Data Armada</h1>
            <p>{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        <div class="admin-label">
            👤 Administrator
        </div>
    </div>

    <section class="welcome-card">
        <h2>Manajemen Data Armada 🚢</h2>
        <p>
            Kelola informasi armada kapal LINTAS RAAS melalui halaman ini.
            Admin dapat melihat, menambahkan, mengubah, dan menghapus
            data armada kapal.
        </p>
    </section>

    <!-- STATISTIK -->
    <section class="stats-grid">

        <div class="stat-card">
            <div class="icon">🚢</div>
            <h3>{{ $armadas->count() }}</h3>
            <p>Total Armada</p>
        </div>

        <div class="stat-card">
            <div class="icon">⚓</div>
            <h3>{{ $armadas->where('status', 'Aktif')->count() }}</h3>
            <p>Armada Aktif</p>
        </div>

        <div class="stat-card">
            <div class="icon">📋</div>
            <h3>{{ $armadas->where('status', 'Nonaktif')->count() }}</h3>
            <p>Armada Nonaktif</p>
        </div>

    </section>

    <!-- DAFTAR ARMADA -->
    <section class="content-card">

        <div class="content-header">
            <h2>Daftar Armada Kapal</h2>

            <a href="{{ route('admin.armada.create') }}" class="btn-tambah">
                + Tambah Armada
            </a>
        </div>

        <div class="table-wrapper">
            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kapal</th>
                        <th>Jenis Kapal</th>
                        <th>Kapasitas Penumpang</th>
                        <th>Kapasitas Kendaraan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($armadas as $armada)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $armada->nama_kapal }}</strong>
                            </td>

                            <td>{{ $armada->jenis_kapal }}</td>

                            <td>{{ $armada->kapasitas_penumpang }} orang</td>

                            <td>{{ $armada->kapasitas_kendaraan }} unit</td>

                            <td>
                                @if(strtolower($armada->status) == 'aktif')
                                    <span class="status status-aktif">Aktif</span>
                                @else
                                    <span class="status status-nonaktif">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="action">

                                    <a href="{{ route('admin.armada.edit', $armada->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.armada.destroy', $armada->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data armada ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty-data">
                                Belum ada data armada kapal.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </section>

</main>

</body>
</html>
