
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk | LINTAS RAAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

        .brand h2 {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand p {
            font-size: 11px;
            color: #a9bfd6;
            margin-top: 7px;
            letter-spacing: 1px;
        }

        .sidebar-title {
            font-size: 11px;
            color: #91a9c2;
            font-weight: 700;
            padding: 0 12px;
            margin-bottom: 12px;
            letter-spacing: 1px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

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

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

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

        .logout-btn:hover {
            background: #7f1d1d;
            color: white;
        }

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

        .topbar h1 {
            font-size: 24px;
            color: #102c4e;
            font-weight: 800;
        }

        .topbar p {
            color: #64748b;
            font-size: 13px;
            margin-top: 7px;
        }

        .admin-label {
            background: white;
            padding: 11px 17px;
            border-radius: 9px;
            font-size: 13px;
            color: #102c4e;
            font-weight: 700;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        /* WELCOME */
        .welcome-card {
            background: linear-gradient(120deg, #102c4e, #24527c);
            padding: 30px;
            border-radius: 12px;
            color: white;
            margin-bottom: 25px;
        }

        .welcome-card h2 {
            font-size: 21px;
            margin-bottom: 10px;
        }

        .welcome-card p {
            color: #d4e2f0;
            font-size: 13px;
            line-height: 1.7;
        }

        /* CONTENT CARD */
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

        .content-header h2 {
            font-size: 17px;
            color: #102c4e;
        }

        .content-header p {
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
        }

        .total-badge {
            background: #eaf1f8;
            color: #24527c;
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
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

        td {
            color: #334155;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .sender-name {
            color: #102c4e;
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .unread {
            background: #fff4d8;
            color: #a36c00;
        }

        .read {
            background: #dcfce7;
            color: #15803d;
        }

        /* TOMBOL AKSI */
        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            border: none;
            border-radius: 7px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-view {
            background: #eaf1f8;
            color: #24527c;
        }

        .btn-view:hover {
            background: #24527c;
            color: white;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-delete:hover {
            background: #b91c1c;
            color: white;
        }

        .empty-data {
            text-align: center;
            color: #94a3b8;
            padding: 30px;
        }

        /* ALERT */
        .alert-success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media(max-width: 900px) {
            .sidebar {
                width: 220px;
            }

            .main-content {
                margin-left: 220px;
                padding: 22px;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .content-card {
                padding: 16px;
            }

            .content-header {
                align-items: flex-start;
                gap: 12px;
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
            <h1>Pesan Masuk</h1>
            <p>{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        <div class="admin-label">
            👤 Administrator
        </div>
    </div>

    <section class="welcome-card">
        <h2>Pesan Masuk Pengunjung ✉️</h2>
        <p>
            Halaman ini digunakan untuk mengelola pesan, pertanyaan,
            dan masukan yang dikirimkan oleh pengunjung website LINTAS RAAS.
            Silakan periksa pesan yang masuk secara berkala.
        </p>
    </section>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <section class="content-card">

        <div class="content-header">
            <div>
                <h2>Daftar Pesan Masuk</h2>
                <p>Data pesan yang dikirim oleh pengunjung.</p>
            </div>

            <div class="total-badge">
                Total: {{ $pesanMasuks->count() }} Pesan
            </div>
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
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesanMasuks as $pesan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="sender-name">
                                {{ $pesan->nama }}
                            </td>

                            <td>{{ $pesan->email }}</td>

                            <td>{{ $pesan->subjek ?? '-' }}</td>

                            <td>
                                {{ $pesan->created_at ? $pesan->created_at->format('d-m-Y H:i') : '-' }}
                            </td>

                            <td>
                                @if($pesan->status == 'Belum Dibaca')
                                    <span class="status unread">
                                        Belum Dibaca
                                    </span>
                                @else
                                    <span class="status read">
                                        Sudah Dibaca
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a href="{{ route('admin.pesan-masuk.show', $pesan->id) }}"
                                       class="btn btn-view">
                                        Lihat
                                    </a>

                                    <form action="{{ route('admin.pesan-masuk.destroy', $pesan->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-data">
                                Belum ada pesan masuk.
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
