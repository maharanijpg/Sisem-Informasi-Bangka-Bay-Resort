<?php
require_once __DIR__ . '/../config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$emailLogin = $_SESSION['email'] ?? '';

$qTipe = mysqli_query(
    $koneksi,
    "SELECT
        id_tipekamar,
        nama_tipe,
        harga_non_breakfast,
        harga_breakfast
     FROM tabel_tipekamar
     ORDER BY id_tipekamar ASC"
);

$noHpLogin = '';

if (!empty($_SESSION['user_id'])) {

    $idUser = (int) $_SESSION['user_id'];

    $qHp = mysqli_query(
        $koneksi,
        "SELECT no_hp
         FROM tabel_user
         WHERE id_user = $idUser"
    );

    if ($qHp && $baris = mysqli_fetch_assoc($qHp)) {
        $noHpLogin = $baris['no_hp'] ?? '';
    }
}
?>

<section id="booking" class="reservasi-page">

    <!-- =====================================================
         RIWAYAT PESANAN
    ====================================================== -->

    <div id="riwayatView" class="reservasi-view">

        <h1 class="reservasi-title">
            Riwayat Pesanan
        </h1>

        <div class="status-info">
    <div class="status-info__header">
        <h3>Mengenal Status Reservasi</h3>
        <p>
            Berikut tahapan reservasi kamar di Bangka Bay Resort
            hingga masa menginap selesai.
        </p>
    </div>

    <div class="status-flow">

        <div class="status-step">
            <div class="status-step__icon status-step__icon--proses">
                1
            </div>
            <div class="status-step__content">
                <h4>Proses</h4>
                <p>
                    Pesanan berhasil dibuat dan sedang menunggu
                    pemeriksaan atau konfirmasi dari Front Office.
                </p>
            </div>
        </div>

        <div class="status-step">
            <div class="status-step__icon status-step__icon--konfirmasi">
                2
            </div>
            <div class="status-step__content">
                <h4>Dikonfirmasi</h4>
                <p>
                    Pesanan telah disetujui oleh Front Office.
                    Reservasi kamu sudah dikonfirmasi.
                </p>
            </div>
        </div>

        <div class="status-step">
            <div class="status-step__icon status-step__icon--checkin">
                3
            </div>
            <div class="status-step__content">
                <h4>Check In</h4>
                <p>
                    Kamu telah tiba di resort dan proses check-in
                    telah dilakukan oleh Front Office.
                </p>
            </div>
        </div>

        <div class="status-step">
            <div class="status-step__icon status-step__icon--checkout">
                4
            </div>
            <div class="status-step__content">
                <h4>Check Out</h4>
                <p>
                    Masa menginap telah selesai dan proses
                    check-out telah dilakukan.
                </p>
            </div>
        </div>

    </div>

    <p class="status-info__note">
        <strong>Catatan:</strong>
        Status pesanan akan diperbarui oleh Front Office
        sesuai dengan tahapan reservasi kamu.
    </p>
