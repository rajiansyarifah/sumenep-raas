
@extends('layouts.public')

@section('title', 'Lintas Raas | Armada Kapal')

@section('content')

<style>
/* =========================================
   LINTAS RAAS - HALAMAN ARMADA
   MODERN OCEAN DARK THEME
========================================= */

.lr-armada-page {
    --navy: #071e33;
    --navy-2: #0b2b43;
    --blue: #103b59;
    --card: #164665;
    --ocean: #087fbd;
    --cyan: #50d4df;
    --gold: #e9b96e;
    --white: #ffffff;
    --muted: #b9d0df;

    background: var(--navy);
    color: var(--white);
    min-height: 100vh;
    padding-bottom: 75px;
}

.lr-armada-page * {
    box-sizing: border-box;
}

.lr-armada-page .armada-container {
    width: min(1120px, calc(100% - 40px));
    margin: 0 auto;
}

/* =========================================
   HERO FOTO KAPAL
========================================= */

.lr-armada-page .armada-hero {
    position: relative;
    display: flex;
    align-items: center;
    min-height: 460px;
    overflow: hidden;
    padding: 90px 0;

    background:
        linear-gradient(
            90deg,
            rgba(7, 30, 51, .95) 0%,
            rgba(7, 30, 51, .82) 45%,
            rgba(7, 30, 51, .30) 100%
        ),
        url('/images/kapal-1.jpg') center 55% / cover no-repeat;
}

.lr-armada-page .armada-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        0deg,
        rgba(7,30,51,.45),
        transparent 45%
    );
    pointer-events: none;
}

.lr-armada-page .hero-content {
    position: relative;
    z-index: 1;
    max-width: 760px;
}

.lr-armada-page .hero-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 16px;
    border: 1px solid rgba(80,212,223,.35);
    border-radius: 30px;
    background: rgba(7,30,51,.5);
    color: var(--cyan);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 22px;
}

.lr-armada-page .hero-label span {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--cyan);
}

