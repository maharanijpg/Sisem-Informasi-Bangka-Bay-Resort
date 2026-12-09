<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$sudahLogin = !empty($_SESSION['is_login']) && ($_SESSION['role'] ?? '') === 'pengunjung';
?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap">

<section id="ulasan" class="ulasan-page">

    <div class="ulasan-heading">
        <h1 class="ulasan-title">Ulasan Pengunjung</h1>
        <p class="ulasan-subtitle">
            Bagikan pengalaman Anda dan bantu kami meningkatkan
            kualitas layanan Bangka Bay Resort.
        </p>
    </div>

    <div class="ulasan-layout">

        <!-- KOLOM KIRI: RINGKASAN RATING -->
        <div class="ulasan-kolom-kiri">

            <div class="ulasan-box ulasan-ringkasan">
                <h2 class="ulasan-box-title">★ Rating Pengunjung</h2>

                <div class="ulasan-rating-utama">
                    <strong id="ulasanRataRata">0.0</strong>
                    <div>
                        <div id="ulasanBintangRata" class="ulasan-rating-bintang">
                            ★★★★★
                        </div>
                        <span id="ulasanJumlah">0 ulasan</span>
                    </div>
                </div>

                <div id="ulasanDistribusi" class="ulasan-distribusi"></div>

                <div class="ulasan-tambah-area">
                    <h3 id="ulasanFormJudul">Berikan Rating Anda</h3>
                    <p>
                        Ceritakan pengalaman Anda selama menggunakan
                        layanan Bangka Bay Resort.
                    </p>

                    <button
                        type="button"
                        id="btnUlasan"
                        class="ulasan-btn-utama"
                        data-login="<?= $sudahLogin ? '1' : '0' ?>">
                        Tambah Ulasan
                    </button>
                </div>
            </div>

        </div>

        <!-- KOLOM KANAN: DAFTAR KOMENTAR -->
        <div class="ulasan-box ulasan-daftar">
            <h2 class="ulasan-box-title">Komentar Pengguna</h2>

            <div id="ulasanGrid" class="ulasan-grid">
                <p class="ulasan-info">Memuat ulasan...</p>
            </div>
        </div>

    </div>

    <!-- POP UP FORM ULASAN (tambah / edit) -->
    <div id="ulasanModal" class="ulasan-modal" hidden>
        <div class="ulasan-modal__box" role="dialog" aria-modal="true" aria-labelledby="ulasanJudul">

            <h3 id="ulasanJudul" class="ulasan-modal__title">TAMBAH ULASAN</h3>

            <p class="ulasan-modal__label">RATING</p>
            <div id="ulasanBintang" class="ulasan-bintang" role="radiogroup" aria-label="Rating">
                <button type="button" class="ulasan-bintang__item" data-nilai="1" aria-label="1 bintang">★</button>
                <button type="button" class="ulasan-bintang__item" data-nilai="2" aria-label="2 bintang">★</button>
                <button type="button" class="ulasan-bintang__item" data-nilai="3" aria-label="3 bintang">★</button>
                <button type="button" class="ulasan-bintang__item" data-nilai="4" aria-label="4 bintang">★</button>
                <button type="button" class="ulasan-bintang__item" data-nilai="5" aria-label="5 bintang">★</button>
            </div>

            <p class="ulasan-modal__label">ULASAN</p>
            <textarea id="ulasanTeks" class="ulasan-modal__teks" maxlength="500"
                      placeholder="Masukkan Ulasan Anda"></textarea>

            <p id="ulasanPesan" class="ulasan-modal__pesan" aria-live="polite"></p>

            <div id="ulasanAksi" class="ulasan-modal__aksi"></div>
        </div>
    </div>

    <!-- POP UP PERLU LOGIN -->
    <div id="ulasanLoginModal" class="ulasan-modal" hidden>
        <div class="ulasan-modal__box ulasan-modal__box--kecil" role="dialog" aria-modal="true">
            <h3 class="ulasan-modal__title">LOGIN DIPERLUKAN</h3>
            <p class="ulasan-modal__isi">
                Silakan login terlebih dahulu untuk menambahkan ulasan.
            </p>
            <div class="ulasan-modal__aksi ulasan-modal__aksi--dua">
                <button type="button" class="ulasan-btn" id="ulasanKeLogin">LOGIN</button>
                <button type="button" class="ulasan-btn" id="ulasanTutupLogin">BATAL</button>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    "use strict";

    // Dibungkus fungsi sendiri supaya tidak bentrok dengan variabel di booking.php (mis. const API)
    const URL_DASAR = "/ProyekTI1/pengunjungHotel/";
    const URL_LOGIN = "/ProyekTI1/login.php";
    const AVATAR_DEFAULT =
        "data:image/svg+xml;utf8," + encodeURIComponent(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 56 56">' +
            '<circle cx="28" cy="28" r="28" fill="#7a4a10"/>' +
            '<circle cx="28" cy="21" r="9" fill="#fff"/>' +
            '<path d="M10 50c2-11 10-16 18-16s16 5 18 16a28 28 0 0 1-36 0z" fill="#fff"/></svg>'
        );

    const el = {
        tombol:      document.getElementById("btnUlasan"),
        grid:        document.getElementById("ulasanGrid"),
        modal:       document.getElementById("ulasanModal"),
        judul:       document.getElementById("ulasanJudul"),
        bintang:     document.querySelectorAll("#ulasanBintang .ulasan-bintang__item"),
        teks:        document.getElementById("ulasanTeks"),
        pesan:       document.getElementById("ulasanPesan"),
        aksi:        document.getElementById("ulasanAksi"),
        loginModal:  document.getElementById("ulasanLoginModal"),
        keLogin:     document.getElementById("ulasanKeLogin"),
        tutupLogin:  document.getElementById("ulasanTutupLogin")
    };

    const state = {
        login: el.tombol.dataset.login === "1",
        ulasanSaya: null,      // {rating, komentar} atau null
        rating: 0,
        mode: "tambah",
        sibuk: false
    };

    async function bacaJson(response) {
        const teks = await response.text();
        try {
            return JSON.parse(teks);
        } catch (e) {
            console.error("Respons server bukan JSON:", teks);
            throw new Error("Respons server tidak valid (cek error PHP di console).");
        }
    }

    // ===== BINTANG =====
    function buatBintang(jumlah) {
        const wadah = document.createElement("div");
        wadah.className = "ulasan-card__bintang";
        wadah.setAttribute("aria-label", "Rating " + jumlah + " dari 5");
        for (let i = 1; i <= 5; i++) {
            const s = document.createElement("span");
            s.textContent = "★";
            if (i <= jumlah) s.className = "aktif";
            wadah.appendChild(s);
        }
        return wadah;
    }

    function setRating(nilai) {
        state.rating = nilai;
        el.bintang.forEach(b => b.classList.toggle("aktif", Number(b.dataset.nilai) <= nilai));
    }

    // ===== DAFTAR ULASAN =====
    function buatKartu(u) {
        const kartu = document.createElement("div");
        kartu.className = "ulasan-card";

        const kepala = document.createElement("div");
        kepala.className = "ulasan-card__kepala";

        const foto = document.createElement("img");
        foto.className = "ulasan-card__foto";
        foto.alt = "";
        foto.src = u.foto || AVATAR_DEFAULT;
        foto.onerror = function () { this.onerror = null; this.src = AVATAR_DEFAULT; };

        const nama = document.createElement("span");
        nama.className = "ulasan-card__nama";
        nama.textContent = u.username + " - " + u.tanggal;

        kepala.append(foto, nama);

        const isi = document.createElement("p");
        isi.className = "ulasan-card__isi";
        isi.textContent = u.komentar;

        kartu.append(kepala, buatBintang(u.rating), isi);
        return kartu;
    }

    function perbaruiRingkasan(data) {
        const rataRata = document.getElementById("ulasanRataRata");
        const bintangRata = document.getElementById("ulasanBintangRata");
        const jumlah = document.getElementById("ulasanJumlah");
        const distribusi = document.getElementById("ulasanDistribusi");

        const total = data.length;
        const nilaiTotal = data.reduce(
            (sum, ulasan) => sum + Number(ulasan.rating || 0),
            0
        );

        const rata = total ? nilaiTotal / total : 0;

        rataRata.textContent = rata.toFixed(1);
        bintangRata.textContent = "★★★★★";
        bintangRata.style.background =
            `linear-gradient(90deg, #f5b82e ${rata / 5 * 100}%, #ddd ${rata / 5 * 100}%)`;
        bintangRata.style.webkitBackgroundClip = "text";
        bintangRata.style.webkitTextFillColor = "transparent";

        jumlah.textContent = `${total} ulasan`;

        distribusi.innerHTML = "";

        for (let nilai = 5; nilai >= 1; nilai--) {
            const banyak = data.filter(
                ulasan => Number(ulasan.rating) === nilai
            ).length;

            const persen = total ? (banyak / total) * 100 : 0;

            const baris = document.createElement("div");
            baris.className = "ulasan-distribusi-baris";

            const label = document.createElement("span");
            label.textContent = nilai + " ★";

            const jalur = document.createElement("div");
            jalur.className = "ulasan-distribusi-jalur";

            const isi = document.createElement("div");
            isi.className = "ulasan-distribusi-isi";
            isi.style.width = persen + "%";

            const angka = document.createElement("span");
            angka.textContent = banyak;

            jalur.appendChild(isi);
            baris.append(label, jalur, angka);
            distribusi.appendChild(baris);
        }
    }

    function aturTombolUtama() {
        el.tombol.textContent = state.ulasanSaya ? "Edit Ulasan" : "Tambah Ulasan";
    }

    async function muatUlasan() {
        try {
            const response = await fetch(URL_DASAR + "ambil_ulasan.php", { credentials: "same-origin" });
            const hasil = await bacaJson(response);

            if (!hasil.berhasil) {
                el.grid.innerHTML = "";
                const p = document.createElement("p");
                p.className = "ulasan-info";
                p.textContent = hasil.pesan || "Ulasan gagal dimuat.";
                el.grid.appendChild(p);
                return;
            }

            state.login = !!hasil.login;
            state.ulasanSaya = hasil.ulasan_saya || null;
            aturTombolUtama();

            el.grid.innerHTML = "";
            const dataUlasan = hasil.data || [];
            perbaruiRingkasan(dataUlasan);

            if (dataUlasan.length === 0) {
                const p = document.createElement("p");
                p.className = "ulasan-info";
                p.textContent = "Belum ada ulasan. Jadilah yang pertama!";
                el.grid.appendChild(p);
                return;
            }
            hasil.data.forEach(u => el.grid.appendChild(buatKartu(u)));

        } catch (error) {
            console.error("Gagal memuat ulasan:", error);
            el.grid.innerHTML = "";
            const p = document.createElement("p");
            p.className = "ulasan-info";
            p.textContent = "Ulasan gagal dimuat. Silakan coba lagi.";
            el.grid.appendChild(p);
        }
    }

    // ===== POP UP =====
    function bukaModal(modal) {
        modal.hidden = false;
        document.body.style.overflow = "hidden";
    }

    function tutupSemuaModal() {
        el.modal.hidden = true;
        el.loginModal.hidden = true;
        document.body.style.overflow = "";
    }

    function buatTombol(teks, aksi) {
        const b = document.createElement("button");
        b.type = "button";
        b.className = "ulasan-btn";
        b.textContent = teks;
        b.addEventListener("click", aksi);
        return b;
    }

    function bukaForm() {
        el.pesan.textContent = "";
        el.aksi.innerHTML = "";

        if (state.ulasanSaya) {
            state.mode = "edit";
            el.judul.textContent = "EDIT ULASAN";
            setRating(state.ulasanSaya.rating);
            el.teks.value = state.ulasanSaya.komentar;
            el.aksi.classList.add("ulasan-modal__aksi--tiga");
            el.aksi.classList.remove("ulasan-modal__aksi--satu");
            el.aksi.append(
                buatTombol("HAPUS", hapus),
                buatTombol("SIMPAN", simpan),
                buatTombol("BATAL", tutupSemuaModal)
            );
        } else {
            state.mode = "tambah";
            el.judul.textContent = "TAMBAH ULASAN";
            setRating(0);
            el.teks.value = "";

            el.aksi.classList.add("ulasan-modal__aksi--dua");
            el.aksi.classList.remove(
                "ulasan-modal__aksi--satu",
                "ulasan-modal__aksi--tiga"
            );
            el.aksi.append(
                buatTombol("KEMBALI", tutupSemuaModal),
                buatTombol("KIRIM ULASAN", simpan)
            );
        }
        
        bukaModal(el.modal);
    }

    async function kirim(url, data) {
        if (state.sibuk) return null;
        state.sibuk = true;
        el.aksi.querySelectorAll("button").forEach(b => b.disabled = true);
        try {
            const response = await fetch(URL_DASAR + url, {
                method: "POST", body: data, credentials: "same-origin"
            });
            return await bacaJson(response);
        } catch (error) {
            console.error(error);
            el.pesan.textContent = error.message || "Terjadi kesalahan. Pastikan server XAMPP aktif.";
            return null;
        } finally {
            state.sibuk = false;
            el.aksi.querySelectorAll("button").forEach(b => b.disabled = false);
        }
    }

    async function simpan() {
        const komentar = el.teks.value.trim();

        if (state.rating < 1) { el.pesan.textContent = "Pilih rating terlebih dahulu."; return; }
        if (komentar === "")  { el.pesan.textContent = "Ulasan tidak boleh kosong."; return; }

        const data = new FormData();
        data.append("mode", state.mode);
        data.append("rating", state.rating);
        data.append("komentar", komentar);

        const hasil = await kirim("simpan_ulasan.php", data);
        if (!hasil) return;

        if (!hasil.berhasil) {
            el.pesan.textContent = hasil.pesan || "Ulasan gagal disimpan.";
            if (hasil.perlu_login) { tutupSemuaModal(); bukaModal(el.loginModal); }
            if (hasil.konflik) { await muatUlasan(); setTimeout(tutupSemuaModal, 1800); }
            return;
        }

        tutupSemuaModal();
        await muatUlasan();
    }

    function hapus() {
        popupTanya(
            "Apakah Anda yakin ingin menghapus ulasan ini?",
            prosesHapus
        );
    }

    async function prosesHapus() {
        const hasil = await kirim("hapus_ulasan.php", new FormData());
        if (!hasil) return;

        if (!hasil.berhasil) {
            el.pesan.textContent = hasil.pesan || "Ulasan gagal dihapus.";
            if (hasil.konflik) { await muatUlasan(); setTimeout(tutupSemuaModal, 1800); }
            return;
        }

        tutupSemuaModal();
        await muatUlasan();
    }

    // ===== EVENT =====
    el.tombol.addEventListener("click", () => {
        if (!state.login) { bukaModal(el.loginModal); return; }
        bukaForm();
    });

    el.bintang.forEach(b => {
        b.addEventListener("click", () => setRating(Number(b.dataset.nilai)));
    });

    el.keLogin.addEventListener("click", () => { window.location.href = URL_LOGIN; });
    el.tutupLogin.addEventListener("click", tutupSemuaModal);

    // Klik area gelap menutup pop up
    [el.modal, el.loginModal].forEach(m => {
        m.addEventListener("click", e => { if (e.target === m) tutupSemuaModal(); });
    });

    document.addEventListener("keydown", e => {
        if (e.key === "Escape" && (!el.modal.hidden || !el.loginModal.hidden)) tutupSemuaModal();
    });

    muatUlasan();
})();
</script>