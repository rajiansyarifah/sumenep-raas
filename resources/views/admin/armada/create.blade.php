
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Armada | LINTAS RAAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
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
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            color: white;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px;
            margin-bottom: 38px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: #24527c;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .brand-text h3 {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-text p {
            font-size: 10px;
            color: #b5c7da;
            margin-top: 4px;
        }

        .menu-title {
            font-size: 10px;
            font-weight: 700;
            color: #91a8c0;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            text-decoration: none;
            color: #c4d1df;
            font-size: 13px;
            font-weight: 500;
            border-radius: 8px;
            transition: .2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: #24527c;
            color: white;
        }

        .menu-icon {
            font-size: 17px;
            width: 20px;
            text-align: center;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #29435f;
            padding-top: 18px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            margin-bottom: 10px;
        }

        .avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #24527c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .profile-info strong {
            font-size: 12px;
            display: block;
        }

        .profile-info small {
            font-size: 10px;
            color: #b5c7da;
        }

        .logout {
            width: 100%;
            padding: 11px;
            background: #1b3a5d;
            border: none;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            font-size: 12px;
        }

        .logout:hover {
            background: #a83232;
        }

        /* MAIN */
        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar h2 {
            font-size: 21px;
            color: #102c4e;
            font-weight: 800;
        }

        .admin-label {
            background: white;
            border: 1px solid #e5eaf0;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 12px;
            color: #52647a;
        }

        .breadcrumb {
            font-size: 12px;
            color: #8794a5;
            margin-bottom: 12px;
        }

        .breadcrumb span {
            color: #102c4e;
            font-weight: 600;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h1 {
            font-size: 25px;
            color: #102c4e;
            font-weight: 800;
        }

        .page-heading p {
            font-size: 12px;
            color: #8290a2;
            margin-top: 7px;
        }

        .welcome-card {
            background: linear-gradient(120deg, #102c4e, #24527c);
            border-radius: 13px;
            padding: 25px 28px;
            color: white;
            margin-bottom: 25px;
        }

        .welcome-card h2 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .welcome-card p {
            font-size: 12px;
            color: #d2deea;
            line-height: 1.7;
        }

        /* FORM */
        .content-card {
            background: white;
            border-radius: 13px;
            padding: 27px;
            border: 1px solid #e8edf2;
            box-shadow: 0 3px 12px rgba(20, 45, 75, .04);
        }

        .card-header {
            border-bottom: 1px solid #edf0f4;
            padding-bottom: 18px;
            margin-bottom: 23px;
        }

        .card-header h3 {
            font-size: 16px;
            color: #102c4e;
        }

        .card-header p {
            font-size: 11px;
            color: #8794a5;
            margin-top: 5px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #354b64;
            margin-bottom: 9px;
        }

        label span {
            color: #e34b4b;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce3eb;
            border-radius: 8px;
            font-size: 12px;
            color: #263d56;
            background: white;
            outline: none;
            transition: .2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #24527c;
            box-shadow: 0 0 0 3px rgba(36, 82, 124, .1);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            color: #dc3545;
            font-size: 11px;
            margin-top: 6px;
        }

        .alert-error {
            background: #fff0f0;
            border: 1px solid #ffd2d2;
            color: #c03939;
            padding: 13px 16px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid #edf0f4;
            padding-top: 22px;
            margin-top: 5px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }

        .btn-back {
            background: #edf1f5;
            color: #52647a;
        }

        .btn-save {
            background: #102c4e;
            color: white;
        }

        .btn-save:hover {
            background: #24527c;
        }

        .btn-back:hover {
            background: #dce4ed;
        }

        @media (max-width: 900px) {
            .main {
                padding: 22px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand-text,
            .menu-title,
            .nav-menu a span:not(.menu-icon),
            .sidebar-bottom {
                display: none;
            }

            .nav-menu a {
                justify-content: center;
                padding: 13px 5px;
            }

            .main {
                margin-left: 70px;
                padding: 18px 12px;
            }

            .topbar h2 {
                font-size: 17px;
            }

            .page-heading {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-group.full {
                grid-column: auto;
            }

            .content-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">🚢</div>
            <div class="brand-text">
                <h3>LINTAS RAAS</h3>
                <p>SISTEM INFORMASI PELAYARAN</p>
            </div>
        </div>

        <div class="menu-title">ADMINISTRATOR PANEL</div>

        <nav class="nav-menu">

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.jadwal-kapal.index') }}"
               class="{{ request()->routeIs('admin.jadwal-kapal.*') ? 'active' : '' }}">
                <span class="menu-icon">🗓</span>
                <span>Jadwal Kapal</span>
            </a>

            <a href="{{ route('admin.armada.index') }}"
               class="{{ request()->routeIs('admin.armada.*') ? 'active' : '' }}">
                <span class="menu-icon">🚢</span>
                <span>Data Armada</span>
            </a>

            <a href="{{ route('admin.informasi.index') }}"
               class="{{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}">
                <span class="menu-icon">ℹ</span>
                <span>Informasi</span>
            </a>

            <a href="{{ route('admin.pengumuman.index') }}"
               class="{{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">
                <span class="menu-icon">📢</span>
                <span>Pengumuman</span>
            </a>

            <a href="{{ route('admin.pesan-masuk.index') }}"
               class="{{ request()->routeIs('admin.pesan-masuk.*') ? 'active' : '' }}">
                <span class="menu-icon">✉</span>
                <span>Pesan Masuk</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="profile">
                <div class="avatar">A</div>
                <div class="profile-info">
                    <strong>Administrator</strong>
                    <small>Admin Lintas Raas</small>
                </div>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">↪ Keluar</button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="breadcrumb">
            Dashboard / Data Armada / <span>Tambah Armada</span>
        </div>
<div class="topbar">
            <h2>Manajemen Data Armada</h2>
            <div class="admin-label">Administrator</div>
        </div>

        <div class="welcome-card">
            <h2>🚢 Tambah Data Armada</h2>
            <p>
                Silakan lengkapi formulir berikut untuk menambahkan data kapal.
                Pastikan informasi nama, jenis, kapasitas, dan status armada sudah benar.
            </p>
        </div>

        <div class="content-card">

            <div class="card-header">
                <h3>Formulir Data Armada</h3>
                <p>Lengkapi seluruh informasi yang bertanda wajib.</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    Terdapat kesalahan pada pengisian formulir. Silakan periksa kembali.
                </div>
            @endif

            <form action="{{ route('admin.armada.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Kapal <span>*</span></label>
                        <input
                            type="text"
                            name="nama_kapal"
                            value="{{ old('nama_kapal') }}"
                            placeholder="Masukkan nama kapal"
                            required
                        >
                        @error('nama_kapal')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Jenis Kapal <span>*</span></label>
                        <input
                            type="text"
                            name="jenis_kapal"
                            value="{{ old('jenis_kapal') }}"
                            placeholder="Contoh: Kapal Motor Penumpang"
                            required
                        >
                        @error('jenis_kapal')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Kapasitas Penumpang <span>*</span></label>
                        <input
                            type="number"
                            name="kapasitas_penumpang"
                            value="{{ old('kapasitas_penumpang') }}"
                            placeholder="Masukkan jumlah penumpang"
                            min="0"
                            required
                        >
                        @error('kapasitas_penumpang')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Kapasitas Kendaraan <span>*</span></label>
                        <input
                            type="number"
                            name="kapasitas_kendaraan"
                            value="{{ old('kapasitas_kendaraan') }}"
                            placeholder="Masukkan jumlah kendaraan"
                            min="0"
                            required
                        >
                        @error('kapasitas_kendaraan')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label>Status Armada <span>*</span></label>
                        <select name="status" required>
                            <option value="">-- Pilih Status Armada --</option>

                            <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>
                                Tersedia
                            </option>

                            <option value="Tidak Tersedia" {{ old('status') == 'Tidak Tersedia' ? 'selected' : '' }}>
                                Tidak Tersedia
                            </option>

                            <option value="Perbaikan" {{ old('status') == 'Perbaikan' ? 'selected' : '' }}>
                                Perbaikan
                            </option>
                        </select>
                        @error('status')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label>Keterangan</label>
                        <textarea
                            name="keterangan"
                            placeholder="Masukkan keterangan tambahan mengenai armada (opsional)"
                        >{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="form-footer">
                    <a href="{{ route('admin.armada.index') }}" class="btn btn-back">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-save">
                        + Simpan Armada
                    </button>
                </div>

            </form>

        </div>

    </main>

</body>
</html>
