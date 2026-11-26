
@extends('layouts.public')

@section('title', 'Lintas Raas | Pengumuman')

@section('content')

<style>
/* =========================================
   LINTAS RAAS - HALAMAN PENGUMUMAN
   MODERN OCEAN DARK THEME
========================================= */

.lr-announcement-page {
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

.lr-announcement-page * {
    box-sizing: border-box;
}

/* HERO */

.lr-announcement-page .announcement-hero {
    position: relative;
    min-height: 440px;
    display: flex;
    align-items: center;
    overflow: hidden;
    padding: 80px 8%;
    background:
        linear-gradient(
            90deg,
            rgba(7, 30, 51, .94) 0%,
            rgba(7, 30, 51, .78) 45%,
            rgba(7, 30, 51, .15) 100%
        ),
        url('/images/pengumuman-pelabuhan.jpg') center 55% / cover no-repeat;
}

.lr-announcement-page .announcement-hero::after {
    content: "";
    position: absolute;
    inset: auto 0 0;
    height: 90px;
    background: linear-gradient(transparent, var(--navy));
}

.lr-announcement-page .hero-content {
    position: relative;
    z-index: 2;
    max-width: 700px;
}

.lr-announcement-page .hero-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 16px;
    border-radius: 30px;
    border: 1px solid rgba(233,185,110,.4);
    background: rgba(233,185,110,.12);
    color: var(--gold);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.lr-announcement-page .hero-label span {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--gold);
    box-shadow: 0 0 10px var(--gold);
}

.lr-announcement-page .announcement-hero h1 {
    margin: 22px 0 15px;
    color: var(--white);
    font-size: clamp(35px, 5vw, 52px);
    line-height: 1.15;
    font-weight: 800;
}

.lr-announcement-page .announcement-hero p {
    max-width: 620px;
    color: #d2e4ef;
    font-size: 15px;
    line-height: 1.9;
}

/* CONTAINER */

.lr-announcement-page .announcement-container {
    width: min(1150px, 90%);
    margin: 0 auto;
    padding: 35px 0 85px;
    position: relative;
    z-index: 2;
}

/* SECTION HEADING */

.lr-announcement-page .section-heading {
    margin-bottom: 30px;
}

.lr-announcement-page .section-heading small {
    display: block;
    color: var(--gold);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.lr-announcement-page .section-heading h2 {
    color: var(--white);
    font-size: 29px;
    font-weight: 800;
    margin-bottom: 10px;
}

.lr-announcement-page .section-heading p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

/* GRID */

.lr-announcement-page .announcement-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 25px;
}

/* CARD */

.lr-announcement-page .announcement-card {
    overflow: hidden;
    border-radius: 17px;
    background: linear-gradient(145deg, #164665, #0d344f);
    border: 1px solid rgba(255,255,255,.09);
    box-shadow: 0 12px 30px rgba(0,0,0,.18);
    transition: .3s ease;
}

.lr-announcement-page .announcement-card:hover {
    transform: translateY(-7px);
    border-color: rgba(233,185,110,.4);
    box-shadow: 0 18px 35px rgba(0,0,0,.28);
}

/* IMAGE */

.lr-announcement-page .announcement-image {
    height: 205px;
    position: relative;
    overflow: hidden;
    background: #0b2b43;
}

.lr-announcement-page .announcement-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s ease;
}

.lr-announcement-page .announcement-card:hover .announcement-image img {
    transform: scale(1.06);
}

.lr-announcement-page .no-image {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background:
        radial-gradient(circle at top right, rgba(233,185,110,.2), transparent 45%),
        linear-gradient(135deg, #164665, #071e33);
    color: var(--gold);
    font-size: 43px;
}

.lr-announcement-page .image-overlay {
    position: absolute;
    inset: auto 0 0;
    height: 65px;
    background: linear-gradient(transparent, rgba(7,30,51,.6));
}

/* CONTENT */

.lr-announcement-page .announcement-content {
    padding: 23px;
}

.lr-announcement-page .category {
    display: inline-flex;
    align-items: center;
    padding: 7px 13px;
    margin-bottom: 15px;
    border-radius: 30px;
    background: rgba(233,185,110,.13);
    border: 1px solid rgba(233,185,110,.25);
    color: var(--gold);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .5px;
    text-transform: uppercase;
}

.lr-announcement-page .announcement-content h3 {
    color: var(--white);
    font-size: 18px;
    line-height: 1.5;
    font-weight: 800;
    margin-bottom: 12px;
}

.lr-announcement-page .date {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--aqua);
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 15px;
}

.lr-announcement-page .date::before {
    content: "●";
    font-size: 8px;
}

