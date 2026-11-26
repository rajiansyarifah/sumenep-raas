
@extends('layouts.public')

@section('title', 'Lintas Raas | Informasi Penyeberangan Kalianget - Raas')

@section('content')

<div class="lr-home">

    <!-- HERO -->
    <section class="lr-hero">
        <div class="lr-hero-bg"></div>
        <div class="lr-hero-shade"></div>

        <div class="lr-container lr-hero-layout">

            <div class="lr-hero-main">
                <div class="lr-eyebrow">
                    <span class="lr-dot"></span>
                    INFORMASI PENYEBERANGAN LAUT
                </div>

                <h1>
                    Menghubungkan
                    <span>Kalianget dan</span>
                    <span class="lr-highlight">Pulau Raas.</span>
                </h1>

                <p>
                    Semua informasi perjalanan penyeberangan dalam
                    satu tempat. Temukan jadwal kapal, informasi armada,
                    layanan, dan pengumuman terbaru.
                </p>

                <div class="lr-hero-buttons">
                    <a href="{{ url('/jadwal') }}" class="lr-btn-main">
                        Lihat Jadwal Kapal
                        <span>↗</span>
                    </a>

                    <a href="#lr-layanan" class="lr-btn-ghost">
                        Jelajahi Layanan
                    </a>
                </div>
            </div>

            <div class="lr-hero-side">
                <div class="lr-side-top">
                    <span>RUTE PENYEBERANGAN</span>
                    <span class="lr-side-mark">LR / 01</span>
                </div>

                <div class="lr-side-route">
                    <div class="lr-side-point">
                        <span class="lr-side-circle">01</span>
                        <div>
                            <small>PELABUHAN ASAL</small>
                            <strong>Kalianget</strong>
                            <p>Sumenep, Madura</p>
                        </div>
                    </div>

                    <div class="lr-side-connector">
                        <span></span>
                        <div>JALUR LAUT</div>
                        <span></span>
                    </div>

                    <div class="lr-side-point">
                        <span class="lr-side-circle">02</span>
                        <div>
                            <small>PELABUHAN TUJUAN</small>
                            <strong>Pulau Raas</strong>
                            <p>Sumenep, Madura</p>
                        </div>
                    </div>
                </div>

                <div class="lr-side-bottom">
                    <span>JAWA TIMUR, INDONESIA</span>
                    <span>INFORMASI RUTE</span>
                </div>
            </div>

        </div>

        <div class="lr-hero-bottom">
            <div class="lr-container lr-hero-bottom-inner">
                <span>LAYANAN INFORMASI PENYEBERANGAN</span>
                <span>01 — KALIANGET &nbsp; / &nbsp; RAAS</span>
            </div>
        </div>
    </section>

    


    <!-- LAYANAN -->
    <section class="lr-service-section" id="lr-layanan">
        <div class="lr-container">

            <div class="lr-section-top">
                <div>
                    <span class="lr-label">LAYANAN KAMI</span>
                    <h2>Temukan informasi yang Anda butuhkan.</h2>
                    <p class="lr-section-desc">
                        Berbagai informasi penyeberangan yang dapat
                        diakses dengan mudah melalui Lintas Raas.
                    </p>
                </div>

                <span class="lr-section-number">02 / LAYANAN</span>
            </div>

            <div class="lr-service-grid">

                <a href="{{ url('/jadwal') }}" class="lr-service-item">
                    <div class="lr-service-top">
                        <span class="lr-service-icon">◷</span>
                        <span class="lr-service-no">01</span>
                    </div>
                    <h3>Jadwal Kapal</h3>
                    <p>
                        Informasi waktu dan jadwal keberangkatan
                        kapal penyeberangan.
                    </p>
                    <span class="lr-service-link">Lihat jadwal <b>↗</b></span>
                </a>

                <a href="{{ url('/armada') }}" class="lr-service-item">
                    <div class="lr-service-top">
                        <span class="lr-service-icon">▱</span>
                        <span class="lr-service-no">02</span>
                    </div>
                    <h3>Informasi Armada</h3>
                    <p>
                        Informasi kapal yang melayani jalur
                        penyeberangan Kalianget – Raas.
                    </p>
                    <span class="lr-service-link">Lihat armada <b>↗</b></span>
                </a>

                <a href="{{ url('/informasi') }}" class="lr-service-item">
                    <div class="lr-service-top">
                        <span class="lr-service-icon">ⓘ</span>
                        <span class="lr-service-no">03</span>
                    </div>
                    <h3>Informasi Layanan</h3>
                    <p>
                        Informasi fasilitas pelabuhan dan
                        panduan perjalanan penumpang.
                    </p>
                    <span class="lr-service-link">Selengkapnya <b>↗</b></span>
                </a>

                <a href="{{ url('/pengumuman') }}" class="lr-service-item">
                    <div class="lr-service-top">
                        <span class="lr-service-icon">▤</span>
                        <span class="lr-service-no">04</span>
                    </div>
                    <h3>Pengumuman</h3>
                    <p>
                        Pemberitahuan dan informasi terbaru
                        terkait layanan penyeberangan.
                    </p>
                    <span class="lr-service-link">Lihat informasi <b>↗</b></span>
                </a>

            </div>
        </div>
    </section>


    <!-- JADWAL -->
    <section class="lr-schedule-section">
        <div class="lr-container">

            <div class="lr-section-top">
                <div>
                    <span class="lr-label">INFORMASI PERJALANAN</span>
                    <h2>Jadwal keberangkatan kapal.</h2>
                    <p class="lr-section-desc">
                        Periksa informasi keberangkatan sebelum
                        merencanakan perjalanan Anda.
                    </p>
                </div>

                <a href="{{ url('/jadwal') }}" class="lr-inline-link">
                    Semua Jadwal <span>↗</span>
                </a>
            </div>

            <div class="lr-schedule-card">

                <div class="lr-schedule-heading">
                    <div>
                        <span>RUTE PENYEBERANGAN</span>
                        <h3>Kalianget <b>↔</b> Pulau Raas</h3>
                    </div>

                    <div class="lr-schedule-symbol">◷</div>
                </div>

                <div class="lr-schedule-content">
                    <div class="lr-schedule-empty-icon">◷</div>

                    <h3>Jadwal Belum Tersedia</h3>

                    <p>
                        Informasi jadwal keberangkatan belum tersedia.
                        Silakan periksa kembali halaman jadwal kapal
                        untuk mendapatkan informasi terbaru.
                    </p>

                    <a href="{{ url('/jadwal') }}" class="lr-btn-main">
                        Buka Halaman Jadwal <span>→</span>
                    </a>
                </div>

            </div>
        </div>
    </section>


    <!-- TENTANG -->
    <section class="lr-about-section">
        <div class="lr-container lr-about-grid">

            <div class="lr-about-image">
                <img
                    src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1100&q=85"
                    alt="Kapal dan perjalanan laut"
                    loading="lazy">

                <div class="lr-image-label">
                    <span>LAYANAN PENYEBERANGAN</span>
                    <strong>Kalianget – Pulau Raas</strong>
                </div>

                <div class="lr-image-index">LR.</div>
            </div>

            <div class="lr-about-content">
                <span class="lr-label">TENTANG LINTAS RAAS</span>

                <h2>Menghubungkan wilayah, memudahkan perjalanan.</h2>

                <p>
                    Lintas Raas merupakan website informasi yang
                    dirancang untuk membantu masyarakat memperoleh
                    informasi seputar layanan penyeberangan laut
                    rute Kalianget menuju Pulau Raas dan sebaliknya.
                </p>

                <p>
                    Melalui website ini, pengunjung dapat mengakses
                    informasi jadwal kapal, armada, fasilitas
                    pelabuhan, serta pengumuman terkait perjalanan.
                </p>

                <a href="{{ url('/informasi') }}" class="lr-btn-main">
                    Tentang Lintas Raas <span>↗</span>
                </a>
            </div>

        </div>
    </section>


    <!-- PENGUMUMAN -->
    <section class="lr-news-section">
        <div class="lr-container">

            <div class="lr-section-top">
                <div>
                    <span class="lr-label">INFORMASI TERKINI</span>
                    <h2>Pengumuman dan pemberitahuan.</h2>
                    <p class="lr-section-desc">
                        Informasi yang perlu diketahui sebelum
                        melakukan perjalanan penyeberangan.
                    </p>
                </div>

                <a href="{{ url('/pengumuman') }}" class="lr-inline-link">
                    Semua Pengumuman <span>↗</span>
                </a>
            </div>

            <div class="lr-news-grid">

                <article class="lr-news-card">
                    <div class="lr-news-meta">
                        <span>INFORMASI</span>
                        <b>01</b>
                    </div>
                    <h3>Informasi Jadwal Keberangkatan</h3>
                    <p>
                        Pastikan untuk memeriksa informasi jadwal
                        kapal sebelum melakukan perjalanan.
                    </p>
                    <a href="{{ url('/pengumuman') }}">
                        Baca informasi <span>→</span>
                    </a>
                </article>

                <article class="lr-news-card">
                    <div class="lr-news-meta">
                        <span>PELAYANAN</span>
                        <b>02</b>
                    </div>
                    <h3>Informasi Pelayanan Penumpang</h3>
                    <p>
                        Ketahui informasi pelayanan dan prosedur
                        sebelum melakukan penyeberangan.
                    </p>
                    <a href="{{ url('/pengumuman') }}">
                        Baca informasi <span>→</span>
                    </a>
                </article>

                <article class="lr-news-card">
                    <div class="lr-news-meta">
                        <span>KESELAMATAN</span>
                        <b>03</b>
                    </div>
                    <h3>Utamakan Keselamatan Perjalanan</h3>
                    <p>
                        Ikuti arahan petugas dan ketentuan keselamatan
                        selama berada di kapal.
                    </p>
                    <a href="{{ url('/pengumuman') }}">
                        Baca informasi <span>→</span>
                    </a>
                </article>

            </div>
        </div>
    </section>


    <!-- KONTAK -->
    <section class="lr-contact-section">
        <div class="lr-container lr-contact-inner">

            <div>
                <span class="lr-contact-label">LINTAS RAAS / KONTAK</span>
                <h2>Butuh informasi lebih lanjut?</h2>
                <p>
                    Sampaikan pertanyaan atau pesan melalui
                    halaman kontak Lintas Raas.
                </p>
            </div>

            <a href="{{ url('/kontak') }}" class="lr-contact-button">
                Hubungi Kami <span>↗</span>
            </a>

        </div>
    </section>

</div>

@endsection
