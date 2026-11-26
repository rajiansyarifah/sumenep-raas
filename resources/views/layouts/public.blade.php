
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Lintas Raas | Layanan Penyeberangan')</title>

    <meta name="description" content="@yield('description', 'Informasi penyeberangan kapal rute Kalianget menuju Pulau Raas, Sumenep.')">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <header class="main-header">
        <a href="{{ url('/') }}" class="brand">
            <div class="brand-icon">LR</div>
            <div class="brand-text">
                <strong>LINTAS RAAS</strong>
                <span>LAYANAN PENYEBERANGAN</span>
            </div>
        </a>

        <button class="menu-toggle" id="menuToggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false">
            ☰
        </button>

        <nav class="main-nav" id="navLinks">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('/jadwal') }}">Jadwal Kapal</a>
            <a href="{{ url('/armada') }}">Armada</a>
            <a href="{{ url('/informasi') }}">Informasi</a>
            <a href="{{ url('/pengumuman') }}">Pengumuman</a>
            <a href="{{ url('/kontak') }}">Kontak</a>
        </nav>
    </header>

    <!-- KONTEN SETIAP HALAMAN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="main-footer">
        <div class="footer-content">

            <div class="footer-about">
                <a href="{{ url('/') }}" class="brand footer-brand">
                    <div class="brand-icon">LR</div>
                    <div class="brand-text">
                        <strong>LINTAS RAAS</strong>
                        <span>LAYANAN PENYEBERANGAN</span>
                    </div>
                </a>

                <p>
                    Media informasi penyeberangan laut rute
                    Kalianget – Pulau Raas, Kabupaten Sumenep.
                </p>
            </div>

            <div class="footer-links">
                <h3>Navigasi</h3>
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ url('/jadwal') }}">Jadwal Kapal</a>
                <a href="{{ url('/armada') }}">Armada</a>
                <a href="{{ url('/informasi') }}">Informasi</a>
            </div>

            <div class="footer-links">
                <h3>Lainnya</h3>
                <a href="{{ url('/pengumuman') }}">Pengumuman</a>
                <a href="{{ url('/kontak') }}">Kontak</a>
                <a href="https://www.google.com/maps/search/Pelabuhan+Kalianget"
                   target="_blank" rel="noopener">Lokasi Kalianget</a>
                <a href="https://www.google.com/maps/search/Pelabuhan+Raas"
                   target="_blank" rel="noopener">Lokasi Raas</a>
            </div>

        </div>

        <div class="footer-bottom">
            <p>
                © <span id="currentYear"></span>
                Lintas Raas. All Rights Reserved.
            </p>
            <p>Informasi penyeberangan Kalianget – Raas</p>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>

    @stack('scripts')

</body>
</html>
