
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Informasi | LINTAS RAAS</title>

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

        .breadcrumb {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 20px;
        }

        .breadcrumb a {
            color: #24527c;
            text-decoration: none;
            font-weight: 600;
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

        /* FORM */
        .content-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            border: 1px solid #e8edf3;
            box-shadow: 0 2px 10px rgba(0,0,0,.03);
        }

        .content-header {
            margin-bottom: 24px;
            padding-bottom: 17px;
            border-bottom: 1px solid #edf1f5;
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

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 9px;
        }

        .required {
            color: #dc2626;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dce3eb;
            border-radius: 8px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #334155;
            background: white;
            transition: .2s;
        }

        .form-control:focus {
            border-color: #24527c;
            box-shadow: 0 0 0 3px rgba(36,82,124,.1);
        }

        textarea.form-control {
            min-height: 180px;
            resize: vertical;
            line-height: 1.7;
        }

        input[type="file"].form-control {
            padding: 10px;
        }

        .form-help {
            display: block;
            font-size: 11px;
            color: #94a3b8;
            margin-top: 7px;
        }

        .error {
            display: block;
            color: #dc2626;
            font-size: 11px;
            margin-top: 7px;
        }

        .image-preview {
            max-width: 200px;
            max-height: 150px;
            margin-top: 12px;
            border-radius: 8px;
            display: none;
            object-fit: cover;
        }

        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #edf1f5;
        }

        .btn {
            padding: 11px 18px;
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
            background: #e8edf3;
            color: #475569;
        }

        .btn-back:hover {
            background: #dce3eb;
        }

        .btn-save {
            background: #102c4e;
            color: white;
        }

        .btn-save:hover {
            background: #24527c;
        }

        .alert-error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 12px;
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
                padding: 17px;
            }

            .button-group {
                flex-direction: column-reverse;
            }

            .button-group .btn {
                width: 100%;
                text-align: center;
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

    <div class="breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        /
        <a href="{{ route('admin.informasi.index') }}">Informasi</a>
        / Tambah Informasi
    </div>

    <div class="topbar">
        <div>
            <h1>Tambah Informasi</h1>
            <p>{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        <div class="admin-label">
            👤 Administrator
        </div>
    </div>

    <section class="welcome-card">
        <h2>Tambah Informasi Baru ℹ️</h2>
        <p>
            Tambahkan informasi terbaru yang ingin disampaikan kepada
            pengunjung website LINTAS RAAS. Pastikan informasi yang
            dimasukkan jelas dan mudah dipahami.
        </p>
    </section>

    @if($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan!</strong>
            <ul style="margin: 8px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="content-card">

        <div class="content-header">
            <h2>Form Tambah Informasi</h2>
            <p>Lengkapi formulir berikut untuk menambahkan informasi.</p>
        </div>

        <form action="{{ route('admin.informasi.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label for="judul">
                    Judul Informasi <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="judul"
                    id="judul"
                    class="form-control"
                    placeholder="Masukkan judul informasi"
                    value="{{ old('judul') }}"
                    required
                >

                @error('judul')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="isi">
                    Isi Informasi <span class="required">*</span>
                </label>

                <textarea
                    name="isi"
                    id="isi"
                    class="form-control"
                    placeholder="Tuliskan isi informasi di sini..."
                    required
                >{{ old('isi') }}</textarea>

                @error('isi')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="gambar">Gambar Informasi</label>

                <input
                    type="file"
                    name="gambar"
                    id="gambar"
                    class="form-control"
                    accept="image/*"
                >

                <span class="form-help">
                    Format gambar JPG, JPEG, PNG. Gambar bersifat opsional.
                </span>

                <img id="preview" class="image-preview" alt="Preview gambar">

                @error('gambar')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="button-group">

                <a href="{{ route('admin.informasi.index') }}"
                   class="btn btn-back">
                    Batal
                </a>

                <button type="submit" class="btn btn-save">
                    💾 Simpan Informasi
                </button>

            </div>

        </form>

    </section>

</main>

<script>
    document.getElementById('gambar').addEventListener('change', function(event) {
        const preview = document.getElementById('preview');
        const file = event.target.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
            preview.removeAttribute('src');
        }
    });
</script>

</body>
</html>
ej