</div>

        <div class="riwayat-container">

            <div class="riwayat-carousel" id="riwayatCarousel">

                <button
                    type="button"
                    id="riwayatPrev"
                    class="carousel-arrow carousel-arrow--prev"
                    aria-label="Pesanan sebelumnya"
                    hidden
                >
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 5 8 12 15 19"></polyline></svg>
                </button>

                <div id="daftarRiwayat">

                    <p class="riwayat-info">
                        Memuat riwayat pesanan...
                    </p>

                </div>

                <button
                    type="button"
                    id="riwayatNext"
                    class="carousel-arrow carousel-arrow--next"
                    aria-label="Pesanan berikutnya"
                    hidden
                >
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 5 16 12 9 19"></polyline></svg>
                </button>

            </div>

            <div class="riwayat-pager" id="riwayatPager" hidden>
                <div class="riwayat-pager__dots" id="riwayatDots"></div>
                <div class="riwayat-pager__count" id="riwayatCount"></div>
            </div>


            <button
                type="button"
                id="btnTambahPesanan"
                class="riwayat-tambah"
                style="display:none;"
                aria-label="Buat pesanan baru"
                onclick="bukaFormReservasi()"
            >
                +
            </button>

        </div>

    </div>


    <!-- =====================================================
         FORMULIR RESERVASI
    ====================================================== -->

    <div
        id="formView"
        class="reservasi-view"
        style="display:none;"
    >

        <h1
            class="reservasi-title form-title"
            id="judulForm"
        >
            Formulir Reservasi
        </h1>


        <form
            id="formReservasi"
            class="form-reservasi"
        >

            <!-- DATA DIRI -->

            <div class="form-column">

                <h3 class="form-section-title">
                    Data Diri
                </h3>

                <label>
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    id="namaLengkap"
                    placeholder="Masukkan Nama Lengkap"
                    required
                >


                <label>
                    Nomor Telepon/WA
                </label>

                <input
                    type="text"
                    id="nomorTelepon"
                    placeholder="Masukkan Nomor Telepon/WA"
                    value="<?= htmlspecialchars($noHpLogin, ENT_QUOTES) ?>"
                    required
                >


                <label>
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    placeholder="Masukkan email"
                    value="<?= htmlspecialchars($emailLogin, ENT_QUOTES) ?>"
                    required
                >

            </div>


            <!-- DETAIL RESERVASI -->

            <div class="form-column">

                <h3 class="form-section-title">
                    Detail Reservasi
                </h3>


                <label>
                    Tipe Kamar
                </label>

                <select id="tipeKamar" required>
                    <option value="">Pilih Tipe Kamar</option>

                    <?php while ($t = mysqli_fetch_assoc($qTipe)) : ?>
                        <option
                            value="<?= (int)$t['id_tipekamar'] ?>"
                            data-harga-nbf="<?= (float)$t['harga_non_breakfast'] ?>"
                            data-harga-bf="<?= (float)$t['harga_breakfast'] ?>"
                        >
                            <?= htmlspecialchars($t['nama_tipe']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>


                <label>
                    Paket Kamar
                </label>

                <select id="paketKamar" required>
                    <option value="">Pilih Paket Kamar</option>
                    <option value="NBF">Room Only (NBF)</option>
                    <option value="BF">Room + Breakfast (BF)</option>
                </select>


                <label>
                    Jumlah Kamar
                </label>

                <div class="counter-input">

                    <span>
                        Jumlah Kamar
                    </span>

                    <button
                        type="button"
                        onclick="ubahJumlah('jumlahKamar', -1)"
                    >
                        −
                    </button>

                    <span id="jumlahKamar">
                        1
                    </span>

                    <button
                        type="button"
                        onclick="ubahJumlah('jumlahKamar', 1)"
                    >
                        +
                    </button>

                </div>


                <label>
                    Jumlah Tamu
                </label>


                <div class="counter-input">

                    <span>
                        Dewasa
                    </span>

                    <button
                        type="button"
                        onclick="ubahJumlah('dewasa', -1)"
                    >
                        −
                    </button>

                    <span id="dewasa">
                        2
                    </span>

                    <button
                        type="button"
                        onclick="ubahJumlah('dewasa', 1)"
                    >
                        +
                    </button>

                </div>


                <div class="counter-input">

                    <span>
                        Anak-anak
                    </span>

                    <button
                        type="button"
                        onclick="ubahJumlah('anak', -1)"
                    >
                        −
                    </button>

                    <span id="anak">
                        0
                    </span>

                    <button
                        type="button"
                        onclick="ubahJumlah('anak', 1)"
                    >
                        +
                    </button>

                </div>

            </div>


            <!-- CHECK IN / OUT -->

            <div class="form-column">

                <h3 class="form-section-title detail-title">
                    &nbsp;
                </h3>


                <label>
                    Check-In
                </label>

                <input
                    type="date"
                    id="checkIn"
                    min="<?= date('Y-m-d'); ?>"
                    required
                >


                <label>
                    Check-Out
                </label>

                <input
                    type="date"
                    id="checkOut"
                    min="<?= date('Y-m-d'); ?>"
                    required
                >


                <label>
                    Pembayaran
                </label>

                <select
                    id="pembayaran"
                    required
                >

                    <option value="Transfer">
                        Transfer
                    </option>

                    <option value="QRIS">
                        QRIS
                    </option>

                    <option value="Cash">
                        Cash
                    </option>

                </select>


                <button
                    type="submit"
                    class="btn-konfirmasi"
                >
                    KONFIRMASI
                </button>

            </div>


            <button
                type="button"
                class="btn-kembali btn-kembali-form"
                onclick="batalkanForm()"
            >
                ← KEMBALI
            </button>

        </form>

    </div>


    <!-- =====================================================
         KONFIRMASI PESANAN
    ====================================================== -->

    <div
        id="konfirmasiView"
        class="reservasi-view"
        style="display:none;"
    >

        <h1 class="reservasi-title form-title">
            Konfirmasi Pesanan
        </h1>


        <div class="konfirmasi-card">

            <h3 class="form-section-title">
                Ringkasan Pesanan
            </h3>


            <div class="ringkasan-grid">

                 <div class="ringkasan-label">
                    Tipe Kamar
                </div>

                <div id="konfirmasiKamar" class="ringkasan-value">
                    -
                </div>

                <div class="ringkasan-label">
                    Paket Kamar
                </div>

                <div id="konfirmasiPaket" class="ringkasan-value">
                    -
                </div>


                <div class="ringkasan-label">
                    Jumlah Kamar
                </div>

                <div
                    id="konfirmasiJumlahKamar"
                    class="ringkasan-value"
                >
                    -
                </div>


                <div class="ringkasan-label">
                    Jumlah Tamu
                </div>

                <div
                    id="konfirmasiTamu"
                    class="ringkasan-value"
                >
                    -
                </div>


                <div class="ringkasan-label">
                    Check-In
                </div>

                <div
                    id="konfirmasiCheckIn"
                    class="ringkasan-value"
                >
                    -
                </div>


                <div class="ringkasan-label">
                    Check-Out
                </div>

                <div
                    id="konfirmasiCheckOut"
                    class="ringkasan-value"
                >
                    -
                </div>


                <div class="ringkasan-label">
                    Lama Menginap
                </div>

                <div
                    id="konfirmasiMalam"
                    class="ringkasan-value"
                >
                    -
                </div>


                <div class="ringkasan-label">
                    Total Harga
                </div>

                <div
                    id="konfirmasiHarga"
                    class="ringkasan-value"
                >
                    Rp 0
                </div>


                <div class="ringkasan-label">
                    Metode Pembayaran
                </div>

                <div
                    id="konfirmasiPembayaran"
                    class="ringkasan-value"
                >
                    -
                </div>

            </div>


            <!-- REKENING -->

            <p
                class="rekening-info"
                id="rekeningInfo"
            >
                *Harap untuk segera melakukan pembayaran pada no rek<br>

                <strong>
                    179187398739838873
                </strong>

                sebesar

                <strong id="rekeningTotalHarga">
                    Rp 0
                </strong>.
            </p>


            <!-- QRIS -->

            <div
                class="qris-info"
                id="qrisInfo"
                style="display:none;"
            >

                <p class="rekening-info">
                    *Silakan scan kode QRIS di bawah ini untuk membayar
                    sebesar

                    <strong id="qrisTotalHarga">
                        Rp 0
                    </strong>,

                    lalu upload bukti pembayarannya.
                </p>

                <img
                    src="/ProyekTI1/Gambar/contohQRIS.jpg"
                    alt="Kode QRIS Bangka Bay Resort"
                    class="qris-img"
                >

            </div>


            <!-- UPLOAD BUKTI -->

            <div
                class="upload-row"
                id="uploadRow"
            >

                <label
                    class="upload-label"
                    id="labelUpload"
                >
                    Upload bukti pembayaran
                </label>


                <div class="upload-control">

                    <input
                        type="file"
                        id="buktiPembayaran"
                        accept="*/*"
                        hidden
                    >


                    <label
                        for="buktiPembayaran"
                        class="btn-upload"
                    >
                        ↑ &nbsp; PILIH BUKTI PEMBAYARAN
                    </label>


                    <p
                        id="namaBuktiPembayaran"
                        class="upload-status"
                    >
                        Belum ada bukti pembayaran yang dipilih.
                    </p>


                    <img
                        id="previewBuktiPembayaran"
                        class="upload-preview"
                        alt="Pratinjau bukti pembayaran"
                        hidden
                    >

                </div>

            </div>


            <!-- AKSI -->

            <div class="aksi-konfirmasi">

                <button
                    type="button"
                    class="btn-kembali"
                    onclick="tampilkanView('formView')"
                >
                    ← KEMBALI
                </button>


                <button
                    type="button"
                    class="btn-kirim"
                    onclick="kirimPesanan()"
                >
                    KIRIM
                </button>

            </div>

        </div>

    </div>


    <!-- =====================================================
         POP UP DETAIL PESANAN
    ====================================================== -->

    <div
        id="detailModal"
        class="modal-detail"
        style="display:none;"
        onclick="tutupDetail(event)"
    >

        <div
            class="modal-detail__box"
            role="dialog"
            aria-modal="true"
            aria-labelledby="dtJudul"
        >

            <button
                type="button"
                class="modal-detail__close"
                onclick="tutupDetail()"
                aria-label="Tutup"
            >
                ×
            </button>


            <h3
                id="dtJudul"
                class="form-section-title"
            >
                Detail Pesanan
            </h3>


            <p class="modal-detail__kode">

                Kode Reservasi:

                <strong id="dtKode">
                    -
                </strong>

            </p>


            <div
                class="ringkasan-grid"
                id="dtGrid"
            >

            </div>

            <div
                class="modal-detail__aksi"
                id="dtAksi"
            >
            </div>

        </div>

    </div>


    <!-- =====================================================
         POP UP UPLOAD ULANG BUKTI PEMBAYARAN
    ====================================================== -->

    <div
        id="uploadUlangModal"
        class="modal-detail"
        style="display:none;"
        onclick="tutupUploadUlang(event)"
    >

        <div
            class="modal-detail__box"
            role="dialog"
            aria-modal="true"
            aria-labelledby="uuJudul"
        >

            <button
                type="button"
                class="modal-detail__close"
                onclick="tutupUploadUlang()"
                aria-label="Tutup"
            >
                ×
            </button>


            <h3
                id="uuJudul"
                class="form-section-title"
            >
                Upload Ulang Bukti Pembayaran
            </h3>


            <p class="modal-detail__kode">

                Kode Reservasi:

                <strong id="uuKode">
                    -
                </strong>

            </p>


            <p class="rekening-info">
                *Bukti pembayaran sebelumnya ditolak oleh Front Office.
                Silakan unggah kembali bukti pembayaran yang benar.
            </p>


            <p
                class="rekening-info"
                id="uuRekening"
                style="display:none;"
            >
                Pembayaran ke no rek<br>

                <strong>
                    179187398739838873
                </strong>

                (total pesanan

                <strong id="uuTotal">
                    Rp 0
                </strong>).
            </p>


            <div
                id="uuQris"
                class="qris-info"
                style="display:none;"
            >

                <img
                    src="/ProyekTI1/Gambar/contohQRIS.jpg"
                    alt="Kode QRIS Bangka Bay Resort"
                    class="qris-img"
                >

            </div>


            <div class="upload-control">

                <input
                    type="file"
                    id="uuBukti"
                    accept="image/jpeg,image/png,image/webp"
                    hidden
                >


                <label
                    for="uuBukti"
                    class="btn-upload"
                >
                    ↑ &nbsp; PILIH BUKTI PEMBAYARAN
                </label>


                <p
                    id="uuNamaFile"
                    class="upload-status"
                >
                    Belum ada bukti pembayaran yang dipilih.
                </p>


                <img
                    id="uuPreview"
                    class="upload-preview"
                    alt="Pratinjau bukti pembayaran"
                    hidden
                >

            </div>


            <div class="modal-detail__aksi">

                <button
                    type="button"
                    id="uuKirim"
                    class="riwayat-btn"
                    onclick="kirimUploadUlang()"
                >
                    Kirim
                </button>


                <button
                    type="button"
                    class="btn-kembali"
                    onclick="tutupUploadUlang()"
                >
                    BATAL
                </button>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     PERBAIKAN MODAL DETAIL
========================================================= -->

<style>

.modal-detail {
    position: fixed !important;
    inset: 0 !important;

    width: 100% !important;
    height: 100% !important;

    display: none;

    align-items: flex-start !important;
    justify-content: center !important;

    padding: 30px 20px !important;

    box-sizing: border-box !important;

    overflow-y: auto !important;
    overflow-x: hidden !important;

    z-index: 99999 !important;

    background: rgba(0, 0, 0, 0.55);
}


.modal-detail__box {
    position: relative !important;

    width: min(850px, 100%) !important;

    max-height: calc(100vh - 60px) !important;

    margin: 0 auto 30px auto !important;

    overflow-y: auto !important;
    overflow-x: hidden !important;

    box-sizing: border-box !important;

    background: #ffffff;

    border-radius: 18px;

    padding: 30px;

    flex-shrink: 0;

    scrollbar-width: thin;
}


.modal-detail__box::-webkit-scrollbar {
    width: 7px;
}


.modal-detail__box::-webkit-scrollbar-thumb {
    background: #c99b55;
    border-radius: 10px;
}


.modal-detail__box::-webkit-scrollbar-track {
    background: #f1f1f1;
}


.modal-detail__close {
    position: sticky !important;

    top: 0;

    float: right;

    z-index: 5;

    width: 38px;
    height: 38px;

    border: none;

    border-radius: 50%;

    background: #f3f3f3;

    color: #555;

    font-size: 25px;

    line-height: 38px;

    text-align: center;

    cursor: pointer;
}


.modal-detail__close:hover {
    background: #e5e5e5;
}


.modal-detail__aksi {
    display: flex;

    flex-wrap: wrap;

    gap: 10px;

    margin-top: 25px;

    padding-top: 20px;

    border-top: 1px solid #eee;
}


.modal-detail__aksi button {
    min-height: 42px;

    cursor: pointer;
}


@media (max-width: 600px) {

    .modal-detail {
        padding: 15px !important;
    }


    .modal-detail__box {
        max-height: calc(100vh - 30px) !important;

        padding: 20px !important;

        border-radius: 14px;
    }


    .modal-detail__aksi {
        flex-direction: column;
    }


    .modal-detail__aksi button {
        width: 100%;
    }

}

</style>


<!-- =========================================================
     JAVASCRIPT RESERVASI
========================================================= -->

<script>

const API = "/ProyekTI1/pengunjungHotel/";

/* =========================================================
   VIEW
========================================================= */

function tampilkanView(nama) {

    [
        "riwayatView",
        "formView",
        "konfirmasiView"
    ].forEach(id => {

        const element = document.getElementById(id);

        if (element) {
            element.style.display =
                id === nama ? "block" : "none";
        }

    });


    const booking =
        document.getElementById("booking");

    if (booking) {

        booking.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });

    }

}