.lr-announcement-page .announcement-content .content {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.9;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

/* EMPTY STATE */

.lr-announcement-page .empty-state {
    grid-column: 1 / -1;
    padding: 65px 25px;
    text-align: center;
    border: 1px dashed rgba(233,185,110,.3);
    border-radius: 18px;
    background: linear-gradient(145deg, #103b59, #0b2b43);
}

.lr-announcement-page .empty-icon {
    width: 75px;
    height: 75px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    border-radius: 50%;
    background: rgba(233,185,110,.13);
    color: var(--gold);
    font-size: 32px;
}

.lr-announcement-page .empty-state h3 {
    color: var(--white);
    font-size: 21px;
    margin-bottom: 10px;
}

.lr-announcement-page .empty-state p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
}

/* BOTTOM NOTE */

.lr-announcement-page .announcement-note {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-top: 55px;
    padding: 25px 28px;
    border-radius: 16px;
    background: linear-gradient(110deg, #103b59, #164665);
    border: 1px solid rgba(233,185,110,.2);
}

.lr-announcement-page .note-icon {
    flex-shrink: 0;
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: rgba(233,185,110,.13);
    color: var(--gold);
    font-size: 24px;
}

.lr-announcement-page .note-text h3 {
    color: var(--white);
    font-size: 16px;
    margin-bottom: 6px;
}

.lr-announcement-page .note-text p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .lr-announcement-page .announcement-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .lr-announcement-page .announcement-hero {
        min-height: 370px;
        padding: 60px 6%;
        background-position: 60% center;
    }

    .lr-announcement-page .announcement-hero h1 {
        font-size: 34px;
    }

    .lr-announcement-page .announcement-hero p {
        font-size: 13px;
    }

    .lr-announcement-page .announcement-container {
        width: 90%;
        padding-top: 25px;
    }

    .lr-announcement-page .section-heading h2 {
        font-size: 24px;
    }

    .lr-announcement-page .announcement-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .lr-announcement-page .announcement-image {
        height: 210px;
    }

    .lr-announcement-page .announcement-note {
        align-items: flex-start;
        padding: 20px;
    }
}
</style>

<div class="lr-announcement-page">

    <!-- HERO -->
    <section class="announcement-hero">
        <div class="hero-content">

            <div class="hero-label">
                <span></span>
                PEMBERITAHUAN RESMI
            </div>

            <h1>Pengumuman Lintas Raas</h1>

            <p>
                Temukan berbagai pemberitahuan terbaru mengenai layanan
                penyeberangan, perubahan jadwal, dan informasi penting
                lainnya untuk perjalanan Anda.
            </p>

        </div>
    </section>

    <!-- CONTENT -->
    <main class="announcement-container">

        <div class="section-heading">
            <small>INFORMASI PENTING</small>
            <h2>Pengumuman Terbaru</h2>
            <p>
                Ikuti perkembangan dan pemberitahuan resmi
                layanan penyeberangan kapal Lintas Raas.
            </p>
        </div>

        <div class="announcement-grid">

            @forelse($pengumumans as $pengumuman)

                <article class="announcement-card">

                    <div class="announcement-image">

                        @if($pengumuman->gambar)
                            <img
                                src="{{ asset('storage/'.$pengumuman->gambar) }}"
                                alt="{{ $pengumuman->judul }}"
                            >
                        @else
                            <div class="no-image">📢</div>
                        @endif

                        <div class="image-overlay"></div>

                    </div>

                    <div class="announcement-content">

                        <span class="category">
                            {{ $pengumuman->kategori ?: 'Pengumuman' }}
                        </span>

                        <h3>{{ $pengumuman->judul }}</h3>

                        <div class="date">
                            {{ $pengumuman->created_at->format('d F Y') }}
                        </div>

                        <p class="content">{{ $pengumuman->isi }}</p>

                    </div>

                </article>

            @empty

                <div class="empty-state">

                    <div class="empty-icon">📢</div>

                    <h3>Belum Ada Pengumuman</h3>

                    <p>
                        Pengumuman terbaru akan ditampilkan di halaman ini.
                        Silakan kunjungi kembali untuk mendapatkan informasi
                        terbaru dari Lintas Raas.
                    </p>

                </div>

            @endforelse

        </div>

        <!-- NOTE -->
        <div class="announcement-note">

            <div class="note-icon">ⓘ</div>

            <div class="note-text">
                <h3>Jangan Lewatkan Informasi Penting</h3>
                <p>
                    Selalu periksa pengumuman terbaru sebelum melakukan
                    perjalanan agar Anda mengetahui perubahan atau
                    pemberitahuan layanan penyeberangan.
                </p>
            </div>

        </div>

    </main>

</div>

@endsection
