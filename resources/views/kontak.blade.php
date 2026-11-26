
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kontak | LINTAS RAAS</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
            color: #172b4d;
        }

        /* NAVBAR */
        header {
            background: #102d50;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: white;
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
        }

        nav {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
        }

        nav a {
            color: #e2eaf4;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        nav a:hover,
        nav a.active {
            color: #70c5ff;
        }

        /* HERO */
        .hero {
            background: linear-gradient(120deg, #102d50, #1c5688);
            padding: 65px 8%;
            color: white;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #d4e2f1;
            font-size: 15px;
            line-height: 1.7;
        }

        /* CONTENT */
        .container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .contact-wrapper {
            display: grid;
            grid-template-columns: 0.8fr 1.2fr;
            gap: 30px;
        }

        .contact-info,
        .contact-form {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(20,40,80,.06);
        }

        .contact-info h2,
        .contact-form h2 {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .description {
            color: #718096;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .info-item {
            margin-bottom: 25px;
        }

        .info-item h3 {
            font-size: 14px;
            margin-bottom: 7px;
            color: #174a82;
        }

        .info-item p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        /* FORM */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce3ed;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            background: white;
        }

        .form-group textarea {
            min-height: 140px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #174a82;
        }

        .error {
            display: block;
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        .btn-kirim {
            width: 100%;
            background: #12345a;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
        }

        .btn-kirim:hover {
            background: #1c5688;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 14px;
            line-height: 1.6;
        }

        /* FOOTER */
        footer {
            background: #102d50;
            color: #cbd5e1;
            text-align: center;
            padding: 25px 15px;
            margin-top: 60px;
            font-size: 13px;
        }

        @media(max-width: 750px) {
            header {
                padding: 18px 5%;
            }

            nav {
                gap: 13px;
            }

            .hero {
                padding: 45px 6%;
            }

            .hero h1 {
                font-size: 27px;
            }

            .contact-wrapper {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <a href="/" class="logo">LINTAS RAAS</a>

        <nav>
            <a href="/">Beranda</a>
            <a href="/jadwal">Jadwal Kapal</a>
            <a href="/armada">Armada</a>
            <a href="/informasi">Informasi</a>
            <a href="/pengumuman">Pengumuman</a>
            <a href="/kontak" class="active">Kontak</a>
        </nav>
    </header>


    <!-- HERO -->
    <section class="hero">
        <h1>Hubungi Kami</h1>
        <p>
            Punya pertanyaan atau membutuhkan informasi?
            Silakan hubungi layanan LINTAS RAAS melalui halaman ini.
        </p>
    </section>


    <!-- KONTAK -->
    <main class="container">

        <div class="contact-wrapper">

            <!-- INFORMASI KONTAK -->
            <div class="contact-info">

                <h2>Informasi Kontak</h2>

                <p class="description">
                    Kami siap membantu memberikan informasi mengenai
                    layanan penyeberangan kapal LINTAS RAAS.
                </p>

                <div class="info-item">
                    <h3>📍 Lokasi Layanan</h3>
                    <p>
                        Pelabuhan Kalianget – Pulau Raas<br>
                        Kabupaten Sumenep, Madura.
                    </p>
                </div>

                <div class="info-item">
                    <h3>🚢 Layanan</h3>
                    <p>
                        Informasi jadwal kapal, armada,
                        dan layanan penyeberangan.
                    </p>
                </div>

                <div class="info-item">
                    <h3>✉️ Pesan dan Pertanyaan</h3>
                    <p>
                        Kirimkan pertanyaan melalui formulir
                        yang tersedia di samping.
                    </p>
                </div>

            </div>


            <!-- FORM PESAN -->
            <div class="contact-form">

                <h2>Kirim Pesan</h2>

                <p class="description">
                    Silakan isi formulir berikut untuk mengirimkan
                    pesan kepada pengelola LINTAS RAAS.
                </p>

                <!-- NOTIFIKASI BERHASIL -->
                @if(session('success'))
                    <div class="success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- FORM -->
                <form action="{{ route('pesan-masuk.store') }}" method="POST">

                    @csrf

                    <div class="form-group">
                        <label>Nama Lengkap</label>

                        <input
                            type="text"
                            name="nama"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >

                        @error('nama')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="form-group">
                        <label>Alamat Email</label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan alamat email"
                            required
                        >

                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="form-group">
                        <label>Subjek</label>

                        <input
                            type="text"
                            name="subjek"
                            value="{{ old('subjek') }}"
                            placeholder="Masukkan subjek pesan"
                            required
                        >

                        @error('subjek')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="form-group">
                        <label>Isi Pesan</label>

                        <textarea
                            name="pesan"
                            placeholder="Tuliskan pesan atau pertanyaan Anda..."
                            required
                        >{{ old('pesan') }}</textarea>

                        @error('pesan')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>


                    <button type="submit" class="btn-kirim">
                        Kirim Pesan
                    </button>

                </form>

            </div>

        </div>

    </main>


    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} LINTAS RAAS. Informasi Layanan Penyeberangan.
    </footer>

</body>
</html>