/* =========================================================
   FORM BARU
========================================================= */

function bukaFormReservasi() {

    resetFormReservasi();

    tampilkanView("formView");

}

/* =========================================================
   BATAL FORM
========================================================= */

function batalkanForm() {

    resetFormReservasi();

    tampilkanView("riwayatView");

}


/* =========================================================
   PEMBAYARAN
========================================================= */

function aturBuktiPembayaran() {
    const metode =
        document.getElementById("pembayaran").value;

    const transfer = metode === "Transfer";

    const qris = metode === "QRIS";

    document.getElementById("rekeningInfo").style.display =
        transfer ? "" : "none";

    const infoQris =
        document.getElementById("qrisInfo");

    if (infoQris) {
        infoQris.style.display =
            qris ? "" : "none";
    }

    document.getElementById("uploadRow").style.display =
        (transfer || qris) ? "" : "none";
}


/* =========================================================
   JUMLAH
========================================================= */

function ubahJumlah(id, perubahan) {

    const element =
        document.getElementById(id);


    let nilai =
        parseInt(element.textContent) + perubahan;


    if (id === "jumlahKamar" && nilai < 1) {
        nilai = 1;
    }


    if (id === "dewasa" && nilai < 1) {
        nilai = 1;
    }


    if (id === "anak" && nilai < 0) {
        nilai = 0;
    }


    element.textContent = nilai;

    perbaruiHarga();

}


/* =========================================================
   SUBMIT FORM
========================================================= */

