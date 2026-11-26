
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengumuman | LINTAS RAAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family:'Inter',sans-serif;
            background:#f4f6f9;
            color:#1e293b;
        }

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

        .content-card {
            background:white;
            border-radius:12px;
            padding:25px;
            border:1px solid #e8edf3;
            box-shadow:0 2px 10px rgba(0,0,0,.03);
        }

        .content-header {
            margin-bottom:23px;
            padding-bottom:17px;
            border-bottom:1px solid #edf1f5;
        }

        .content-header h2 {
            font-size:18px;
            color:#102c4e;
            margin-bottom:7px;
        }

        .content-header p {
            font-size:12px;
            color:#64748b;
        }

        .form-group {
            margin-bottom:20px;
        }

        .form-group label {
            display:block;
            font-size:13px;
            font-weight:700;
            color:#334155;
            margin-bottom:9px;
        }

        .form-group input,
        .form-group textarea {
            width:100%;
            padding:12px 14px;
            border:1px solid #dbe3ed;
            border-radius:8px;
            font-family:inherit;
            font-size:13px;
            color:#334155;
            outline:none;
            background:white;
            transition:.2s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color:#24527c;
            box-shadow:0 0 0 3px rgba(36,82,124,.10);
        }

        .form-group textarea {
            min-height:160px;
            resize:vertical;
            line-height:1.7;
        }

        .form-group input[type="file"] {
            background:#f8fafc;
            cursor:pointer;
        }

        .form-group small {
            display:block;
            color:#94a3b8;
            font-size:11px;
            margin-top:8px;
        }

        .error-text {
            color:#dc2626;
            font-size:11px;
            margin-top:6px;
        }

        .gambar-lama {
            display:block;
            width:180px;
            max-height:130px;
            object-fit:cover;
            border-radius:8px;
            border:1px solid #e2e8f0;
            margin-bottom:12px;
        }

        .no-image {
            color:#94a3b8;
            font-size:12px;
            margin-bottom:12px;
        }

        .form-actions {
            display:flex;
            gap:10px;
            justify-content:flex-end;
            margin-top:25px;
            padding-top:20px;
            border-top:1px solid #edf1f5;
        }

        .btn-simpan,
        .btn-kembali {
            padding:11px 18px;
            border:none;
            border-radius:8px;
            font-size:12px;
            font-weight:700;
            font-family:inherit;
            text-decoration:none;
            cursor:pointer;
        }

        .btn-simpan {
            background:#24527c;
            color:white;
        }

        .btn-simpan:hover {
            background:#102c4e;
        }

        .btn-kembali {
            background:#e2e8f0;
            color:#334155;
        }

        .btn-kembali:hover {
            background:#cbd5e1;
        }

        @media(max-width:900px) {
            .sidebar { width:220px; }
            .main-content { margin-left:220px; padding:22px; }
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

            .topbar {
                align-items:flex-start;
                flex-direction:column;
                gap:15px;
            }

            .form-actions {
                flex-direction:column;
            }

            .form-actions a,
            .form-actions button {
                text-align:center;
                width:100%;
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
            <h1>Edit Pengumuman</h1>
            <p>{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        <div class="admin-label">
            👤 Administrator
        </div>
    </div>

    <section class="welcome-card">
        <h2>Perbarui Pengumuman 📢</h2>
        <p>
            Ubah informasi pengumuman LINTAS RAAS sesuai kebutuhan.
            Pastikan informasi yang diperbarui sudah benar.
        </p>
    </section>

    <section class="content-card">

        <div class="content-header">
            <h2>Formulir Edit Pengumuman</h2>
            <p>Perbarui data pengumuman di bawah ini.</p>
        </div>

        <form action="{{ route('admin.pengumuman.update', $pengumuman->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="judul">Judul Pengumuman</label>
                <input
                    type="text"
                    id="judul"
                    name="judul"
                    value="{{ old('judul', $pengumuman->judul) }}"
                    placeholder="Masukkan judul pengumuman"
                    required
                >

                @error('judul')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="kategori">Kategori Pengumuman</label>
                <input
                    type="text"
                    id="kategori"
                    name="kategori"
                    value="{{ old('kategori', $pengumuman->kategori) }}"
                    placeholder="Masukkan kategori pengumuman"
                    required
                >

                @error('kategori')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="isi">Isi Pengumuman</label>
                <textarea
                    id="isi"
                    name="isi"
                    placeholder="Tuliskan isi pengumuman..."
                    required
                >{{ old('isi', $pengumuman->isi) }}</textarea>

                @error('isi')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Gambar Saat Ini</label>

                @if($pengumuman->gambar)
                    <img
                        src="{{ asset('storage/' . $pengumuman->gambar) }}"
                        alt="Gambar Pengumuman"
                        class="gambar-lama"
                    >
                @else
                    <p class="no-image">Belum ada gambar.</p>
                @endif
            </div>

            <div class="form-group">
                <label for="gambar">Ganti Gambar Pengumuman</label>
                <input
                    type="file"
                    id="gambar"
                    name="gambar"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small>
                    Kosongkan jika tidak ingin mengganti gambar.
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </small>

                @error('gambar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">

                <a href="{{ route('admin.pengumuman.index') }}"
                   class="btn-kembali">
                    Kembali
                </a>

                <button type="submit" class="btn-simpan">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </section>

</main>

</body>
</html>
