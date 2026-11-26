
@extends('layouts.public')

@section('title', 'Lintas Raas | Informasi Penyeberangan')

@section('content')

<style>
/* =========================================
   LINTAS RAAS - HALAMAN INFORMASI
   MODERN OCEAN DARK THEME
========================================= */

.lr-info-page {
    --navy: #071e33;
    --navy-2: #0b2b43;
    --blue: #103b59;
    --card: #164665;
    --ocean: #087fbd;
    --aqua: #50d4df;
    --gold: #e9b96e;
    --white: #ffffff;
    --muted: #b9d0df;

    background: var(--navy);
    color: var(--white);
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
}

.lr-info-page * {
    box-sizing: border-box;
}

/* HERO */

.lr-info-page .info-hero {
    position: relative;
    min-height: 440px;
    display: flex;
    align-items: center;
    overflow: hidden;
    padding: 85px 8%;
    background:
        linear-gradient(
            90deg,
            rgba(7, 30, 51, .96) 0%,
            rgba(7, 30, 51, .82) 48%,
            rgba(7, 30, 51, .25) 100%
        ),
        url('/images/kapal-1.jpg') center 55% / cover no-repeat;
}

.lr-info-page .info-hero::after {
    content: "";
    position: absolute;
    inset: auto 0 0;
    height: 100px;
    background: linear-gradient(transparent, var(--navy));
}

.lr-info-page .hero-content {
    position: relative;
    z-index: 2;
    max-width: 700px;
}

.lr-info-page .hero-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 16px;
    border: 1px solid rgba(80, 212, 223, .35);
    border-radius: 30px;
    background: rgba(80, 212, 223, .10);
    color: var(--aqua);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.lr-info-page .hero-label span {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--aqua);
    box-shadow: 0 0 10px var(--aqua);
}

.lr-info-page .info-hero h1 {
    margin: 22px 0 16px;
    color: var(--white);
    font-size: clamp(34px, 5vw, 53px);
    line-height: 1.15;
    font-weight: 800;
}

.lr-info-page .info-hero p {
    max-width: 610px;
    color: #d2e4ef;
    font-size: 15px;
    line-height: 1.9;
}

/* CONTAINER */

.lr-info-page .info-container {
    width: min(1150px, 90%);
    margin: 0 auto;
    padding: 35px 0 85px;
    position: relative;
    z-index: 2;
}

/* SECTION TITLE */

.lr-info-page .section-heading {
    margin-bottom: 30px;
}

.lr-info-page .section-heading small {
    display: block;
    color: var(--aqua);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.lr-info-page .section-heading h2 {
    color: var(--white);
    font-size: 29px;
    font-weight: 800;
    margin-bottom: 10px;
}

.lr-info-page .section-heading p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

/* INFORMATION GRID */

.lr-info-page .info-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 25px;
}

.lr-info-page .info-card {
    overflow: hidden;
    border-radius: 17px;
    background: linear-gradient(145deg, #164665, #0d344f);
    border: 1px solid rgba(255,255,255,.09);
    box-shadow: 0 12px 30px rgba(0,0,0,.18);
    transition: .3s ease;
}

.lr-info-page .info-card:hover {
    transform: translateY(-7px);
    border-color: rgba(80,212,223,.4);
    box-shadow: 0 18px 35px rgba(0,0,0,.28);
}

/* IMAGE */

.lr-info-page .info-image {
    position: relative;
    height: 210px;
    overflow: hidden;
    background: #0b2b43;
}

.lr-info-page .info-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .5s ease;
}

.lr-info-page .info-card:hover .info-image img {
    transform: scale(1.06);
}

.lr-info-page .no-image {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background:
        radial-gradient(circle at top right, rgba(80,212,223,.2), transparent 45%),
        linear-gradient(135deg, #164665, #071e33);
    color: var(--aqua);
    font-size: 45px;
}

.lr-info-page .image-overlay {
    position: absolute;
    inset: auto 0 0;
    height: 70px;
    background: linear-gradient(transparent, rgba(7,30,51,.55));
}

/* CARD CONTENT */

.lr-info-page .info-content {
    padding: 23px;
}

.lr-info-page .info-date {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--aqua);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .4px;
}

.lr-info-page .info-date::before {
    content: "●";
    font-size: 8px;
}

.lr-info-page .info-content h3 {
    margin: 13px 0 12px;
    color: var(--white);
    font-size: 18px;
    line-height: 1.5;
    font-weight: 800;
}