document
    .getElementById("formReservasi")
    .addEventListener("submit", function(event) {

        event.preventDefault();

        if (!this.checkValidity()) {
            this.reportValidity();
            return;
        }


        const tipeKamar =
            document
                .getElementById("tipeKamar")
                .selectedOptions[0]
                .text;
        
        const paketKamar =
            document.getElementById("paketKamar");

        const namaPaket =
            paketKamar.value === "NBF"
                ? "Room Only (NBF)"
                : "Room + Breakfast (BF)";


        const jumlahKamar =
            document
                .getElementById("jumlahKamar")
                .textContent;


        const dewasa =
            document
                .getElementById("dewasa")
                .textContent;


        const anak =
            document
                .getElementById("anak")
                .textContent;


        const checkIn =
            document
                .getElementById("checkIn")
                .value;


        const checkOut =
            document
                .getElementById("checkOut")
                .value;


        const pembayaran =
            document
                .getElementById("pembayaran")
                .value;


        const hasilHarga =
            hitungTotalHarga();


        const tanggalHariIni = "<?= date('Y-m-d'); ?>";

        if (checkIn < tanggalHariIni) {

            popupAlert("Tanggal check-in tidak boleh menggunakan tanggal yang sudah lewat.");

            return;

        }


        if (checkOut <= checkIn) {

            popupAlert("Tanggal check-out harus minimal satu hari setelah check-in.");

            return;

        }


        if (hasilHarga.malam <= 0) {

            popupAlert("Tanggal check-out harus setelah tanggal check-in.");

            return;

        }


        document.getElementById("konfirmasiKamar").textContent =
            tipeKamar;
        
        document.getElementById("konfirmasiPaket").textContent =
            namaPaket;


        document.getElementById("konfirmasiJumlahKamar").textContent =
            jumlahKamar;


        document.getElementById("konfirmasiTamu").innerHTML =
            "Dewasa " +
            dewasa +
            "<br>Anak-anak " +
            anak;


        document.getElementById("konfirmasiCheckIn").textContent =
            formatTanggal(checkIn);


        document.getElementById("konfirmasiCheckOut").textContent =
            formatTanggal(checkOut);


        document.getElementById("konfirmasiPembayaran").textContent =
            pembayaran;


        perbaruiHarga();


        document.getElementById("formView").style.display =
            "none";


        document.getElementById("konfirmasiView").style.display =
            "block";

    });


/* =========================================================
   FORMAT TANGGAL
========================================================= */

function formatTanggal(tanggal) {

    if (!tanggal) {
        return "-";
    }


    const bagian =
        tanggal.split("-");


    if (bagian.length !== 3) {
        return tanggal;
    }


    return (
        bagian[2] +
        "/" +
        bagian[1] +
        "/" +
        bagian[0]
    );

}


/* =========================================================
   UPLOAD BUKTI
========================================================= */

const inputBukti =
    document.getElementById("buktiPembayaran");


inputBukti.addEventListener(
    "change",
    function() {

        const file =
            this.files[0];


        const namaFile =
            document.getElementById(
                "namaBuktiPembayaran"
            );


        const preview =
            document.getElementById(
                "previewBuktiPembayaran"
            );


        if (!file) {

            namaFile.textContent =
                "Belum ada bukti pembayaran yang dipilih.";

            preview.hidden = true;

            preview.removeAttribute("src");

            return;

        }


        const formatDiizinkan = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];


        if (!formatDiizinkan.includes(file.type)) {

            popupAlert("Pilih bukti pembayaran berformat JPG, PNG, atau WebP.");

            this.value = "";

            namaFile.textContent =
                "Belum ada bukti pembayaran yang dipilih.";

            preview.hidden = true;

            return;

        }


        if (file.size > 5 * 1024 * 1024) {

            popupAlert("Ukuran file maksimal 5 MB.");

            this.value = "";

            namaFile.textContent =
                "Belum ada bukti pembayaran yang dipilih.";

            preview.hidden = true;

            return;

        }


        namaFile.textContent =
            "File dipilih: " +
            file.name;


        preview.src =
            URL.createObjectURL(file);


        preview.hidden = false;
    }
);

/* =========================================================
   HITUNG HARGA
========================================================= */

function hitungTotalHarga() {

    const jumlahKamar =
        Number(document.getElementById("jumlahKamar").textContent);

    const checkIn =
        document.getElementById("checkIn").value;

    const checkOut =
        document.getElementById("checkOut").value;

    const paket =
        document.getElementById("paketKamar").value;

    const pilihan =
        document.getElementById("tipeKamar").selectedOptions[0];

    if (
        !checkIn ||
        !checkOut ||
        !paket ||
        !pilihan ||
        !pilihan.value
    ) {
        return {
            malam: 0,
            total: 0
        };
    }

    const tanggalMasuk =
        new Date(checkIn + "T00:00:00");

    const tanggalKeluar =
        new Date(checkOut + "T00:00:00");

    const malam =
        (tanggalKeluar - tanggalMasuk) /
        (1000 * 60 * 60 * 24);

    if (malam <= 0) {
        return {
            malam: 0,
            total: 0
        };
    }

    const hargaPerMalam =
        paket === "NBF"
            ? Number(pilihan.dataset.hargaNbf)
            : Number(pilihan.dataset.hargaBf);

    const total =
        hargaPerMalam * jumlahKamar * malam;

    return {
        malam,
        total
    };
}


/* =========================================================
   RUPIAH
========================================================= */

function formatRupiah(nilai) {

    return (
        "Rp " +
        Number(nilai || 0)
            .toLocaleString("id-ID")
    );

}


/* =========================================================
   UPDATE HARGA
========================================================= */

function perbaruiHarga() {

    const hasil =
        hitungTotalHarga();


    const elemenMalam =
        document.getElementById(
            "konfirmasiMalam"
        );


    const elemenHarga =
        document.getElementById(
            "konfirmasiHarga"
        );


    const rekeningHarga =
        document.getElementById(
            "rekeningTotalHarga"
        );


    const yangDibayar = hasil.total;


    if (elemenMalam) {

        elemenMalam.textContent =
            hasil.malam > 0
                ? hasil.malam + " malam"
                : "-";

    }


    if (elemenHarga) {

        elemenHarga.textContent =
            formatRupiah(
                hasil.total
            );

    }


    if (rekeningHarga) {

        rekeningHarga.textContent =
            formatRupiah(
                yangDibayar
            );

    }


    const qrisHarga =
        document.getElementById(
            "qrisTotalHarga"
        );


    if (qrisHarga) {

        qrisHarga.textContent =
            formatRupiah(
                yangDibayar
            );

    }


    aturBuktiPembayaran();
}


/* =========================================================
   JSON
========================================================= */

async function bacaJson(response) { 

    const teks =
        await response.text();


    try {

        return JSON.parse(teks);

    } catch (e) {

        console.error(
            "Respons server bukan JSON:",
            teks
        );


        throw new Error(
            "Respons server tidak valid. Cek error PHP di console."
        );

    }
}


/* =========================================================
   KIRIM PESANAN
========================================================= */

