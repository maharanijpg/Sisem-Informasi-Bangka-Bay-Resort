<?php

require_once __DIR__ . '/../config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| KARTU RESERVASI DIGITAL
|--------------------------------------------------------------------------
| Kartu ini hanya dapat ditampilkan untuk reservasi yang sudah
| dikonfirmasi oleh Front Office.
|
| Alur:
| Reservasi dibuat
| → status_pemesanan = Proses
| → FO melakukan konfirmasi
| → status_pemesanan = Dikonfirmasi
| → tombol kartu digital muncul
| → pengunjung dapat membuka kartu reservasi
|--------------------------------------------------------------------------
*/


// =====================================================
// CEK LOGIN
// =====================================================

if (empty($_SESSION['is_login']) || empty($_SESSION['email'])) {
    die("Silakan login terlebih dahulu.");
}


// =====================================================
// CEK ID RESERVASI
// =====================================================

$idReservasi = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($idReservasi <= 0) {
    die("ID reservasi tidak valid.");
}


// =====================================================
// AMBIL DATA RESERVASI
// =====================================================

$sqlReservasi = "
    SELECT
        r.id_reservasi,
        r.id_user,
        r.nama_pemesan,
        r.no_hp,
        r.email,
        r.tanggal_reservasi,
        r.kode_reservasi,
        r.jml_dewasa,
        r.jml_anak,
        r.check_in,
        r.check_out,
        r.metode_byr,
        r.status_bayar,
        r.status_pemesanan,
        r.status_checkin,
        r.total_harga

    FROM tabel_reservasi r

    WHERE r.id_reservasi = ?

    LIMIT 1
";


$stmtReservasi = mysqli_prepare($koneksi, $sqlReservasi);

if (!$stmtReservasi) {
    die(
        "Gagal menyiapkan query reservasi: " .
        mysqli_error($koneksi)
    );
}

mysqli_stmt_bind_param(
    $stmtReservasi,
    "i",
    $idReservasi
);

if (!mysqli_stmt_execute($stmtReservasi)) {
    die(
        "Gagal mengambil data reservasi: " .
        mysqli_stmt_error($stmtReservasi)
    );
}

$resultReservasi = mysqli_stmt_get_result($stmtReservasi);

$reservasi = mysqli_fetch_assoc($resultReservasi);

mysqli_stmt_close($stmtReservasi);


// =====================================================
// CEK DATA
// =====================================================

if (!$reservasi) {
    die("Data reservasi tidak ditemukan.");
}


// =====================================================
// KEAMANAN
// RESERVASI HARUS MILIK USER YANG LOGIN
// =====================================================

$emailLogin = $_SESSION['email'];

if (
    (int) $reservasi['id_user'] > 0 &&
    strtolower($reservasi['email']) !== strtolower($emailLogin)
) {
    die("Anda tidak memiliki akses ke kartu reservasi ini.");
}


// =====================================================
// KARTU HANYA BISA DIBUKA SETELAH FO KONFIRMASI
// =====================================================

$statusPemesanan = strtolower(
    trim($reservasi['status_pemesanan'] ?? '')
);

$statusCheckin = strtolower(
    trim($reservasi['status_checkin'] ?? '')
);

// Kartu digital dapat dibuka setelah reservasi dikonfirmasi,
// termasuk ketika pengunjung sudah check-in atau check-out.
if (
    $statusPemesanan !== 'dikonfirmasi' &&
    $statusCheckin !== 'sudah check in' &&
    $statusCheckin !== 'sudah check out'
) {
    die(
        "Kartu reservasi digital belum tersedia. " .
        "Reservasi harus dikonfirmasi oleh Front Office terlebih dahulu."
    );
}

// =====================================================
// AMBIL DETAIL KAMAR
// =====================================================

$sqlKamar = "
    SELECT
        dk.id_detail,
        dk.kode_kamar,
        dk.nomor_kamar,
        tk.nama_tipe

    FROM tabel_detailreservasi dr

    INNER JOIN tabel_detailkamar dk
        ON dr.id_detail = dk.id_detail

    INNER JOIN tabel_tipekamar tk
        ON dk.id_tipekamar = tk.id_tipekamar

    WHERE dr.id_reservasi = ?

    ORDER BY dk.nomor_kamar ASC
";


