
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesan | LINTAS RAAS</title>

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

        /* DETAIL CARD */
        .content-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            border: 1px solid #e8edf3;
            box-shadow: 0 2px 10px rgba(0,0,0,.03);
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            padding-bottom: 17px;
            border-bottom: 1px solid #edf1f5;
        }

        .content-header h2 {
            font-size: 18px;
            color: #102c4e;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .unread {
            background: #fff4d8;
            color: #a36c00;
        }

        .read {
            background: #dcfce7;
            color: #15803d;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail-item {
            background: #f8fafc;
            border: 1px solid #edf1f5;
            border-radius: 9px;
            padding: 17px;
        }

        .detail-item.full {
            grid-column: 1 / -1;
        }

        .detail-item label {
            display: block;
            font-size: 11px;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 9px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .detail-item p {
            font-size: 13px;
            color: #1e293b;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .message-content {
            min-height: 150px;
            white-space: pre-line;
        }

        /* BUTTON */
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-back {
            background: #eaf1f8;
            color: #24527c;
        }

        .btn-back:hover {
            background: #d6e5f4;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-delete:hover {
            background: #b91c1c;
            color: white;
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

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-item.full {
                grid-column: auto;
            }

            .content-card {
                padding: 17px;
            }

            .content-header {
                align-items: flex-start;
                flex-direction: column;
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
            <h1>Detail Pesan Masuk</h1>
            <p>{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        <div class="admin-label">
            👤 Administrator
        </div>
    </div>

    <section class="welcome-card">
        <h2>Detail Pesan Pengunjung ✉️</h2>
        <p>
            Berikut adalah informasi lengkap pesan yang dikirimkan
            oleh pengunjung website LINTAS RAAS.
        </p>
    </section>

    <section class="content-card">

        <div class="content-header">
            <h2>Informasi Pesan</h2>

            @if($pesanMasuk->status == 'Belum Dibaca')
                <span class="status unread">Belum Dibaca</span>
            @else
                <span class="status read">Sudah Dibaca</span>
            @endif
        </div>

        <div class="detail-grid">

            <div class="detail-item">
                <label>Nama Pengirim</label>
                <p>{{ $pesanMasuk->nama }}</p>
            </div>

            <div class="detail-item">
                <label>Email Pengirim</label>
                <p>{{ $pesanMasuk->email }}</p>
            </div>

            <div class="detail-item">
                <label>Subjek Pesan</label>
                <p>{{ $pesanMasuk->subjek ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Tanggal Dikirim</label>
                <p>
                    {{ $pesanMasuk->created_at ? $pesanMasuk->created_at->format('d-m-Y H:i') : '-' }}
                </p>
            </div>

            <div class="detail-item full">
                <label>Isi Pesan</label>
                <p class="message-content">{{ $pesanMasuk->pesan }}</p>
            </div>

        </div>

        <div class="button-group">

            <a href="{{ route('admin.pesan-masuk.index') }}" class="btn btn-back">
                ← Kembali ke Pesan Masuk
            </a>

            <form action="{{ route('admin.pesan-masuk.destroy', $pesanMasuk->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-delete">
                    🗑 Hapus Pesan
                </button>
            </form>

        </div>

    </section>

</main>

</body>
</html>