.lr-armada-page .armada-hero h1 {
    color: var(--white);
    font-size: clamp(32px, 5vw, 49px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -.8px;
    margin: 0 0 20px;
}

.lr-armada-page .armada-hero h1 span {
    color: var(--cyan);
}

.lr-armada-page .armada-hero p {
    max-width: 680px;
    color: #e0edf5;
    font-size: 15px;
    line-height: 1.9;
    margin: 0;
}

/* =========================================
   SECTION HEADING
========================================= */

.lr-armada-page .armada-section {
    padding: 65px 0;
}

.lr-armada-page .section-heading {
    margin-bottom: 32px;
}

.lr-armada-page .section-heading .subtitle {
    display: block;
    color: var(--cyan);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 11px;
}

.lr-armada-page .section-heading h2 {
    color: var(--white);
    font-size: clamp(25px, 3vw, 32px);
    font-weight: 800;
    margin: 0 0 12px;
}

.lr-armada-page .section-heading p {
    max-width: 700px;
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
    margin: 0;
}

/* =========================================
   ARMADA GRID
========================================= */

.lr-armada-page .armada-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.lr-armada-page .armada-card {
    overflow: hidden;
    border: 1px solid rgba(80,212,223,.16);
    border-radius: 17px;
    background: linear-gradient(145deg, #103b59, #0b2b43);
    box-shadow: 0 12px 28px rgba(0,0,0,.14);
    transition: transform .25s, border-color .25s, box-shadow .25s;
}

.lr-armada-page .armada-card:hover {
    transform: translateY(-6px);
    border-color: rgba(80,212,223,.4);
    box-shadow: 0 18px 35px rgba(0,0,0,.22);
}

/* =========================================
   CARD IMAGE
========================================= */

.lr-armada-page .card-image {
    position: relative;
    height: 205px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background:
        radial-gradient(circle at 50% 40%, rgba(80,212,223,.2), transparent 45%),
        linear-gradient(135deg, #164665, #087fbd);
}

.lr-armada-page .ship-placeholder {
    font-size: 72px;
    filter: drop-shadow(0 10px 12px rgba(0,0,0,.2));
    transition: transform .3s;
}

.lr-armada-page .armada-card:hover .ship-placeholder {
    transform: scale(1.1);
}

.lr-armada-page .card-image::after {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 45px;
    background: linear-gradient(transparent, rgba(7,30,51,.35));
}

/* =========================================
   CARD CONTENT
========================================= */

.lr-armada-page .card-content {
    padding: 23px;
}

.lr-armada-page .card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 16px;
}

.lr-armada-page .ship-type {
    display: inline-block;
    padding: 7px 11px;
    border-radius: 7px;
    background: rgba(80,212,223,.11);
    color: var(--cyan);
    font-size: 11px;
    font-weight: 800;
}

.lr-armada-page .status {
    display: inline-block;
    padding: 7px 11px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 800;
}

.lr-armada-page .status-aktif {
    background: rgba(46,204,113,.13);
    color: #72e5a0;
    border: 1px solid rgba(46,204,113,.22);
}

.lr-armada-page .status-nonaktif {
    background: rgba(255,100,100,.12);
    color: #ff9999;
    border: 1px solid rgba(255,100,100,.22);
}

.lr-armada-page .status-lain {
    background: rgba(185,208,223,.1);
    color: var(--muted);
    border: 1px solid rgba(185,208,223,.16);
}

.lr-armada-page .card-content h3 {
    color: var(--white);
    font-size: 20px;
    font-weight: 800;
    margin: 0 0 20px;
}

/* =========================================
   CAPACITY
========================================= */

.lr-armada-page .capacity-list {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 11px;
    margin-bottom: 18px;
}

.lr-armada-page .capacity-item {
    padding: 14px;
    border: 1px solid rgba(80,212,223,.1);
    border-radius: 10px;
    background: rgba(7,30,51,.48);
}

.lr-armada-page .capacity-item span {
    display: block;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.5;
    margin-bottom: 8px;
}

.lr-armada-page .capacity-item strong {
    display: block;
    color: var(--cyan);
    font-size: 16px;
    font-weight: 800;
}

/* =========================================
   DESCRIPTION
========================================= */

.lr-armada-page .description {
    padding-top: 16px;
    border-top: 1px solid rgba(185,208,223,.13);
}

.lr-armada-page .description strong {
    display: block;
    color: var(--white);
    font-size: 12px;
    margin-bottom: 8px;
}

.lr-armada-page .description p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
}

/* =========================================
   EMPTY STATE
========================================= */

.lr-armada-page .empty-state {
    grid-column: 1 / -1;
    padding: 55px 25px;
    border: 1px solid rgba(80,212,223,.16);
    border-radius: 17px;
    background: linear-gradient(145deg, #103b59, #0b2b43);
    text-align: center;
}

.lr-armada-page .empty-icon {
    font-size: 55px;
    margin-bottom: 17px;
}

.lr-armada-page .empty-state h3 {
    color: var(--white);
    font-size: 20px;
    margin: 0 0 10px;
}

.lr-armada-page .empty-state p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
}

/* =========================================
   INFORMATION BANNER
========================================= */

.lr-armada-page .info-section {
    padding: 35px 0 10px;
}

.lr-armada-page .info-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    padding: 32px;
    border: 1px solid rgba(80,212,223,.2);
    border-radius: 18px;
    background:
        radial-gradient(circle at 90% 20%, rgba(80,212,223,.16), transparent 35%),
        linear-gradient(120deg, #103b59, #164665);
}

.lr-armada-page .info-text {
    max-width: 700px;
}

.lr-armada-page .info-text h2 {
    color: var(--white);
    font-size: 23px;
    font-weight: 800;
    margin: 0 0 12px;
}

.lr-armada-page .info-text p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
}

.lr-armada-page .info-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    padding: 14px 21px;
    border-radius: 9px;
    background: var(--cyan);
    color: var(--navy);
    font-size: 13px;
    font-weight: 800;
    text-decoration: none;
    transition: .2s;
}

