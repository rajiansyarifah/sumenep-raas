
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Informasi | LINTAS RAAS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f3f6fb;
            color: #172b4d;
        }

        .container {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .header { margin-bottom: 25px; }
        .header h2 { font-size: 25px; margin-bottom: 8px; }
        .header p { color: #718096; font-size: 14px; }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(20,40,80,.06);
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce3ed;
            border-radius: 8px;
            font: inherit;
            font-size: 14px;
            margin-bottom: 22px;
        }

        textarea { min-height: 180px; resize: vertical; }

        input:focus, textarea:focus {
            outline: none;
            border-color: #174a82;
        }

        .preview {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            margin-bottom: 15px;
        }

        .buttons { display: flex; gap: 12px; }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-save { background: #12345a; color: white; }
        .btn-back { background: #e8edf5; color: #334155; }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: -16px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h2>Edit Informasi</h2>
        <p>Perbarui informasi penyeberangan LINTAS RAAS.</p>
    </div>

    <div class="form-card">

        <form action="{{ route('admin.informasi.update', $informasi->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <label>Judul Informasi</label>
            <input type="text" name="judul"
                   value="{{ old('judul', $informasi->judul) }}"
                   placeholder="Masukkan judul informasi">

            @error('judul')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Isi Informasi</label>
            <textarea name="isi" placeholder="Tuliskan informasi...">{{ old('isi', $informasi->isi) }}</textarea>

            @error('isi')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Gambar Saat Ini</label>

            @if($informasi->gambar)
                <img src="{{ asset('storage/'.$informasi->gambar) }}" class="preview" alt="Gambar informasi">
            @else
                <p style="font-size:13px;color:#718096;margin-bottom:15px;">Belum ada gambar.</p>
            @endif

            <label>Ganti Gambar (Opsional)</label>
            <input type="file" name="gambar" accept="image/*">

            @error('gambar')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="buttons">
                <button type="submit" class="btn btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.informasi.index') }}" class="btn btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>