.lr-info-page .info-content p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.9;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

/* EMPTY STATE */

.lr-info-page .empty-state {
    grid-column: 1 / -1;
    padding: 65px 25px;
    text-align: center;
    border: 1px dashed rgba(80,212,223,.3);
    border-radius: 18px;
    background: linear-gradient(145deg, #103b59, #0b2b43);
}

.lr-info-page .empty-icon {
    width: 75px;
    height: 75px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    border-radius: 50%;
    background: rgba(80,212,223,.12);
    color: var(--aqua);
    font-size: 32px;
}

.lr-info-page .empty-state h3 {
    color: var(--white);
    font-size: 21px;
    margin-bottom: 10px;
}

.lr-info-page .empty-state p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
}

/* BOTTOM INFORMATION */

.lr-info-page .info-note {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-top: 55px;
    padding: 25px 28px;
    border-radius: 16px;
    background: linear-gradient(110deg, #103b59, #164665);
    border: 1px solid rgba(80,212,223,.2);
}

.lr-info-page .note-icon {
    flex-shrink: 0;
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: rgba(80,212,223,.13);
    color: var(--aqua);
    font-size: 24px;
}

.lr-info-page .note-text h3 {
    color: var(--white);
    font-size: 16px;
    margin-bottom: 6px;
}

.lr-info-page .note-text p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .lr-info-page .info-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .lr-info-page .info-hero {
        min-height: 380px;
        padding: 65px 6%;
        background-position: 60% center;
    }

    .lr-info-page .info-hero h1 {
        font-size: 34px;
    }

    .lr-info-page .info-hero p {
        font-size: 13px;
    }

    .lr-info-page .info-container {
        width: 90%;
        padding-top: 25px;
    }

    .lr-info-page .section-heading h2 {
        font-size: 24px;
    }

    .lr-info-page .info-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .lr-info-page .info-image {
        height: 210px;
    }

    .lr-info-page .info-note {
        align-items: flex-start;
        padding: 20px;
    }
}
</style>

<div class="lr-info-page">

    <!-- HERO -->
    <section class="info-hero">
        <div class="hero-content">

            <div class="hero-label">
                <span></span>
                INFORMASI LINTAS RAAS
            </div>

            <h1>Informasi Penyeberangan</h1>

            <p>
                Dapatkan informasi terbaru mengenai layanan penyeberangan
                kapal rute Kalianget menuju Pulau Raas. Pastikan Anda selalu
                mendapatkan informasi sebelum melakukan perjalanan.
            </p>

        </div>
    </section>

    <!-- CONTENT -->
    <main class="info-container">

        <div class="section-heading">
            <small>UPDATE TERKINI</small>
            <h2>Informasi Terbaru</h2>
            <p>
                Berbagai informasi resmi yang disampaikan oleh pengelola
                Lintas Raas untuk membantu perjalanan Anda.
            </p>
        </div>

        <div class="info-grid">

            @forelse($informasis as $informasi)

                <article class="info-card">

                    <div class="info-image">

                        @if($informasi->gambar)
                            <img
                                src="{{ asset('storage/'.$informasi->gambar) }}"
                                alt="{{ $informasi->judul }}"
                            >
                        @else
                            <div class="no-image">
                                ℹ
                            </div>
                        @endif

                        <div class="image-overlay"></div>

                    </div>

                    <div class="info-content">

                        <div class="info-date">
                            {{ $informasi->created_at->format('d F Y') }}
                        </div>

                        <h3>{{ $informasi->judul }}</h3>

                        <p>{{ $informasi->isi }}</p>

                    </div>

                </article>

            @empty

                <div class="empty-state">

                    <div class="empty-icon">ℹ</div>

                    <h3>Belum Ada Informasi</h3>

                    <p>
                        Informasi terbaru mengenai penyeberangan
                        akan ditampilkan di halaman ini.
                    </p>

                </div>

            @endforelse

        </div>

        <!-- NOTE -->
        <div class="info-note">

            <div class="note-icon">ⓘ</div>

            <div class="note-text">
                <h3>Pastikan Mendapatkan Informasi Terbaru</h3>
                <p>
                    Periksa informasi dan jadwal penyeberangan sebelum
                    berangkat agar perjalanan Anda berjalan lebih lancar.
                </p>
            </div>

        </div>

    </main>

</div>

@endsection