$stmtKamar = mysqli_prepare($koneksi, $sqlKamar);

if (!$stmtKamar) {
    die(
        "Gagal menyiapkan query kamar: " .
        mysqli_error($koneksi)
    );
}

mysqli_stmt_bind_param(
    $stmtKamar,
    "i",
    $idReservasi
);

if (!mysqli_stmt_execute($stmtKamar)) {
    die(
        "Gagal mengambil detail kamar: " .
        mysqli_stmt_error($stmtKamar)
    );
}

$resultKamar = mysqli_stmt_get_result($stmtKamar);

$daftarKamar = [];

while ($row = mysqli_fetch_assoc($resultKamar)) {
    $daftarKamar[] = $row;
}

mysqli_stmt_close($stmtKamar);


// =====================================================
// HITUNG LAMA MENGINAP
// =====================================================

$checkIn = new DateTime($reservasi['check_in']);
$checkOut = new DateTime($reservasi['check_out']);

$lamaMenginap = $checkIn->diff($checkOut)->days;


// =====================================================
// HITUNG TOTAL HARGA
// =====================================================

$totalHarga = (int) $reservasi['total_harga'];


// =====================================================
// FORMAT RUPIAH
// =====================================================

function formatRupiah($nominal)
{
    return 'Rp ' . number_format(
        (int) $nominal,
        0,
        ',',
        '.'
    );
}


// =====================================================
// FORMAT TANGGAL INDONESIA
// =====================================================

function formatTanggalIndonesia($tanggal)
{
    if (empty($tanggal)) {
        return "-";
    }

    $timestamp = strtotime($tanggal);

    if (!$timestamp) {
        return "-";
    }

    $bulan = [
        1 => "Januari",
        2 => "Februari",
        3 => "Maret",
        4 => "April",
        5 => "Mei",
        6 => "Juni",
        7 => "Juli",
        8 => "Agustus",
        9 => "September",
        10 => "Oktober",
        11 => "November",
        12 => "Desember"
    ];

    return date("d", $timestamp)
        . " "
        . $bulan[(int) date("m", $timestamp)]
        . " "
        . date("Y", $timestamp);
}


// =====================================================
// STATUS PEMBAYARAN
// =====================================================

$statusBayar = $reservasi['status_bayar'] ?? '';

switch (strtolower(trim($statusBayar))) {

    case 'lunas':
        $classBayar = 'status-lunas';
        break;

    case 'menunggu verifikasi':
    case 'menunggu konfirmasi':
        $classBayar = 'status-menunggu';
        break;

    case 'ditolak':
        $classBayar = 'status-ditolak';
        break;

    default:
        $classBayar = 'status-default';
        break;
}

?>

<style>

/* =====================================================
   WRAPPER
===================================================== */

.kartu-reservasi-wrapper {
    padding: 30px;
}


/* =====================================================
   TOOLBAR
===================================================== */

.kartu-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 10px;
}

.kartu-toolbar h1 {
    margin: 0;
    font-size: 26px;
}

.btn-cetak {
    background: #c99b55;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
}

.btn-cetak:hover {
    opacity: .9;
}


/* =====================================================
   KARTU
===================================================== */

.kartu-reservasi {
    width: 100%;
    max-width: 850px;
    margin: auto;
    background: white;
    border: 1px solid #ddd;
    border-radius: 16px;
    overflow: hidden;
}


/* =====================================================
   HEADER
===================================================== */

.kartu-header {
    background: #c99b55;
    color: white;
    padding: 28px;
    text-align: center;
}

.kartu-header h2 {
    margin: 0;
    font-size: 25px;
    letter-spacing: 1px;
}

.kartu-header p {
    margin: 8px 0 0;
    font-size: 14px;
}


/* =====================================================
   KODE RESERVASI
===================================================== */

.kode-box {
    text-align: center;
    padding: 20px;
    border-bottom: 1px solid #eee;
}

.kode-label {
    font-size: 13px;
    color: #777;
}

.kode-value {
    font-size: 24px;
    font-weight: bold;
    margin-top: 5px;
}


/* =====================================================
   BODY
===================================================== */

.kartu-body {
    padding: 28px;
}

.kartu-section {
    margin-bottom: 25px;
}

.kartu-section h3 {
    margin: 0 0 14px;
    font-size: 17px;
    color: #444;
    border-bottom: 2px solid #c99b55;
    padding-bottom: 8px;
}


