
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal Kapal | LINTAS RAAS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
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
            left: 0;
            top: 0;
            padding: 25px 18px;
            background: #102c4e;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 35px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #24527c;
            font-size: 22px;
        }

        .brand h2 {
            font-size: 17px;
            font-weight: 800;
        }

        .brand p {
            font-size: 10px;
            color: #a8bdd3;
            margin-top: 5px;
        }

        .menu-title {
            color: #91a8bf;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.3px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            color: #b7c7d8;
            text-decoration: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 500;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #24527c;
            color: white;
        }

        .menu a.active {
            border-left: 3px solid #70b9f5;
        }

        .menu-icon {
            width: 19px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 15px 10px;
            border-top: 1px solid rgba(255,255,255,.12);
            margin-bottom: 10px;
        }

        .avatar {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: #24527c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 700;
        }

        .admin-profile h4 {
            font-size: 11px;
        }

        .admin-profile p {
            font-size: 10px;
            color: #9db2c8;
            margin-top: 4px;
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 9px;
            background: transparent;
            color: #d5e1ed;
            font-family: inherit;
            font-size: 12px;
            cursor: pointer;
            text-align: left;
        }

        .logout-btn:hover {
            background: #24527c;
        }

        /* MAIN */
        .main {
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

        .breadcrumb {
            font-size: 11px;
            color: #94a3b8;
            margin-bottom: 9px;
        }

        .breadcrumb a {
            color: #24527c;
            text-decoration: none;
            font-weight: 600;
        }

        .topbar h1 {
            font-size: 24px;
            font-weight: 800;
            color: #142a43;
        }

        .topbar p {
            font-size: 12px;
            color: #8492a3;
            margin-top: 7px;
        }

        .admin-label {
            background: white;
            padding: 12px 17px;
            border-radius: 10px;
            border: 1px solid #e5ebf2;
            color: #53677d;
            font-size: 11px;
            white-space: nowrap;
        }

        /* WELCOME */
        .welcome-card {
            background: linear-gradient(110deg, #102c4e, #24527c);
            padding: 25px 28px;
            border-radius: 15px;
            color: white;
            margin-bottom: 25px;
        }

        .welcome-card h2 {
            font-size: 19px;
            margin-bottom: 9px;
        }

        .welcome-card p {
            font-size: 11px;
            color: #d1dfed;
            line-height: 1.7;
        }

        /* FORM CARD */
        .content-card {
            background: white;
            border: 1px solid #e9eef4;
            border-radius: 13px;
            padding: 25px 28px;
            box-shadow: 0 4px 15px rgba(25,48,75,.03);
        }

        .content-header {
            margin-bottom: 25px;
        }

        .content-header h3 {
            font-size: 15px;
            color: #203750;
            margin-bottom: 7px;
        }

        .content-header p {
            font-size: 11px;
            color: #91a0b1;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #40556d;
            margin-bottom: 9px;
        }

        label span {
            color: #df5555;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e2e9f1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 11px;
            color: #40556d;
            background: white;
            outline: none;
            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2876b5;
            box-shadow: 0 0 0 3px rgba(40,118,181,.08);
        }

        textarea {
            min-height: 95px;
            resize: vertical;
        }

        .error {
            color: #d13d3d;
            font-size: 10px;
            margin-top: 6px;
        }

        .alert-error {
            background: #ffe8e8;
            color: #c03939;
            padding: 13px 16px;
            border-radius: 9px;
            font-size: 11px;
            margin-bottom: 20px;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid #edf1f5;
            padding-top: 22px;
            margin-top: 25px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-back {
            background: #edf1f5;
            color: #52677d;
        }

        .btn-save {
            background: #17436d;
            color: white;
        }

        .btn-save:hover {
            background: #102c4e;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #98a5b3;
            font-size: 10px;
        }

        @media(max-width: 900px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 70px;
                padding: 20px 9px;
            }

            .brand {
                padding: 0 4px 30px;
            }

            .brand div:not(.brand-icon),
            .menu-title,
            .menu a span:not(.menu-icon),
            .admin-profile div:not(.avatar) {
                display: none;
            }

            .menu a {
                justify-content: center;
                padding: 13px 5px;
            }

            .admin-profile {
                justify-content: center;
            }

            .logout-btn {
                font-size: 0;
                text-align: center;
            }

            .logout-btn::after {
                content: "↪";
                font-size: 18px;
            }

            .main {
                margin-left: 70px;
                padding: 22px 15px;
            }

            .topbar h1 {
                font-size: 19px;
            }

            .admin-label {
                display: none;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .content-card {
                padding: 18px;
            }

            .welcome-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">🚢</div>
        <div>
            <h2>LINTAS RAAS</h2>
            <p>SISTEM INFORMASI PELAYARAN</p>
        </div>
    </div>

    <div class="menu-title">ADMINISTRATOR PANEL</div>

    <nav class="menu">

        <a href="{{ route('admin.dashboard') }}">
            <span class="menu-icon">▦</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.jadwal-kapal.index') }}"
           class="active">
            <span class="menu-icon">🗓</span>
            <span>Jadwal Kapal</span>
        </a>

        <a href="{{ route('admin.armada.index') }}">
            <span class="menu-icon">🚢</span>
            <span>Data Armada</span>
        </a>

        <a href="{{ route('admin.informasi.index') }}">
            <span class="menu-icon">ℹ</span>
            <span>Informasi</span>
        </a>

        <a href="{{ route('admin.pengumuman.index') }}">
            <span class="menu-icon">📢</span>
            <span>Pengumuman</span>
        </a>

        <a href="{{ route('admin.pesan-masuk.index') }}">
            <span class="menu-icon">✉</span>
            <span>Pesan Masuk</span>
        </a>

    </nav>

    <div class="sidebar-bottom">

        <div class="admin-profile">
            <div class="avatar">A</div>
            <div>
                <h4>Administrator</h4>
                <p>Admin Lintas Raas</p>
            </div>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                ↪ &nbsp; Keluar
            </button>
        </form>

    </div>

</aside>

<!-- MAIN CONTENT -->
<main class="main">

    <header class="topbar">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
                <a href="{{ route('admin.jadwal-kapal.index') }}">Jadwal Kapal</a> /
                Edit Jadwal
            </div>

            <h1>Edit Jadwal Kapal</h1>
            <p>Perbarui informasi keberangkatan kapal Kalianget – Pulau Raas.</p>
        </div>

        <div class="admin-label">
            📅 {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </header>

    <!-- WELCOME CARD -->
    <section class="welcome-card">
        <h2>Perbarui Jadwal Penyeberangan 🚢</h2>
        <p>
            Ubah informasi jadwal kapal sesuai data terbaru.
            Pastikan seluruh informasi sudah benar sebelum disimpan.
        </p>
    </section>

    <!-- FORM CARD -->
    <section class="content-card">

        <div class="content-header">
            <h3>Formulir Edit Jadwal Keberangkatan</h3>
            <p>Perbarui data jadwal kapal di bawah ini.</p>
        </div>

        @if($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul style="margin:8px 0 0 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.jadwal-kapal.update', $jadwal->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_kapal">Nama Kapal <span>*</span></label>
                <input
                    type="text"
                    id="nama_kapal"
                    name="nama_kapal"
                    value="{{ old('nama_kapal', $jadwal->nama_kapal) }}"
                    placeholder="Masukkan nama kapal"
                    required
                >
                @error('nama_kapal')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="rute">Rute Penyeberangan <span>*</span></label>
                <input
                    type="text"
                    id="rute"
                    name="rute"
                    value="{{ old('rute', $jadwal->rute) }}"
                    placeholder="Contoh: Kalianget - Pulau Raas"
                    required
                >
                @error('rute')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="tanggal_keberangkatan">
                        Tanggal Keberangkatan <span>*</span>
                    </label>
                    <input
                        type="date"
                        id="tanggal_keberangkatan"
                        name="tanggal_keberangkatan"
                        value="{{ old('tanggal_keberangkatan', \Carbon\Carbon::parse($jadwal->tanggal_keberangkatan)->format('Y-m-d')) }}"
                        required
                    >
                    @error('tanggal_keberangkatan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jam_keberangkatan">
                        Jam Keberangkatan <span>*</span>
                    </label>
                    <input
                        type="time"
                        id="jam_keberangkatan"
                        name="jam_keberangkatan"
                        value="{{ old('jam_keberangkatan', \Carbon\Carbon::parse($jadwal->jam_keberangkatan)->format('H:i')) }}"
                        required
                    >
                    @error('jam_keberangkatan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-group">
                <label for="status">Status Jadwal <span>*</span></label>
                <select id="status" name="status" required>
                    <option value="">-- Pilih Status --</option>

                    <option value="Terjadwal"
                        {{ old('status', $jadwal->status) == 'Terjadwal' ? 'selected' : '' }}>
                        Terjadwal
                    </option>

                    <option value="Ditunda"
                        {{ old('status', $jadwal->status) == 'Ditunda' ? 'selected' : '' }}>
                        Ditunda
                    </option>

                    <option value="Dibatalkan"
                        {{ old('status', $jadwal->status) == 'Dibatalkan' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea
                    id="keterangan"
                    name="keterangan"
                    placeholder="Tambahkan keterangan jika diperlukan..."
                >{{ old('keterangan', $jadwal->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-footer">

                <a href="{{ route('admin.jadwal-kapal.index') }}" class="btn btn-back">
                    ← Kembali
                </a>

                <button type="submit" class="btn btn-save">
                    ✓ Simpan Perubahan
                </button>

            </div>

        </form>

    </section>

    <footer class="footer">
        © {{ date('Y') }} LINTAS RAAS. All Rights Reserved.
    </footer>

</main>

</body>
</html>