async function kirimPesanan() { //node satu

    const form =
        document.getElementById(
            "formReservasi"
        );


    const bukti =
        document.getElementById(
            "buktiPembayaran"
        );


    const metode =
        document.getElementById(
            "pembayaran"
        ).value;


    const hasilHarga =
        hitungTotalHarga();

    if (!form.checkValidity()) { //node dua

        form.reportValidity(); //tiga

        return;

    }


    if ( //node empat
        (metode === "Transfer" || metode === "QRIS") &&
        (
            !bukti.files ||
            bukti.files.length === 0
        )
    ) {

        popupAlert("Silakan upload bukti pembayaran terlebih dahulu.");

        return; //lima

    }

    if ( //enam
        hasilHarga.malam <= 0 ||
        hasilHarga.total <= 0
    ) {

        popupAlert("Periksa kembali tanggal menginap dan harga kamar.");

        return; //tujuh

    }


    const data = //delapan
        new FormData();


    data.append(
        "nama",
        document.getElementById(
            "namaLengkap"
        ).value
    );


    data.append(
        "telepon",
        document.getElementById(
            "nomorTelepon"
        ).value
    );


    data.append(
        "email",
        document.getElementById(
            "email"
        ).value
    );


    data.append(
        "tipe_kamar",
        document.getElementById(
            "tipeKamar"
        ).value
    );

    data.append(
    "paket_kamar",
    document.getElementById("paketKamar").value
    );


    data.append(
        "jumlah_kamar",
        document.getElementById(
            "jumlahKamar"
        ).textContent
    );


    data.append(
        "dewasa",
        document.getElementById(
            "dewasa"
        ).textContent
    );


    data.append(
        "anak",
        document.getElementById(
            "anak"
        ).textContent
    );


    data.append(
        "check_in",
        document.getElementById(
            "checkIn"
        ).value
    );


    data.append(
        "check_out",
        document.getElementById(
            "checkOut"
        ).value
    );


    data.append(
        "metode_byr",
        metode
    );

    if ( //sembilan
        (metode === "Transfer" || metode === "QRIS") && bukti.files.length > 0
    ) {

        data.append( //sepuluh
            "bukti",
            bukti.files[0]
        );

    }

    const tombolKirim = //seebelas
        document.querySelector(
            ".btn-kirim"
        );


    tombolKirim.disabled = true;


    try { //duabelas

        const response =
            await fetch(
                API +
                (
                    "simpan_pesanan.php"
                ),
                {
                    method: "POST",
                    body: data,
                    credentials: "same-origin"
                }
            );


        const hasil =
            await bacaJson(response);


        if (!hasil.berhasil) { //tigabelas

            popupAlert(hasil.pesan || //empat belas
                "Pesanan gagal disimpan.");


            if (hasil.konflik) { //lima belas

                resetFormReservasi(); //enambelas

                tampilkanView(
                    "riwayatView"
                );

                await tampilkanRiwayat();

            }


            return; //tujuh belas

        }

        resetFormReservasi(); //delpan belas


        document.getElementById(
            "konfirmasiView"
        ).style.display = "none";


        document.getElementById(
            "formView"
        ).style.display = "none";


        document.getElementById(
            "riwayatView"
        ).style.display = "block";


        await tampilkanRiwayat();


        document.getElementById(
            "booking"
        ).scrollIntoView({
            behavior: "smooth"
        });


    } catch (error) { //19

        console.error(error);


        popupAlert(error.message ||
            "Tidak dapat menyimpan pesanan. Pastikan server XAMPP aktif.");


    } finally { //20

        tombolKirim.disabled = false;

    }

} //21


/* =========================================================
   RESET FORM
========================================================= */

function resetFormReservasi() {

    document.getElementById(
        "judulForm"
    ).textContent =
        "Formulir Reservasi";


    document.getElementById(
        "pembayaran"
    ).disabled = false;


    document.getElementById(
        "labelUpload"
    ).textContent =
        "Upload bukti pembayaran";

    document.getElementById(
        "formReservasi"
    ).reset();


    document.getElementById(
        "buktiPembayaran"
    ).value = "";


    document.getElementById(
        "namaBuktiPembayaran"
    ).textContent =
        "Belum ada bukti pembayaran yang dipilih.";


    document.getElementById(
        "previewBuktiPembayaran"
    ).hidden = true;


    document.getElementById(
        "jumlahKamar"
    ).textContent = "1";


    document.getElementById(
        "dewasa"
    ).textContent = "2";


    document.getElementById(
        "anak"
    ).textContent = "0";


    aturBuktiPembayaran();

}


/* =========================================================
   RIWAYAT
========================================================= */

const kataAngka = [
    "Nol",
    "Satu",
    "Dua",
    "Tiga",
    "Empat",
    "Lima",
    "Enam",
    "Tujuh",
    "Delapan",
    "Sembilan",
    "Sepuluh"
];


function teksJumlahKamar(jumlah) {

    const n =
        Number(jumlah) || 0;


    return kataAngka[n]
        ? n + " (" + kataAngka[n] + ")"
        : String(n);

}


function buatBaris(teks, kelas) {

    const el =
        document.createElement("div");


    el.className = kelas;


    el.textContent = teks;


    return el;

}


/* Helper tampilan kartu riwayat (hanya visual) */

function buatBarisInfo(label, isi) {

    const baris =
        document.createElement("div");

    baris.className =
        "riwayat-card__row";

    const teksLabel =
        document.createElement("span");

    teksLabel.className =
        "riwayat-card__label";

    teksLabel.textContent = label;

    const nilai =
        document.createElement("span");

    nilai.className =
        "riwayat-card__value";

    if (typeof isi === "string") {
        nilai.textContent = isi;
    } else {
        nilai.appendChild(isi);
    }

    baris.append(teksLabel, nilai);

    return baris;

}


function jenisStatusKartu(statusNormal) {

    if (
        statusNormal.indexOf("tolak") !== -1 ||
        statusNormal.indexOf("batal") !== -1
    ) {
        return "bad";
    }

    if (statusNormal === "dikonfirmasi") {
        return "ok";
    }

    if (statusNormal === "check in") {
        return "info";
    }

    if (
        statusNormal === "check out" ||
        statusNormal === "selesai"
    ) {
        return "done";
    }

    return "proses";

}


/* =========================================================
   CEK STATUS
========================================================= */

function pesananMasihAktif(p) {

    const status =
        (
            p.status_pemesanan ||
            "Proses"
        )
        .trim()
        .toLowerCase();


    const checkin =
        (
            p.status_checkin ||
            "Belum Check In"
        )
        .trim()
        .toLowerCase()
        .replace(/[-_]/g, " ");


    return (
        (
            status === "proses" ||
            status === "dikonfirmasi"
        ) &&
        checkin === "belum check in"
    );

}

/* Pembayaran ditolak FO -> pengunjung boleh upload ulang bukti */

function pembayaranBisaDiunggahUlang(p) {

    const statusBayar =
        String(
            p.status_bayar || ""
        )
        .trim()
        .toLowerCase();


    return (
        statusBayar === "ditolak" &&
        (
            p.metode_byr === "Transfer" ||
            p.metode_byr === "QRIS"
        ) &&
        pesananMasihAktif(p)
    );

}


/* =========================================================
   DETAIL PESANAN
========================================================= */

