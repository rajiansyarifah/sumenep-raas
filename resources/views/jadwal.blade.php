
@extends('layouts.public')

@section('title', 'Lintas Raas | Jadwal Kapal')

@section('content')

<style>
/* =========================================
   LINTAS RAAS - HALAMAN JADWAL KAPAL
   MODERN OCEAN DARK THEME
========================================= */

.lr-schedule-page {
    --navy: #071e33;
    --navy-2: #0b2b43;
    --blue: #103b59;
    --card: #164665;
    --ocean: #087fbd;
    --cyan: #50d4df;
    --gold: #e9b96e;
    --white: #ffffff;
    --muted: #b9d0df;

    color: var(--white);
    background: var(--navy);
    min-height: 100vh;
    padding-bottom: 75px;
}

.lr-schedule-page * {
    box-sizing: border-box;
}

.lr-schedule-page .schedule-container {
    width: min(1120px, calc(100% - 40px));
    margin: 0 auto;
}

/* HERO */

.lr-schedule-page .schedule-hero {
    position: relative;
    overflow: hidden;
    padding: 85px 0 75px;
    background:
        radial-gradient(circle at 85% 20%, rgba(80,212,223,.18), transparent 28%),
        radial-gradient(circle at 10% 90%, rgba(8,127,189,.22), transparent 35%),
        linear-gradient(135deg, #071e33, #103b59);
}

.lr-schedule-page .schedule-hero::before,
.lr-schedule-page .schedule-hero::after {
    content: "";
    position: absolute;
    border: 1px solid rgba(80,212,223,.13);
    border-radius: 50%;
    pointer-events: none;
}

.lr-schedule-page .schedule-hero::before {
    width: 350px;
    height: 350px;
    right: -100px;
    top: -150px;
}

.lr-schedule-page .schedule-hero::after {
    width: 240px;
    height: 240px;
    right: -45px;
    top: -95px;
}

.lr-schedule-page .hero-content {
    position: relative;
    z-index: 1;
    max-width: 750px;
}

.lr-schedule-page .hero-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 16px;
    border: 1px solid rgba(80,212,223,.35);
    border-radius: 30px;
    background: rgba(80,212,223,.09);
    color: var(--cyan);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.2px;
    margin-bottom: 22px;
}

.lr-schedule-page .hero-label span {
    width: 8px;
    height: 8px;
    background: var(--cyan);
    border-radius: 50%;
}

.lr-schedule-page .schedule-hero h1 {
    font-size: clamp(32px, 5vw, 49px);
    line-height: 1.18;
    font-weight: 800;
    margin: 0 0 18px;
    letter-spacing: -.8px;
}

.lr-schedule-page .schedule-hero h1 span {
    color: var(--cyan);
}

.lr-schedule-page .schedule-hero p {
    max-width: 650px;
    color: var(--muted);
    font-size: 15px;
    line-height: 1.9;
    margin: 0;
}

/* ROUTE INFORMATION */

.lr-schedule-page .route-section {
    padding-top: 35px;
}

.lr-schedule-page .route-card {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    align-items: center;
    gap: 25px;
    padding: 30px;
    border: 1px solid rgba(80,212,223,.17);
    border-radius: 20px;
    background: linear-gradient(135deg, #103b59, #164665);
    box-shadow: 0 15px 35px rgba(0,0,0,.16);
}

.lr-schedule-page .route-location {
    display: flex;
    align-items: center;
    gap: 15px;
}

.lr-schedule-page .route-location:last-child {
    justify-content: flex-end;
    text-align: right;
}

.lr-schedule-page .route-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 14px;
    background: rgba(80,212,223,.13);
    color: var(--cyan);
    font-size: 22px;
}

.lr-schedule-page .route-location small {
    display: block;
    color: var(--muted);
    font-size: 12px;
    margin-bottom: 5px;
}

.lr-schedule-page .route-location strong {
    font-size: 17px;
    font-weight: 800;
}

.lr-schedule-page .route-line {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--cyan);
    font-size: 20px;
}

/* SECTION HEADING */

.lr-schedule-page .section-heading {
    margin: 65px 0 25px;
}

.lr-schedule-page .section-heading small {
    display: block;
    color: var(--cyan);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 10px;
}

.lr-schedule-page .section-heading h2 {
    font-size: clamp(24px, 3vw, 31px);
    font-weight: 800;
    margin: 0 0 10px;
}