/* =====================================================
   DATA
===================================================== */

.data-grid {
    display: grid;
    grid-template-columns: 180px 1fr;
    row-gap: 10px;
    column-gap: 15px;
    font-size: 14px;
}

.data-label {
    color: #777;
}

.data-value {
    font-weight: 600;
}


/* =====================================================
   KAMAR
===================================================== */

.kamar-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.kamar-item {
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 13px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.kamar-info strong {
    display: block;
    font-size: 15px;
}

.kamar-info span {
    font-size: 13px;
    color: #777;
}

.kamar-nomor {
    font-weight: bold;
    color: #c99b55;
}


/* =====================================================
   STATUS
===================================================== */

.status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-lunas {
    background: #dff4e5;
    color: #217a3a;
}

.status-menunggu {
    background: #fff1cc;
    color: #916c00;
}

.status-ditolak {
    background: #f8d7da;
    color: #9b1c25;
}

.status-default {
    background: #eee;
    color: #555;
}

.status-dikonfirmasi {
    background: #dff4e5;
    color: #217a3a;
}


/* =====================================================
   TOTAL HARGA
===================================================== */

.total-box {
    margin-top: 10px;
    padding-top: 15px;
    border-top: 2px solid #c99b55;
}

.total-box .data-label {
    font-size: 15px;
}

.total-box .data-value {
    font-size: 18px;
    color: #c99b55;
}


/* =====================================================
   FOOTER
===================================================== */

.kartu-footer {
    background: #fafafa;
    border-top: 1px solid #eee;
    padding: 18px 28px;
    text-align: center;
    font-size: 12px;
    color: #777;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 600px) {

    .kartu-reservasi-wrapper {
        padding: 15px;
    }

    .kartu-toolbar {
        flex-direction: column;
        align-items: stretch;
    }

    .data-grid {
        grid-template-columns: 1fr;
        row-gap: 4px;
    }

    .data-label {
        margin-top: 8px;
    }

    .kamar-item {
        flex-direction: column;
        align-items: flex-start;
    }

}


/* =====================================================
   CETAK
===================================================== */

@media print {

    body * {
        visibility: hidden;
    }

    .kartu-reservasi,
    .kartu-reservasi * {
        visibility: visible;
    }

    .kartu-reservasi {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        max-width: none;
        border: none;
        box-shadow: none;
    }

    .kartu-toolbar {
        display: none !important;
    }

    .kartu-reservasi-wrapper {
        padding: 0;
    }

}

</style>


<div class="kartu-reservasi-wrapper">


    <!-- =================================================
         TOOLBAR
    ================================================== -->

    <div class="kartu-toolbar">

        <h1>Kartu Reservasi</h1>

        <button
            type="button"
            class="btn-cetak"
            onclick="window.print()"
        >
            🖨 Cetak Kartu
        </button>

    </div>


    <!-- =================================================
         KARTU
    ================================================== -->

    <div class="kartu-reservasi">


        <!-- HEADER -->

        <div class="kartu-header">

            <h2>BANGKA BAY RESORT</h2>

            <p>Kartu Reservasi Digital</p>

        </div>


        <!-- KODE RESERVASI -->

        <div class="kode-box">

            <div class="kode-label">
                Kode Reservasi
            </div>

            <div class="kode-value">
                <?= htmlspecialchars(
                    $reservasi['kode_reservasi'] ?? '-'
                ); ?>
            </div>

        </div>


        <!-- BODY -->

        <div class="kartu-body">


            <!-- =================================================
                 DATA PEMESAN
            ================================================== -->

            <div class="kartu-section">

                <h3>Data Pemesan</h3>

                <div class="data-grid">

                    <div class="data-label">
                        Nama Pemesan
                    </div>

                    <div class="data-value">
                        <?= htmlspecialchars(
                            $reservasi['nama_pemesan'] ?? '-'
                        ); ?>
                    </div>


                    <div class="data-label">
                        No. HP
                    </div>

                    <div class="data-value">
                        <?= htmlspecialchars(
                            $reservasi['no_hp'] ?? '-'
                        ); ?>
                    </div>


                    <div class="data-label">
                        Email
                    </div>

                    <div class="data-value">
                        <?= htmlspecialchars(
                            $reservasi['email'] ?? '-'
                        ); ?>
                    </div>


                    <div class="data-label">
                        Tanggal Reservasi
                    </div>

                    <div class="data-value">
                        <?= formatTanggalIndonesia(
                            $reservasi['tanggal_reservasi']
                        ); ?>
                    </div>

                </div>

            </div>


            <!-- =================================================
                 DETAIL MENGINAP
            ================================================== -->

            <div class="kartu-section">

                <h3>Detail Menginap</h3>

                <div class="data-grid">

                    <div class="data-label">
                        Check-In
                    </div>

                    <div class="data-value">
                        <?= formatTanggalIndonesia(
                            $reservasi['check_in']
                        ); ?>
                    </div>


                    <div class="data-label">
                        Check-Out
                    </div>

                    <div class="data-value">
                        <?= formatTanggalIndonesia(
                            $reservasi['check_out']
                        ); ?>
                    </div>


                    <div class="data-label">
                        Lama Menginap
                    </div>

                    <div class="data-value">
                        <?= $lamaMenginap; ?> malam
                    </div>


                    <div class="data-label">
                        Jumlah Tamu
                    </div>

                    <div class="data-value">

                        <?= (int) $reservasi['jml_dewasa']; ?>
                        Dewasa

                        <?php if ((int) $reservasi['jml_anak'] > 0): ?>

                            ,
                            <?= (int) $reservasi['jml_anak']; ?>
                            Anak

                        <?php endif; ?>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 DETAIL KAMAR
            ================================================== -->

            <div class="kartu-section">

                <h3>Detail Kamar</h3>

                <?php if (count($daftarKamar) > 0): ?>

                    <div class="kamar-list">

                        <?php foreach ($daftarKamar as $kamar): ?>

                            <div class="kamar-item">

                                <div class="kamar-info">

                                    <strong>
                                        <?= htmlspecialchars(
                                            $kamar['nama_tipe']
                                        ); ?>
                                    </strong>

                                    <span>

                                        Kode Kamar:
                                        <?= htmlspecialchars(
                                            $kamar['kode_kamar'] ?? '-'
                                        ); ?>

                                    </span>

                                </div>


                                <div class="kamar-nomor">

                                    Kamar
                                    <?= htmlspecialchars(
                                        $kamar['nomor_kamar'] ?? '-'
                                    ); ?>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <p>
                        Detail kamar belum tersedia.
                    </p>

                <?php endif; ?>

            </div>


            <!-- =================================================
                 PEMBAYARAN
            ================================================== -->

            <div class="kartu-section">

                <h3>Pembayaran</h3>

                <div class="data-grid">


                    <div class="data-label">
                        Metode Pembayaran
                    </div>

                    <div class="data-value">
                        <?= htmlspecialchars(
                            $reservasi['metode_byr'] ?? '-'
                        ); ?>
                    </div>


                    <div class="data-label">
                        Status Pembayaran
                    </div>

                    <div class="data-value">

                        <span class="status <?= $classBayar; ?>">

                            <?= htmlspecialchars(
                                $statusBayar ?: '-'
                            ); ?>

                        </span>

                    </div>


                    <div class="data-label">
                        Status Reservasi
                    </div>

                    <div class="data-value">

                        <span class="status status-dikonfirmasi">

                            <?= htmlspecialchars(
                                $reservasi['status_pemesanan']
                            ); ?>

                        </span>

                    </div>


                    <div class="data-label">
                        Status Check-In
                    </div>

                    <div class="data-value">

                        <span class="status status-default">

                            <?= htmlspecialchars(
                                $reservasi['status_checkin'] ?? '-'
                            ); ?>

                        </span>

                    </div>

                </div>


                <!-- TOTAL -->

                <div class="total-box">

                    <div class="data-grid">

                        <div class="data-label">
                            Total Harga
                        </div>

                        <div class="data-value">
                            <?= formatRupiah($totalHarga); ?>
                        </div>

                    </div>

                </div>

            </div>


        </div>


        <!-- =================================================
             FOOTER
        ================================================== -->

        <div class="kartu-footer">

            Reservasi telah dikonfirmasi oleh Front Office.
            <br>

            Harap tunjukkan kartu reservasi ini saat melakukan
            check-in di Bangka Bay Resort.

        </div>


    </div>

</div>