function bukaDetail(p) {

    const modal =
        document.getElementById(
            "detailModal"
        );


    const grid =
        document.getElementById(
            "dtGrid"
        );


    const aksi =
        document.getElementById(
            "dtAksi"
        );


    const kodeReservasi = String(
        p.kode_reservasi || ""
    ).trim();

    const idReservasi = Number(
        p.id_reservasi || 0
    );

    document.getElementById("dtKode").textContent =
        kodeReservasi !== ""
            ? kodeReservasi
            : (
                idReservasi > 0
                    ? "BBR-" + String(idReservasi).padStart(6, "0")
                    : "-"
            );


    const baris = [

    [
        "Nama Pemesan",
        p.nama
    ],

    [
        "No. HP",
        p.noHP
    ],

    [
        "Email",
        p.email
    ],

    [
        "Tipe Kamar",
        p.nama_kamar || p.nama_tipe
    ],

    [
    "Paket Kamar",
    p.paket_kamar === "NBF"
        ? "Room Only (NBF)"
        : p.paket_kamar === "BF"
            ? "Room + Breakfast (BF)"
            : "-"
    ],

    [
        "Nomor Kamar",
        p.nomor_kamar || "Belum ditentukan"
    ],

    [
        "Jumlah Kamar",
        teksJumlahKamar(p.jml_kamar)
    ],

    [
        "Jumlah Tamu",
        "Dewasa " +
        (p.jml_dewasa || 0) +
        ", Anak-anak " +
        (p.jml_anak || 0)
    ],

    [
        "Check-In",
        formatTanggal(p.check_in)
    ],

    [
        "Check-Out",
        formatTanggal(p.check_out)
    ],

    [
        "Lama Menginap",
        (Number(p.malam) || 0) + " malam"
    ],

    [
        "Total Harga",
        formatRupiah(
            Number(p.total_harga) || 0
        )
    ],

    [
        "Metode Pembayaran",
        p.metode_byr
    ],

    [
        "Status Pembayaran",
        p.status_bayar
    ],

    [
        "Status Pemesanan",
        p.status_pemesanan
    ]

];


    grid.innerHTML = "";


    baris.forEach(
        ([label, nilai]) => {

            grid.append(

                buatBaris(
                    label,
                    "ringkasan-label"
                ),

                buatBaris(
                    String(
                        nilai ?? "-"
                    ) || "-",
                    "ringkasan-value"
                )

            );

        }
    );


    aksi.innerHTML = "";


    const statusPemesanan =
        (
            p.status_pemesanan ||
            ""
        )
        .trim()
        .toLowerCase();


    /* =====================================================
       KARTU DIGITAL
    ====================================================== */

    const statusCheckin = (p.status_checkin || "")
    .trim()
    .toLowerCase();

    if (
        statusPemesanan === "dikonfirmasi" ||
        statusCheckin === "sudah check in" ||
        statusCheckin === "sudah check out"
    ) {

        const tombolKartu =
            document.createElement(
                "button"
            );


        tombolKartu.type = "button";


        tombolKartu.className =
            "riwayat-btn";


        tombolKartu.textContent =
            "Kartu Digital";


        tombolKartu.onclick = function(e) {

            e.preventDefault();

            e.stopPropagation();


            window.location.href =
                API +
                "kartuReservasi.php?id=" +
                encodeURIComponent(
                    p.id_reservasi
                );

        };


        aksi.appendChild(
            tombolKartu
        );

    }


    /* =====================================================
       UPLOAD ULANG BUKTI (PEMBAYARAN DITOLAK)
    ====================================================== */

    if (
        pembayaranBisaDiunggahUlang(p)
    ) {

        const tombolUlang =
            document.createElement(
                "button"
            );


        tombolUlang.type = "button";


        tombolUlang.className =
            "riwayat-btn";


        tombolUlang.textContent =
            "Upload Ulang Bukti";


        tombolUlang.onclick =
            function(e) {

                e.preventDefault();

                e.stopPropagation();


                tutupDetail();

                bukaUploadUlang(p);

            };


        aksi.appendChild(
            tombolUlang
        );

    }

    /* =====================================================
       TUTUP
    ====================================================== */

    const tombolTutup =
        document.createElement(
            "button"
        );


    tombolTutup.type = "button";


    tombolTutup.className =
        "btn-kembali";


    tombolTutup.textContent =
        "TUTUP";


    tombolTutup.onclick =
        function(e) {

            e.preventDefault();

            e.stopPropagation();

            tutupDetail();

        };


    aksi.appendChild(
        tombolTutup
    );


    /* =====================================================
       TAMPILKAN MODAL
    ====================================================== */

    modal.style.display =
        "flex";


    /*
     * JANGAN mengunci body.
     *
     * Sebelumnya ada:
     *
     * document.body.style.overflow = "hidden";
     *
     * Ini yang membuat halaman tidak bisa scroll.
     */

    document.body.classList.add(
        "detail-modal-open"
    );


    /*
     * Scroll isi modal ke atas
     * setiap kali detail dibuka.
     */

    const modalBox =
        modal.querySelector(
            ".modal-detail__box"
        );


    if (modalBox) {
        modalBox.scrollTop = 0;
    }

}


/* =========================================================
   TUTUP DETAIL
========================================================= */

function tutupDetail(e) {

    const modal =
        document.getElementById(
            "detailModal"
        );


    /*
     * Jika klik berasal dari area gelap,
     * hanya tutup apabila target-nya
     * benar-benar background modal.
     */

    if (
        e &&
        e.target !== modal
    ) {

        return;

    }


    modal.style.display =
        "none";


    /*
     * Body tidak pernah dikunci,
     * jadi cukup hapus class tambahan.
     */

    document.body.classList.remove(
        "detail-modal-open"
    );

}


/* =========================================================
   ESCAPE
========================================================= */

document.addEventListener(
    "keydown",
    function(e) {

        if (
            e.key === "Escape"
        ) {

            const modal =
                document.getElementById(
                    "detailModal"
                );


            if (
                modal &&
                modal.style.display === "flex"
            ) {

                tutupDetail();

            }

        }

    }
);


/* =========================================================
   UPLOAD ULANG BUKTI PEMBAYARAN (SETELAH DITOLAK FO)
========================================================= */

let dataUploadUlang = null;


function setelUploadUlangKosong() {

    document.getElementById("uuBukti").value = "";

    document.getElementById("uuNamaFile").textContent =
        "Belum ada bukti pembayaran yang dipilih.";

    const preview =
        document.getElementById("uuPreview");

    preview.hidden = true;

    preview.removeAttribute("src");

}


function bukaUploadUlang(p) {

    dataUploadUlang = p;


    const kode = String(
        p.kode_reservasi || ""
    ).trim();

    const idReservasi = Number(
        p.id_reservasi || 0
    );


    document.getElementById("uuKode").textContent =
        kode !== ""
            ? kode
            : (
                idReservasi > 0
                    ? "BBR-" + String(idReservasi).padStart(6, "0")
                    : "-"
            );


    document.getElementById("uuTotal").textContent =
        formatRupiah(
            Number(p.total_harga) || 0
        );


    document.getElementById("uuRekening").style.display =
        p.metode_byr === "Transfer" ? "" : "none";


    document.getElementById("uuQris").style.display =
        p.metode_byr === "QRIS" ? "" : "none";


    setelUploadUlangKosong();


    document.getElementById("uploadUlangModal").style.display =
        "flex";


    const kotak =
        document.querySelector(
            "#uploadUlangModal .modal-detail__box"
        );

    if (kotak) {
        kotak.scrollTop = 0;
    }

}


function tutupUploadUlang(e) {

    const modal =
        document.getElementById(
            "uploadUlangModal"
        );


    if (
        e &&
        e.target !== modal
    ) {

        return;

    }


    modal.style.display = "none";

    dataUploadUlang = null;

}


document
    .getElementById("uuBukti")
    .addEventListener(
        "change",
        function() {

            const file =
                this.files[0];

            const namaFile =
                document.getElementById("uuNamaFile");

            const preview =
                document.getElementById("uuPreview");


            if (!file) {

                setelUploadUlangKosong();

                return;

            }


            const formatDiizinkan = [
                "image/jpeg",
                "image/png",
                "image/webp"
            ];


            if (!formatDiizinkan.includes(file.type)) {

                popupAlert("Pilih bukti pembayaran berformat JPG, PNG, atau WebP.");

                setelUploadUlangKosong();

                return;

            }


            if (file.size > 5 * 1024 * 1024) {

                popupAlert("Ukuran file maksimal 5 MB.");

                setelUploadUlangKosong();

                return;

            }


            namaFile.textContent =
                "File dipilih: " +
                file.name;

            preview.src =
                URL.createObjectURL(file);

            preview.hidden = false;

        }
    );


