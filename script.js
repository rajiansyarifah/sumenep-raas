
document.addEventListener("DOMContentLoaded", function () {

    // =====================================
    // 1. TAHUN OTOMATIS
    // =====================================

    const year = document.getElementById("currentYear");

    if (year) {
        year.textContent = new Date().getFullYear();
    }


    // =====================================
    // 2. NAVBAR AKTIF
    // =====================================

    const currentPage =
        window.location.pathname.split("/").pop() || "index.html";

    const navLinks = document.querySelectorAll(
        ".main-nav a, header nav a"
    );

    navLinks.forEach(function (link) {
        const linkPage = link.getAttribute("href");

        if (linkPage === currentPage) {
            link.classList.add("active");
        }
    });


    // =====================================
    // 3. MENU RESPONSIVE
    // =====================================

    const menuToggle = document.getElementById("menuToggle");
    const navLinksContainer = document.getElementById("navLinks");

    if (menuToggle && navLinksContainer) {

        menuToggle.addEventListener("click", function () {

            const isOpen = navLinksContainer.classList.toggle("show");

            menuToggle.setAttribute("aria-expanded", isOpen);
            menuToggle.innerHTML = isOpen ? "✕" : "☰";

        });

        navLinksContainer.querySelectorAll("a").forEach(function (link) {

            link.addEventListener("click", function () {
                navLinksContainer.classList.remove("show");
                menuToggle.setAttribute("aria-expanded", "false");
                menuToggle.innerHTML = "☰";
            });

        });

    }


    // =====================================
    // 4. PENCARIAN JADWAL KAPAL
    // =====================================

    const namaKapal = document.getElementById("namaKapal");
    const rute = document.getElementById("rute");
    const hari = document.getElementById("hari");

    if (namaKapal && rute && hari) {

        const jadwalForm = namaKapal.closest("form");

        const tabelBody = document.querySelector("table tbody");

        if (jadwalForm && tabelBody) {

            jadwalForm.addEventListener("submit", function (event) {

                event.preventDefault();

                const keyword = namaKapal.value.toLowerCase().trim();
                const pilihanRute = rute.value.toLowerCase();
                const pilihanHari = hari.value.toLowerCase();

                const rows = tabelBody.querySelectorAll("tr");

                let ditemukan = false;

                rows.forEach(function (row) {

                    const isi = row.textContent.toLowerCase();

                    if (
                        isi.includes("belum tersedia") ||
                        isi.includes("tidak tersedia")
                    ) {
                        return;
                    }

                    const cocokNama = !keyword || isi.includes(keyword);
                    const cocokRute =
                        pilihanRute === "semua" ||
                        isi.includes(pilihanRute);

                    const cocokHari =
                        pilihanHari === "semua" ||
                        isi.includes(pilihanHari);

                    const cocok =
                        cocokNama && cocokRute && cocokHari;

                    row.style.display = cocok ? "" : "none";

                    if (cocok) {
                        ditemukan = true;
                    }

                });

                if (!ditemukan) {
                    alert("Jadwal kapal yang dicari tidak ditemukan.");
                }

            });

            jadwalForm.addEventListener("reset", function () {

                setTimeout(function () {

                    tabelBody.querySelectorAll("tr").forEach(function (row) {
                        row.style.display = "";
                    });

                }, 0);

            });

        }

    }


    // =====================================
    // 5. FORM KONTAK
    // =====================================

    document.querySelectorAll("form").forEach(function (form) {

        const email = form.querySelector('input[type="email"]');
        const pesan = form.querySelector("textarea");

        if (email && pesan) {

            form.addEventListener("submit", function (event) {

                event.preventDefault();

                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }

                alert(
                    "Formulir berhasil diperiksa.\n\n" +
                    "Fitur pengiriman pesan belum terhubung " +
                    "ke server. Hubungkan backend agar pesan dapat dikirim."
                );

            });

        }

    });


    // =====================================
    // 6. ANIMASI SCROLL SEDERHANA
    // =====================================

    const animatedElements = document.querySelectorAll(
        ".service-card, .announcement-card"
    );

    if ("IntersectionObserver" in window) {

        const observer = new IntersectionObserver(function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                    observer.unobserve(entry.target);
                }

            });

        }, {
            threshold: 0.12
        });

        animatedElements.forEach(function (element) {
            element.classList.add("reveal");
            observer.observe(element);
        });

    }

});

/* =====================================
   FILTER DAN PENCARIAN PENGUMUMAN
===================================== */

const announcementSearch = document.getElementById("announcementSearch");
const announcementCategory = document.getElementById("announcementCategory");
const announcementGrid = document.getElementById("announcementGrid");
const announcementEmpty = document.getElementById("announcementEmpty");
const announcementFilters = document.querySelectorAll(".announcement-filter");

