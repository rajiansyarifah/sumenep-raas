
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Armada | Lintas Raas</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #1e293b;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #101d3a;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 42px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .brand h2 {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand small {
            display: block;
            color: #9eacc7;
            font-size: 10px;
            margin-top: 4px;
        }

        .menu-label {
            color: #8291ad;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            color: #b9c5da;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #233b69;
            color: white;
        }

        .menu a.active {
            border-left: 3px solid #4b91ff;
        }

        .menu i {
            width: 18px;
            text-align: center;
        }

        .main {
            margin-left: 255px;
            padding: 35px 42px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .breadcrumb {
            color: #8a97aa;
            font-size: 12px;
            margin-bottom: 9px;
        }

        .breadcrumb span {
            color: #2563eb;
            font-weight: 600;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 800;
            color: #14213d;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 9px 15px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(15, 35, 70, .05);
        }

        .admin-avatar {
            width: 35px;
            height: 35px;
            background: #e4edff;
            color: #2563eb;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
        }

        .admin-info strong {
            display: block;
            font-size: 12px;
        }

        .admin-info small {
            color: #94a3b8;
            font-size: 10px;
        }

        .info-banner {
            background: linear-gradient(110deg, #17366d, #2563eb);
            padding: 22px 25px;
            border-radius: 15px;
            color: white;
            display: flex;
            align-items: center;
            gap: 17px;
            margin-bottom: 25px;
        }

        .info-icon {
            width: 48px;
            height: 48px;
            background: rgba(255,255,255,.15);
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .info-banner h3 {
            font-size: 15px;
            margin-bottom: 5px;
        }

        .info-banner p {
            color: #d8e6ff;
            font-size: 12px;
            line-height: 1.6;
        }

        .form-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(15, 35, 70, .05);
            max-width: 1000px;
        }

        .form-heading {
            padding-bottom: 20px;
            border-bottom: 1px solid #edf0f5;
            margin-bottom: 25px;
        }

        .form-heading h2 {
            font-size: 17px;
            color: #172746;
            margin-bottom: 7px;
        }

        .form-heading p {
            font-size: 12px;
            color: #94a3b8;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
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
            color: #334155;
            margin-bottom: 9px;
        }

        label span {
            color: #ef4444;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dfe5ee;
            border-radius: 9px;
            outline: none;
            font-size: 12px;
            color: #334155;
            background: #fff;
            transition: .2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.10);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error {
            color: #dc2626;
            font-size: 11px;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #edf0f5;
            padding-top: 23px;
            margin-top: 10px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-save {
            background: #2563eb;
            color: white;
        }

        .btn-save:hover {
            background: #1d4ed8;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 75px;
                padding: 25px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand div:last-child,
            .menu-label,
            .menu a span {
                display: none;
            }

            .menu a {
                justify-content: center;
            }

            .main {
                margin-left: 75px;
                padding: 25px 18px;
            }
        }

        @media(max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .admin-info {
                display: none;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-ship"></i>
        </div>
        <div>
            <h2>LINTAS RAAS</h2>
            <small>ADMIN PANEL</small>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}">
            <i class="fas fa-house"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.jadwal-kapal.index') }}">
            <i class="fas fa-calendar-days"></i>
            <span>Jadwal Kapal</span>
        </a>

        <a href="{{ route('admin.armada.index') }}" class="active">
            <i class="fas fa-ship"></i>
            <span>Data Armada</span>
        </a>
    </nav>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">
                Dashboard / Data Armada / <span>Edit Armada</span>
            </div>
            <h1>Edit Data Armada</h1>
        </div>

        <div class="admin-info">
            <div class="admin-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <strong>Administrator</strong>
                <small>Admin Lintas Raas</small>
            </div>
        </div>
    </div>

    <div class="info-banner">
        <div class="info-icon">
            <i class="fas fa-pen-to-square"></i>
        </div>
        <div>
            <h3>Perbarui Informasi Armada</h3>
            <p>Silakan ubah informasi kapal sesuai dengan data terbaru, kemudian simpan perubahan.</p>
        </div>
    </div>

    <div class="form-card">

        <div class="form-heading">
            <h2><i class="fas fa-ship" style="color:#2563eb;margin-right:8px"></i>Form Edit Armada</h2>
            <p>Periksa kembali data armada sebelum menyimpan perubahan.</p>
        </div>

        <form action="{{ route('admin.armada.update', $armada->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Kapal <span>*</span></label>
                    <input type="text" name="nama_kapal"
                        value="{{ old('nama_kapal', $armada->nama_kapal) }}"
                        placeholder="Masukkan nama kapal" required>
                    @error('nama_kapal')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Jenis Kapal <span>*</span></label>
                    <select name="jenis_kapal" required>
                        <option value="">Pilih jenis kapal</option>
                        <option value="Kapal Ferry" {{ old('jenis_kapal', $armada->jenis_kapal) == 'Kapal Ferry' ? 'selected' : '' }}>Kapal Ferry</option>
                        <option value="Kapal Penumpang" {{ old('jenis_kapal', $armada->jenis_kapal) == 'Kapal Penumpang' ? 'selected' : '' }}>Kapal Penumpang</option>
                        <option value="Kapal Perintis" {{ old('jenis_kapal', $armada->jenis_kapal) == 'Kapal Perintis' ? 'selected' : '' }}>Kapal Perintis</option>
                    </select>
                    @error('jenis_kapal')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Kapasitas Penumpang <span>*</span></label>
                    <input type="number" name="kapasitas_penumpang"
                        value="{{ old('kapasitas_penumpang', $armada->kapasitas_penumpang) }}"
                        min="0" placeholder="Contoh: 200" required>
                    @error('kapasitas_penumpang')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Kapasitas Kendaraan <span>*</span></label>
                    <input type="number" name="kapasitas_kendaraan"
                        value="{{ old('kapasitas_kendaraan', $armada->kapasitas_kendaraan) }}"
                        min="0" placeholder="Contoh: 50" required>
                    @error('kapasitas_kendaraan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Status Armada <span>*</span></label>
                    <select name="status" required>
                        <option value="Aktif" {{ old('status', $armada->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ old('status', $armada->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Keterangan</label>
                    <textarea name="keterangan" placeholder="Tambahkan keterangan armada jika diperlukan">{{ old('keterangan', $armada->keterangan) }}</textarea>
                    @error('keterangan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('admin.armada.index') }}" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>

                <button type="submit" class="btn btn-save">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

</main>

</body>
</html>