async function kirimUploadUlang() {

    if (!dataUploadUlang) {
        return;
    }


    const input =
        document.getElementById("uuBukti");


    if (
        !input.files ||
        input.files.length === 0
    ) {

        popupAlert("Silakan upload bukti pembayaran terlebih dahulu.");

        return;

    }


    const data =
        new FormData();

    data.append(
        "id_reservasi",
        dataUploadUlang.id_reservasi
    );

    data.append(
        "bukti",
        input.files[0]
    );


    const tombol =
        document.getElementById("uuKirim");

    tombol.disabled = true;


    try {

        const response =
            await fetch(
                API +
                "upload_ulang_bukti.php",
                {
                    method: "POST",
                    body: data,
                    credentials: "same-origin"
                }
            );


        const hasil =
            await bacaJson(response);


        popupAlert(hasil.pesan ||
            (
                hasil.berhasil
                    ? "Bukti pembayaran berhasil diunggah ulang."
                    : "Gagal mengunggah bukti pembayaran."
            ));


        if (hasil.berhasil) {

            tutupUploadUlang();

            await tampilkanRiwayat();

        }


    } catch (error) {

        console.error(error);

        popupAlert(error.message ||
            "Tidak dapat mengunggah bukti. Pastikan server XAMPP aktif.");

    } finally {

        tombol.disabled = false;

    }

}


document.addEventListener(
    "keydown",
    function(e) {

        if (e.key !== "Escape") {
            return;
        }

        const modal =
            document.getElementById(
                "uploadUlangModal"
            );

        if (
            modal &&
            modal.style.display === "flex"
        ) {

            tutupUploadUlang();

        }

    }
);


/* =========================================================
   KARTU RIWAYAT
========================================================= */

function buatKartuPesanan(pesanan) {

    const statusBayarNormal = String(
        pesanan.status_bayar || ""
    ).trim().toLowerCase();

    const statusCheckinNormal = String(
        pesanan.status_checkin || ""
    ).trim().toLowerCase();

    let status = String(
        pesanan.status_pemesanan || "Proses"
    );

    // Prioritas tampilan status pada kartu
    if (statusBayarNormal === "ditolak") {
        status = "Pembayaran Ditolak";
    } else if (statusCheckinNormal === "sudah check in") {
        status = "Check In";
    } else if (statusCheckinNormal === "sudah check out") {
        status = "Check Out";
    }

    const statusNormal = status.trim().toLowerCase();

    const kartu =
        document.createElement(
            "div"
        );


    kartu.className =
        "riwayat-card";


    kartu.style.cursor =
        "pointer";


    kartu.title =
        "Klik untuk melihat detail pesanan";


    const info =
        document.createElement(
            "div"
        );


    info.className =
        "riwayat-card__info";


    const jenisStatus =
        jenisStatusKartu(
            statusNormal
        );


    kartu.classList.add(
        "riwayat-card--" +
        jenisStatus
    );


    const lencanaStatus =
        buatBaris(
            status,
            "riwayat-badge riwayat-badge--" +
            jenisStatus
        );


    info.append(

        buatBaris(
            "Pesanan Kamar " +
            (
                pesanan.nama_kamar ||
                "-"
            ),
            "riwayat-card__title"
        ),


        buatBarisInfo(
            "Total Harga",
            formatRupiah(
                Number(
                    pesanan.total_harga
                ) || 0
            )
        ),


        buatBarisInfo(
            "Status",
            lencanaStatus
        )

    );


    kartu.appendChild(
        info
    );


    kartu.addEventListener(
        "click",
        function() {

            bukaDetail(
                pesanan
            );

        }
    );


    /* =====================================================
       AREA TOMBOL
    ====================================================== */

    const aksi =
        document.createElement(
            "div"
        );


    aksi.className =
        "riwayat-card__actions";


    aksi.addEventListener(
        "click",
        function(e) {

            e.stopPropagation();

        }
    );


    /* =====================================================
       KARTU DIGITAL
    ====================================================== */

    if (
        statusNormal === "dikonfirmasi" ||
        statusNormal === "check in" ||
        statusNormal === "check out"
    ) {

        const tombolKartu =
            document.createElement(
                "button"
            );


        tombolKartu.type =
            "button";


        tombolKartu.className =
            "riwayat-btn";


        tombolKartu.textContent =
            "Kartu Digital";


        tombolKartu.onclick =
            function(e) {

                e.preventDefault();

                e.stopPropagation();


                window.location.href =
                    API +
                    "kartuReservasi.php?id=" +
                    encodeURIComponent(
                        pesanan.id_reservasi
                    );

            };


        aksi.appendChild(
            tombolKartu
        );

    }


    /* =====================================================
       UPLOAD ULANG BUKTI (PEMBAYARAN DITOLAK)
    ====================================================== */

    if (
        pembayaranBisaDiunggahUlang(pesanan)
    ) {

        const tombolUlang =
            document.createElement(
                "button"
            );


        tombolUlang.type =
            "button";


        tombolUlang.className =
            "riwayat-btn";


        tombolUlang.textContent =
            "Upload Ulang Bukti";


        tombolUlang.onclick =
            function(e) {

                e.preventDefault();

                e.stopPropagation();


                bukaUploadUlang(
                    pesanan
                );

            };


        aksi.appendChild(
            tombolUlang
        );

    }

    if (
        aksi.children.length > 0
    ) {

        kartu.appendChild(
            aksi
        );

    }

    return kartu;
}

/* =========================================================
   TAMPILKAN RIWAYAT
========================================================= */

async function tampilkanRiwayat() {

    const wadah =
        document.getElementById(
            "daftarRiwayat"
        );


    const tombolTambah =
        document.getElementById(
            "btnTambahPesanan"
        );


    try {

        const response =
            await fetch(
                API +
                "ambil_riwayat.php",
                {
                    credentials:
                        "same-origin"
                }
            );


        const hasil =
            await bacaJson(
                response
            );


        if (
            !hasil.berhasil
        ) {

            wadah.innerHTML = "";

            wadah.appendChild(
                buatBaris(
                    hasil.pesan ||
                    "Gagal memuat riwayat.",
                    "riwayat-info"
                )
            );


            tombolTambah.style.display =
                "none";


            return;

        }


        if (
            hasil.login === false
        ) {

            wadah.innerHTML =
                '<p class="riwayat-info">' +
                'Silakan <a href="/ProyekTI1/login.php">login</a> ' +
                'untuk membuat dan melihat riwayat pesanan.' +
                '</p>';


            tombolTambah.style.display =
                "none";


            return;

        }


        const daftar =
            hasil.data || [];


        const wadahLuar =
            document.querySelector(
                "#riwayatView .riwayat-container"
            );


        wadah.innerHTML = "";


        if (
            daftar.length === 0
        ) {

            wadah.innerHTML =
                '<div class="riwayat-empty">' +
                '<p>Anda belum melakukan pemesanan</p>' +
                '</div>';


            wadahLuar.classList.remove(
                "riwayat-container--ada"
            );


            tombolTambah.className =
                "btn-plus";


        } else {

            daftar.forEach(
                function(p) {

                    wadah.appendChild(
                        buatKartuPesanan(p)
                    );

                }
            );


            wadahLuar.classList.add(
                "riwayat-container--ada"
            );


            tombolTambah.className =
                "riwayat-tambah";

        }


        tombolTambah.style.display =
            "";


    } catch (error) {

        console.error(
            "Gagal memuat riwayat:",
            error
        );


        wadah.innerHTML = "";


        wadah.appendChild(
            buatBaris(
                "Riwayat pesanan gagal dimuat. Silakan coba lagi.",
                "riwayat-info"
            )
        );


        tombolTambah.style.display =
            "none";

    }

}