.lr-schedule-page .section-heading p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
    margin: 0;
}

/* SEARCH */

.lr-schedule-page .schedule-search {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr auto auto;
    gap: 12px;
    padding: 22px;
    border: 1px solid rgba(80,212,223,.15);
    border-radius: 18px;
    background: var(--navy-2);
    margin-bottom: 22px;
}

.lr-schedule-page .search-field {
    min-width: 0;
}

.lr-schedule-page .search-field label {
    display: block;
    color: var(--muted);
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 9px;
}

.lr-schedule-page .search-field input,
.lr-schedule-page .search-field select {
    width: 100%;
    height: 45px;
    padding: 0 13px;
    border: 1px solid rgba(185,208,223,.2);
    border-radius: 9px;
    outline: none;
    background: #164665;
    color: var(--white);
    font-family: inherit;
    font-size: 13px;
}

.lr-schedule-page .search-field input::placeholder {
    color: #9db5c5;
}

.lr-schedule-page .search-field select option {
    background: var(--navy-2);
}

.lr-schedule-page .search-field input:focus,
.lr-schedule-page .search-field select:focus {
    border-color: var(--cyan);
    box-shadow: 0 0 0 3px rgba(80,212,223,.1);
}

.lr-schedule-page .search-actions {
    display: flex;
    align-items: flex-end;
    gap: 8px;
}

.lr-schedule-page .search-button,
.lr-schedule-page .reset-button {
    height: 45px;
    padding: 0 18px;
    border: 0;
    border-radius: 9px;
    cursor: pointer;
    font-family: inherit;
    font-size: 13px;
    font-weight: 800;
    transition: .2s;
}

.lr-schedule-page .search-button {
    background: var(--ocean);
    color: var(--white);
}

.lr-schedule-page .search-button:hover {
    background: #0799dc;
}

.lr-schedule-page .reset-button {
    background: rgba(185,208,223,.12);
    color: var(--muted);
}

.lr-schedule-page .reset-button:hover {
    background: rgba(185,208,223,.2);
}

/* TABLE */

.lr-schedule-page .table-card {
    overflow: hidden;
    border: 1px solid rgba(80,212,223,.15);
    border-radius: 18px;
    background: var(--navy-2);
}

.lr-schedule-page .table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 20px 23px;
    border-bottom: 1px solid rgba(185,208,223,.13);
}

.lr-schedule-page .table-header h3 {
    font-size: 16px;
    font-weight: 800;
    margin: 0;
}

.lr-schedule-page .table-header span {
    color: var(--cyan);
    font-size: 12px;
    font-weight: 700;
}

.lr-schedule-page .table-responsive {
    width: 100%;
    overflow-x: auto;
}

.lr-schedule-page .schedule-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

.lr-schedule-page .schedule-table thead {
    background: #164665;
}

.lr-schedule-page .schedule-table th {
    padding: 16px 15px;
    color: var(--cyan);
    text-align: left;
    white-space: nowrap;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .5px;
}

.lr-schedule-page .schedule-table td {
    padding: 17px 15px;
    border-bottom: 1px solid rgba(185,208,223,.09);
    color: #e5f0f6;
    font-size: 13px;
    white-space: nowrap;
}

.lr-schedule-page .schedule-table tbody tr {
    transition: background .2s;
}

.lr-schedule-page .schedule-table tbody tr:hover {
    background: rgba(80,212,223,.06);
}

.lr-schedule-page .schedule-table tbody tr:last-child td {
    border-bottom: 0;
}

.lr-schedule-page .ship-name {
    color: var(--white);
    font-weight: 800;
}

.lr-schedule-page .schedule-status {
    display: inline-block;
    padding: 6px 11px;
    border: 1px solid rgba(80,212,223,.25);
    border-radius: 30px;
    background: rgba(80,212,223,.1);
    color: var(--cyan);
    font-size: 11px;
    font-weight: 800;
}

.lr-schedule-page .empty-row {
    padding: 35px 20px !important;
    color: var(--muted) !important;
    text-align: center;
    white-space: normal !important;
}

/* INFORMATION CARDS */

.lr-schedule-page .info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-top: 25px;
}