if (announcementGrid) {
    const announcementItems = announcementGrid.querySelectorAll(".announcement-item");

    let activeCategory = "semua";

    function filterAnnouncements() {
        const keyword = announcementSearch
            ? announcementSearch.value.toLowerCase().trim()
            : "";

        let visibleCount = 0;

        announcementItems.forEach(item => {
            const category = item.dataset.category;
            const content = item.textContent.toLowerCase();

            const categoryMatch =
                activeCategory === "semua" || category === activeCategory;

            const searchMatch = content.includes(keyword);

            if (categoryMatch && searchMatch) {
                item.style.display = "";
                visibleCount++;
            } else {
                item.style.display = "none";
            }
        });

        if (announcementEmpty) {
            announcementEmpty.hidden = visibleCount !== 0;
        }
    }

    announcementFilters.forEach(button => {
        button.addEventListener("click", function () {
            activeCategory = this.dataset.filter;

            announcementFilters.forEach(filter => {
                filter.classList.remove("active");
            });

            this.classList.add("active");

            if (announcementCategory) {
                announcementCategory.value = activeCategory;
            }

            filterAnnouncements();
        });
    });

    if (announcementCategory) {
        announcementCategory.addEventListener("change", function () {
            activeCategory = this.value;

            announcementFilters.forEach(button => {
                button.classList.toggle(
                    "active",
                    button.dataset.filter === activeCategory
                );
            });

            filterAnnouncements();
        });
    }

    if (announcementSearch) {
        announcementSearch.addEventListener("input", filterAnnouncements);
    }

    filterAnnouncements();
}

/* =====================================
   FORM KONTAK LINTAS RAAS
===================================== */

const contactForm = document.getElementById("contactForm");

if (contactForm) {
    contactForm.addEventListener("submit", function (event) {
        event.preventDefault();

        const nama = document.getElementById("contactName").value.trim();
        const email = document.getElementById("contactEmail").value.trim();
        const subjek = document.getElementById("contactSubject").value;
        const pesan = document.getElementById("contactMessage").value.trim();

        const messageBox = document.getElementById("contactFormMessage");

        if (!nama || !email || !subjek || !pesan) {
            messageBox.textContent = "Mohon lengkapi semua kolom terlebih dahulu.";
            return;
        }

        const isiEmail =
            `Nama: ${nama}\n` +
            `Email: ${email}\n\n` +
            `Pesan:\n${pesan}`;

        /*
          Ganti alamat di bawah dengan email resmi
          pengelola Lintas Raas setelah tersedia.
        */
        const emailTujuan = "";

        if (!emailTujuan) {
            messageBox.textContent =
                "Formulir sudah terisi. Tambahkan alamat email resmi penerima pada script.js agar pesan dapat dikirim melalui aplikasi email.";
            return;
        }

        const mailtoLink =
            `mailto:${emailTujuan}` +
            `?subject=${encodeURIComponent(subjek)}` +
            `&body=${encodeURIComponent(isiEmail)}`;

        window.location.href = mailtoLink;
    });
}
/* =====================================
   DATA JADWAL KAPAL LINTAS RAAS
===================================== */

const dataJadwal = [
    {
        namaKapal: "Nama Kapal 1",
        rute: "Kalianget - Raas",
        hari: "Senin",
        berangkat: "08.00 WIB",
        tiba: "11.00 WIB",
        keterangan: "Contoh data"
    },
    {
        namaKapal: "Nama Kapal 2",
        rute: "Raas - Kalianget",
        hari: "Selasa",
        berangkat: "09.00 WIB",
        tiba: "12.00 WIB",
        keterangan: "Contoh data"
    }
];

/* =====================================
   TAMPILKAN JADWAL KAPAL
===================================== */

const scheduleBody = document.getElementById("scheduleBody");

function tampilkanJadwal(data) {
    if (!scheduleBody) return;

    scheduleBody.innerHTML = "";

    if (data.length === 0) {
        scheduleBody.innerHTML = `
            <tr>
                <td colspan="6">Jadwal kapal tidak ditemukan.</td>
            </tr>
        `;
        return;
    }

    data.forEach(jadwal => {
        scheduleBody.innerHTML += `
            <tr>
                <td>${jadwal.namaKapal}</td>
                <td>${jadwal.rute}</td>
                <td>${jadwal.hari}</td>
                <td>${jadwal.berangkat}</td>
                <td>${jadwal.tiba}</td>
                <td>${jadwal.keterangan}</td>
            </tr>
        `;
    });
}

tampilkanJadwal(dataJadwal);