/* =========================================================
   INITIAL
========================================================= */

document.addEventListener(
    "DOMContentLoaded",
    function() {

        aturBuktiPembayaran();

        tampilkanRiwayat();

    }
);


/* =========================================================
   EVENT PEMBAYARAN
========================================================= */

document
    .getElementById("pembayaran")
    .addEventListener(
        "change",
        aturBuktiPembayaran
    );


/* =========================================================
   EVENT HITUNG HARGA
========================================================= */

document
    .getElementById("tipeKamar")
    .addEventListener(
        "change",
        perbaruiHarga
    );


document
    .getElementById("checkIn")
    .addEventListener(
        "change",
        perbaruiHarga
    );


document
    .getElementById("checkOut")
    .addEventListener(
        "change",
        perbaruiHarga
    );

document
    .getElementById("paketKamar")
    .addEventListener(
        "change",
        perbaruiHarga
    );

/* =========================================================
   BATAS TANGGAL CHECK-IN DAN CHECK-OUT
========================================================= */

const tanggalHariIniPengunjung = "<?= date('Y-m-d'); ?>";

const inputCheckInPengunjung =
    document.getElementById("checkIn");

const inputCheckOutPengunjung =
    document.getElementById("checkOut");


// Batas minimum Check-In
inputCheckInPengunjung.min =
    tanggalHariIniPengunjung;


// Batas awal Check-Out
inputCheckOutPengunjung.min =
    tanggalHariIniPengunjung;


// Check-Out harus minimal satu hari setelah Check-In
inputCheckInPengunjung.addEventListener(
    "change",
    function() {

        if (!this.value) {

            inputCheckOutPengunjung.min =
                tanggalHariIniPengunjung;

            return;

        }

        const tanggalMinimum = new Date(
            this.value + "T00:00:00"
        );

        tanggalMinimum.setDate(
            tanggalMinimum.getDate() + 1
        );

        const tahun = tanggalMinimum.getFullYear();

        const bulan = String(
            tanggalMinimum.getMonth() + 1
        ).padStart(2, "0");

        const hari = String(
            tanggalMinimum.getDate()
        ).padStart(2, "0");

        const minimumCheckOut =
            tahun + "-" + bulan + "-" + hari;


        inputCheckOutPengunjung.min =
            minimumCheckOut;


        // Hapus Check-Out jika tanggalnya tidak memenuhi batas
        if (
            inputCheckOutPengunjung.value &&
            inputCheckOutPengunjung.value < minimumCheckOut
        ) {

            inputCheckOutPengunjung.value = "";

            perbaruiHarga();

        }

    }
);

/* =========================================================
   RELOAD RIWAYAT
========================================================= */

document.addEventListener(
    "visibilitychange",
    function() {

        if (
            !document.hidden) 
        {
            tampilkanRiwayat();
        }

    }
);

</script>


<script>
/* =========================================================
   CAROUSEL RIWAYAT (navigasi tampilan saja)
========================================================= */

(function () {

    const trek =
        document.getElementById("daftarRiwayat");

    const tombolPrev =
        document.getElementById("riwayatPrev");

    const tombolNext =
        document.getElementById("riwayatNext");

    const pager =
        document.getElementById("riwayatPager");

    const wadahDots =
        document.getElementById("riwayatDots");

    const teksHitung =
        document.getElementById("riwayatCount");

    if (
        !trek || !tombolPrev || !tombolNext ||
        !pager || !wadahDots || !teksHitung
    ) {
        return;
    }

    const MAKS_DOT = 8;

    let jumlahTerakhir = -1;

    function daftarKartu() {
        return Array.prototype.slice.call(
            trek.querySelectorAll(".riwayat-card")
        );
    }

    function indeksAktif(kartu) {

        let terdekat = 0;
        let jarak = Infinity;

        kartu.forEach(function (el, i) {

            const d = Math.abs(
                el.offsetLeft - trek.offsetLeft - trek.scrollLeft
            );

            if (d < jarak) {
                jarak = d;
                terdekat = i;
            }

        });

        return terdekat;

    }

    function pergiKe(i) {

        const kartu = daftarKartu();

        if (!kartu.length) {
            return;
        }

        const tujuan = Math.max(
            0,
            Math.min(kartu.length - 1, i)
        );

        trek.scrollTo({
            left: kartu[tujuan].offsetLeft - trek.offsetLeft,
            behavior: "smooth"
        });

    }

    function bangunDots(jumlah) {

        wadahDots.innerHTML = "";

        if (jumlah > MAKS_DOT) {
            wadahDots.style.display = "none";
            return;
        }

        wadahDots.style.display = "";

        for (let i = 0; i < jumlah; i++) {

            const dot =
                document.createElement("button");

            dot.type = "button";

            dot.className =
                "riwayat-pager__dot";

            dot.setAttribute(
                "aria-label",
                "Pesanan ke-" + (i + 1)
            );

            dot.addEventListener(
                "click",
                function () {
                    pergiKe(i);
                }
            );

            wadahDots.appendChild(dot);

        }

    }

    function perbarui() {

        const kartu = daftarKartu();

        const jumlah = kartu.length;

        if (jumlah !== jumlahTerakhir) {
            bangunDots(jumlah);
            jumlahTerakhir = jumlah;
        }

        const banyak = jumlah > 1;

        tombolPrev.hidden = !banyak;
        tombolNext.hidden = !banyak;
        pager.hidden = !banyak;

        if (!banyak) {
            return;
        }

        const aktif = indeksAktif(kartu);

        tombolPrev.disabled = aktif <= 0;

        tombolNext.disabled = aktif >= jumlah - 1;

        teksHitung.textContent =
            (aktif + 1) + " / " + jumlah;

        Array.prototype.forEach.call(
            wadahDots.children,
            function (dot, i) {
                dot.classList.toggle(
                    "is-active",
                    i === aktif
                );
            }
        );

    }

    tombolPrev.addEventListener(
        "click",
        function () {
            pergiKe(indeksAktif(daftarKartu()) - 1);
        }
    );

    tombolNext.addEventListener(
        "click",
        function () {
            pergiKe(indeksAktif(daftarKartu()) + 1);
        }
    );

    let menunggu = false;

    trek.addEventListener(
        "scroll",
        function () {

            if (menunggu) {
                return;
            }

            menunggu = true;

            window.requestAnimationFrame(function () {
                menunggu = false;
                perbarui();
            });

        },
        { passive: true }
    );

    window.addEventListener("resize", perbarui);

    new MutationObserver(perbarui).observe(
        trek,
        { childList: true }
    );

    perbarui();

})();
</script>