.lr-schedule-page .info-card {
    padding: 24px;
    border: 1px solid rgba(80,212,223,.14);
    border-radius: 16px;
    background: linear-gradient(145deg, #103b59, #0b2b43);
}

.lr-schedule-page .info-icon {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background: rgba(80,212,223,.12);
    color: var(--cyan);
    font-size: 20px;
    margin-bottom: 17px;
}

.lr-schedule-page .info-card h3 {
    font-size: 15px;
    margin: 0 0 9px;
}

.lr-schedule-page .info-card p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
}

/* HELP BANNER */

.lr-schedule-page .help-banner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    padding: 30px;
    margin-top: 45px;
    border: 1px solid rgba(80,212,223,.2);
    border-radius: 18px;
    background:
        radial-gradient(circle at 90% 20%, rgba(80,212,223,.16), transparent 35%),
        linear-gradient(120deg, #103b59, #164665);
}

.lr-schedule-page .help-banner h3 {
    font-size: 19px;
    margin: 0 0 8px;
}

.lr-schedule-page .help-banner p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.7;
    margin: 0;
}

.lr-schedule-page .help-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    padding: 13px 20px;
    border-radius: 9px;
    background: var(--cyan);
    color: var(--navy);
    text-decoration: none;
    font-size: 13px;
    font-weight: 800;
    transition: .2s;
}

.lr-schedule-page .help-button:hover {
    background: #8ceaf0;
    transform: translateY(-2px);
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .lr-schedule-page .schedule-search {
        grid-template-columns: repeat(2, 1fr);
    }

    .lr-schedule-page .search-actions {
        grid-column: span 2;
    }

    .lr-schedule-page .info-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .lr-schedule-page .schedule-container {
        width: min(100% - 30px, 1120px);
    }

    .lr-schedule-page .schedule-hero {
        padding: 65px 0 55px;
    }

    .lr-schedule-page .schedule-hero p {
        font-size: 13px;
    }

    .lr-schedule-page .route-card {
        grid-template-columns: 1fr;
        gap: 18px;
        padding: 22px;
    }

    .lr-schedule-page .route-location:last-child {
        justify-content: flex-start;
        text-align: left;
    }

    .lr-schedule-page .route-line {
        padding-left: 10px;
        transform: rotate(90deg);
        transform-origin: left center;
        width: 25px;
        height: 10px;
    }

    .lr-schedule-page .section-heading {
        margin-top: 48px;
    }

    .lr-schedule-page .schedule-search {
        grid-template-columns: 1fr;
        padding: 17px;
    }

    .lr-schedule-page .search-actions {
        grid-column: auto;
    }

    .lr-schedule-page .search-button,
    .lr-schedule-page .reset-button {
        flex: 1;
    }

    .lr-schedule-page .info-grid {
        grid-template-columns: 1fr;
    }

    .lr-schedule-page .help-banner {
        align-items: flex-start;
        flex-direction: column;
        padding: 23px;
    }
}
/* PERBAIKAN BACKGROUND HALAMAN JADWAL */

.lr-schedule-page {
    background: #071e33 !important;
}

.lr-schedule-page .schedule-container,
.lr-schedule-page .route-section {
    background: transparent !important;
    box-shadow: none;
}

.lr-schedule-page .schedule-hero {
    display: block !important;
    min-height: 280px;
    padding: 85px 0 75px !important;
}

.lr-schedule-page .hero-content {
    display: block !important;
    visibility: visible !important;
}

.lr-schedule-page .schedule-hero h1,
.lr-schedule-page .schedule-hero p {
    color: #ffffff !important;
    
}

/* PERBAIKAN WARNA JUDUL DAN TEKS */

.lr-schedule-page .section-heading h2 {
    color: #ffffff !important;
    margin-bottom: 12px;
}

.lr-schedule-page .info-card h3 {
    color: #ffffff !important;
    font-weight: 800;
}

.lr-schedule-page .info-card p {
    color: #c4d9e7 !important;
}

.lr-schedule-page .section-heading p {
    color: #b9d0df !important;
}

.lr-schedule-page .table-header h3 {
    color: #ffffff !important;
}

.lr-schedule-page .help-banner h3 {
    color: #ffffff !important;
}

</style>