.lr-armada-page .info-button:hover {
    background: #8ceaf0;
    transform: translateY(-2px);
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 950px) {
    .lr-armada-page .armada-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .lr-armada-page .armada-container {
        width: min(100% - 30px, 1120px);
    }

    .lr-armada-page .armada-hero {
        min-height: 390px;
        padding: 65px 0;
        background-position: 60% center;
    }

    .lr-armada-page .armada-hero p {
        font-size: 13px;
    }

    .lr-armada-page .armada-section {
        padding: 50px 0;
    }

    .lr-armada-page .armada-grid {
        grid-template-columns: 1fr;
    }

    .lr-armada-page .card-image {
        height: 190px;
    }

    .lr-armada-page .info-box {
        align-items: flex-start;
        flex-direction: column;
        padding: 24px;
    }

    .lr-armada-page .info-text h2 {
        font-size: 20px;
    }
}
</style>

<div class="lr-armada-page">

    <!-- HERO FOTO KAPAL -->
    <section class="armada-hero">
        <div class="armada-container">
            <div class="hero-content">

                <div class="hero-label">
                    <span></span>
                    LAYANAN TRANSPORTASI LAUT
                </div>

                <h1>
                    Mengenal Armada Kapal
                    <span>Lintas Raas</span>
                </h1>

                <p>
                    Kenali armada kapal yang melayani perjalanan penyeberangan
                    menuju Pulau Raas. Temukan informasi mengenai jenis kapal,
                    kapasitas penumpang, kapasitas kendaraan, serta status
                    operasional setiap armada.
                </p>

            </div>
        </div>
    </section>

    <div class="armada-container">

        <!-- DAFTAR ARMADA -->
        <section class="armada-section">

            <div class="section-heading">
                <span class="subtitle">ARMADA KAMI</span>

                <h2>Daftar Armada Kapal</h2>

                <p>
                    Berikut adalah informasi armada kapal yang tersedia
                    dalam layanan penyeberangan Lintas Raas.
                </p>
            </div>

            <div class="armada-grid">

                @forelse ($armadas as $armada)

                    @php
                        $status = strtolower(trim($armada->status ?? ''));

                        if ($status === 'aktif') {
                            $statusClass = 'status-aktif';
                        } elseif ($status === 'nonaktif') {
                            $statusClass = 'status-nonaktif';
                        } else {
                            $statusClass = 'status-lain';
                        }
                    @endphp

                    <article class="armada-card">

                        <div class="card-image">
                            <div class="ship-placeholder">🚢</div>
                        </div>

                        <div class="card-content">

                            <div class="card-top">

                                <span class="ship-type">
                                    {{ $armada->jenis_kapal ?: 'Jenis kapal' }}
                                </span>

                                <span class="status {{ $statusClass }}">
                                    {{ $armada->status ?: 'Belum tersedia' }}
                                </span>

                            </div>

                            <h3>{{ $armada->nama_kapal }}</h3>

                            <div class="capacity-list">

                                <div class="capacity-item">
                                    <span>Kapasitas Penumpang</span>

                                    <strong>
                                        {{ $armada->kapasitas_penumpang ?: 0 }}
                                        Orang
                                    </strong>
                                </div>

                                <div class="capacity-item">
                                    <span>Kapasitas Kendaraan</span>

                                    <strong>
                                        {{ $armada->kapasitas_kendaraan ?: 0 }}
                                        Unit
                                    </strong>
                                </div>

                            </div>

                            <div class="description">
                                <strong>Keterangan</strong>

                                <p>
                                    {{ $armada->keterangan ?: 'Belum ada keterangan armada.' }}
                                </p>
                            </div>

                        </div>

                    </article>

                @empty

                    <div class="empty-state">
                        <div class="empty-icon">🚢</div>

                        <h3>Data Armada Belum Tersedia</h3>

                        <p>
                            Informasi armada kapal akan ditampilkan setelah
                            data ditambahkan oleh administrator.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

        <!-- INFORMASI TAMBAHAN -->
        <section class="info-section">

            <div class="info-box">

                <div class="info-text">
                    <h2>Informasi Perjalanan Kapal</h2>

                    <p>
                        Sebelum melakukan perjalanan, pastikan Anda telah
                        mengetahui jadwal keberangkatan kapal dan informasi
                        layanan penyeberangan. Periksa informasi terbaru
                        agar perjalanan Anda berjalan dengan lancar.
                    </p>
                </div>

                <a href="{{ url('/jadwal') }}" class="info-button">
                    Lihat Jadwal Kapal →
                </a>

            </div>

        </section>

    </div>

</div>

@endsection