<div class="lr-schedule-page">

    <!-- HERO -->
    <section class="schedule-hero">
        <div class="schedule-container">
            <div class="hero-content">
                <div class="hero-label">
                    <span></span>
                    INFORMASI PENYEBERANGAN
                </div>

                <h1>
                    Jadwal Kapal<br>
                    <span>Kalianget - Raas</span>
                </h1>

                <p>
                    Temukan informasi jadwal keberangkatan kapal untuk perjalanan
                    menuju Pulau Raas maupun sebaliknya. Rencanakan perjalanan
                    Anda dengan lebih mudah melalui informasi yang tersedia.
                </p>
            </div>
        </div>
    </section>

    <div class="schedule-container">

        <!-- RUTE -->
        <section class="route-section">
            <div class="route-card">

                <div class="route-location">
                    <div class="route-icon">⚓</div>
                    <div>
                        <small>Pelabuhan Asal</small>
                        <strong>Kalianget</strong>
                    </div>
                </div>

                <div class="route-line">
                    <span>●</span>
                    <span>⟷</span>
                    <span>●</span>
                </div>

                <div class="route-location">
                    <div class="route-icon">⚓</div>
                    <div>
                        <small>Pelabuhan Tujuan</small>
                        <strong>Pulau Raas</strong>
                    </div>
                </div>

            </div>
        </section>

        <!-- JADWAL -->
        <section>
            <div class="section-heading">
                <small>JADWAL KEBERANGKATAN</small>
                <h2>Informasi Jadwal Kapal</h2>
                <p>
                    Lihat jadwal keberangkatan kapal dan gunakan fitur pencarian
                    untuk menemukan informasi yang Anda butuhkan.
                </p>
            </div>

            <!-- FILTER -->
            <form class="schedule-search" id="scheduleSearchForm">

                <div class="search-field">
                    <label for="namaKapal">Nama Kapal</label>
                    <input
                        type="text"
                        id="namaKapal"
                        placeholder="Cari nama kapal..."
                    >
                </div>

                <div class="search-field">
                    <label for="rute">Rute Penyeberangan</label>
                    <select id="rute">
                        <option value="semua">Semua Rute</option>
                        <option value="kalianget">Kalianget - Raas</option>
                        <option value="raas">Raas - Kalianget</option>
                    </select>
                </div>

                <div class="search-field">
                    <label for="hari">Hari Keberangkatan</label>
                    <select id="hari">
                        <option value="semua">Semua Hari</option>
                        <option value="senin">Senin</option>
                        <option value="selasa">Selasa</option>
                        <option value="rabu">Rabu</option>
                        <option value="kamis">Kamis</option>
                        <option value="jumat">Jumat</option>
                        <option value="sabtu">Sabtu</option>
                        <option value="minggu">Minggu</option>
                    </select>
                </div>

                <div class="search-actions">
                    <button type="submit" class="search-button">
                        Cari Jadwal
                    </button>

                    <button type="reset" class="reset-button" id="resetSearch">
                        Reset
                    </button>
                </div>

            </form>

            <!-- TABEL -->
            <div class="table-card">

                <div class="table-header">
                    <h3>Daftar Jadwal Keberangkatan</h3>
                    <span>Lintas Raas</span>
                </div>

                <div class="table-responsive">
                    <table class="schedule-table">

                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>NAMA KAPAL</th>
                                <th>PELABUHAN ASAL</th>
                                <th>PELABUHAN TUJUAN</th>
                                <th>HARI</th>
                                <th>JAM</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>

                        <tbody id="scheduleTableBody">

                            @forelse ($jadwals as $index => $jadwal)

                                @php
                                    $bagianRute = preg_split('/\s*[-–—]\s*/u', $jadwal->rute ?? '', 2);

                                    $pelabuhanAsal = $bagianRute[0] ?? '-';
                                    $pelabuhanTujuan = $bagianRute[1] ?? '-';

                                    $tanggal = \Carbon\Carbon::parse($jadwal->tanggal_keberangkatan);
                                    $hariKeberangkatan = $tanggal->locale('id')->translatedFormat('l');
                                    $hariFilter = strtolower($hariKeberangkatan);
                                    $ruteFilter = strtolower($jadwal->rute ?? '');
                                @endphp

                                <tr
                                    class="schedule-row"
                                    data-nama="{{ strtolower($jadwal->nama_kapal ?? '') }}"
                                    data-rute="{{ $ruteFilter }}"
                                    data-hari="{{ $hariFilter }}"
                                >
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <span class="ship-name">
                                            {{ $jadwal->nama_kapal }}
                                        </span>
                                    </td>

                                    <td>{{ $pelabuhanAsal }}</td>

                                    <td>{{ $pelabuhanTujuan }}</td>

                                    <td>{{ ucfirst($hariKeberangkatan) }}</td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($jadwal->jam_keberangkatan)->format('H:i') }}
                                        WIB
                                    </td>

                                    <td>
                                        <span class="schedule-status">
                                            {{ $jadwal->status }}
                                        </span>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="empty-row">
                                        Belum ada jadwal kapal yang tersedia.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- INFORMASI PENTING -->
        <section>
            <div class="section-heading">
                <small>PANDUAN PERJALANAN</small>
                <h2>Informasi Penting Sebelum Berangkat</h2>
                <p>
                    Perhatikan beberapa hal berikut agar perjalanan penyeberangan
                    Anda berjalan lebih nyaman.
                </p>
            </div>

            <div class="info-grid">

                <div class="info-card">
                    <div class="info-icon">⏰</div>
                    <h3>Datang Lebih Awal</h3>
                    <p>
                        Usahakan datang ke pelabuhan lebih awal sebelum waktu
                        keberangkatan kapal.
                    </p>
                </div>

                <div class="info-card">
                    <div class="info-icon">📄</div>
                    <h3>Siapkan Dokumen</h3>
                    <p>
                        Pastikan tiket dan dokumen perjalanan yang diperlukan
                        sudah disiapkan.
                    </p>
                </div>

                <div class="info-card">
                    <div class="info-icon">⚓</div>
                    <h3>Ikuti Petugas</h3>
                    <p>
                        Perhatikan arahan petugas pelabuhan demi keamanan
                        dan kelancaran perjalanan.
                    </p>
                </div>

            </div>
        </section>

        <!-- BANTUAN -->
        <section class="help-banner">
            <div>
                <h3>Masih Memiliki Pertanyaan?</h3>
                <p>
                    Hubungi kami jika membutuhkan informasi lebih lanjut
                    mengenai jadwal dan layanan penyeberangan.
                </p>
            </div>

            <a href="{{ url('/kontak') }}" class="help-button">
                Hubungi Kami →
            </a>
        </section>

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('scheduleSearchForm');
    const namaKapal = document.getElementById('namaKapal');
    const rute = document.getElementById('rute');
    const hari = document.getElementById('hari');
    const resetButton = document.getElementById('resetSearch');
    const tableBody = document.getElementById('scheduleTableBody');

    if (!form || !tableBody) return;

    const rows = Array.from(
        tableBody.querySelectorAll('.schedule-row')
    );

    function filterSchedule() {
        const keyword = namaKapal.value.trim().toLowerCase();
        const selectedRoute = rute.value;
        const selectedDay = hari.value;

        let visibleCount = 0;

        const emptyRow = document.getElementById('filterEmpty');

        if (emptyRow) {
            emptyRow.remove();
        }

        rows.forEach(function (row) {
            const shipName = row.dataset.nama || '';
            const routeName = row.dataset.rute || '';
            const departureDay = row.dataset.hari || '';

            const matchName = shipName.includes(keyword);

            let matchRoute = true;

            if (selectedRoute === 'kalianget') {
                matchRoute =
                    routeName.includes('kalianget') &&
                    routeName.includes('raas') &&
                    routeName.indexOf('kalianget') < routeName.indexOf('raas');
            } else if (selectedRoute === 'raas') {
                matchRoute =
                    routeName.includes('raas') &&
                    routeName.includes('kalianget') &&
                    routeName.indexOf('raas') < routeName.indexOf('kalianget');
            }

            const matchDay =
                selectedDay === 'semua' ||
                departureDay === selectedDay;

            const isVisible = matchName && matchRoute && matchDay;

            row.style.display = isVisible ? '' : 'none';

            if (isVisible) {
                visibleCount++;
            }
        });

        if (rows.length > 0 && visibleCount === 0) {
            const messageRow = document.createElement('tr');

            messageRow.id = 'filterEmpty';
            messageRow.innerHTML = `
                <td colspan="7" class="empty-row">
                    Jadwal kapal yang Anda cari tidak ditemukan.
                </td>
            `;

            tableBody.appendChild(messageRow);
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        filterSchedule();
    });

    namaKapal.addEventListener('input', filterSchedule);
    rute.addEventListener('change', filterSchedule);
    hari.addEventListener('change', filterSchedule);

    form.addEventListener('reset', function () {
        setTimeout(filterSchedule, 0);
    });

});
</script>
@endpush

@endsection
