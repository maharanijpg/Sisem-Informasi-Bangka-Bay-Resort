
<?php

// =====================================================
// DETAIL RESERVASI
// =====================================================

include "../config/koneksi.php";



// =====================================================
// PROSES CHECK IN
// =====================================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['aksi_checkin'])
) {

    $id_reservasi = isset($_POST['id_reservasi'])
        ? (int) $_POST['id_reservasi']
        : 0;

    if ($id_reservasi <= 0) {
        die("ID reservasi tidak valid.");
    }

    // CEK DATA RESERVASI
    $cek = mysqli_query(
        $koneksi,
        "SELECT status_bayar, status_pemesanan, status_checkin
         FROM tabel_reservasi
         WHERE id_reservasi = $id_reservasi"
    );

    if (!$cek || mysqli_num_rows($cek) == 0) {
        die("Data reservasi tidak ditemukan.");
    }

    $dataCek = mysqli_fetch_assoc($cek);

    // VALIDASI STATUS
    if (
        strtolower(trim($dataCek['status_bayar'])) !== 'lunas'
        || $dataCek['status_pemesanan'] !== 'Dikonfirmasi'
        || $dataCek['status_checkin'] !== 'Belum Check In'
    ) {
        echo "<script>
            alert('Reservasi belum dapat melakukan check-in. Pastikan pembayaran sudah lunas dan reservasi telah dikonfirmasi.');
            window.location.href = 'fo_index.php?page=dtReservasi&id=$id_reservasi';
        </script>";
        exit;
    }

    // CEK KAMAR RESERVASI
    $cekKamar = mysqli_query(
        $koneksi,
        "SELECT dk.id_detail
         FROM tabel_detailreservasi dr
         INNER JOIN tabel_detailkamar dk
            ON dr.id_detail = dk.id_detail
         WHERE dr.id_reservasi = $id_reservasi"
    );

    if (!$cekKamar || mysqli_num_rows($cekKamar) == 0) {
        die("Data kamar pada reservasi tidak ditemukan.");
    }

    // MULAI TRANSAKSI
    mysqli_begin_transaction($koneksi);

    try {

        // UPDATE STATUS RESERVASI
        $updateReservasi = mysqli_query(
            $koneksi,
            "UPDATE tabel_reservasi
             SET
                status_pemesanan = 'Check In',
                status_checkin = 'Sudah Check In'
             WHERE id_reservasi = $id_reservasi
             AND status_pemesanan = 'Dikonfirmasi'
             AND status_checkin = 'Belum Check In'"
        );

        if (
            !$updateReservasi
            || mysqli_affected_rows($koneksi) != 1
        ) {
            throw new Exception(
                "Gagal memperbarui status reservasi."
            );
        }

        // UPDATE STATUS SELURUH DETAIL RESERVASI
        $updateDetail = mysqli_query(
            $koneksi,
            "UPDATE tabel_detailreservasi
             SET status_checkin = 'Sudah Check In'
             WHERE id_reservasi = $id_reservasi"
        );

        if (!$updateDetail) {
            throw new Exception(
                "Gagal memperbarui status detail reservasi."
            );
        }

        // UPDATE STATUS SELURUH KAMAR MENJADI TERISI
        $updateKamar = mysqli_query(
            $koneksi,
            "UPDATE tabel_detailkamar dk
             INNER JOIN tabel_detailreservasi dr
                ON dk.id_detail = dr.id_detail
             SET dk.status_kamar = 'Terisi'
             WHERE dr.id_reservasi = $id_reservasi"
        );

        if (!$updateKamar) {
            throw new Exception(
                "Gagal memperbarui status kamar: "
                . mysqli_error($koneksi)
            );
        }

        // VERIFIKASI STATUS KAMAR
        $cekStatusKamar = mysqli_query(
            $koneksi,
            "SELECT COUNT(*) AS total
             FROM tabel_detailreservasi dr
             INNER JOIN tabel_detailkamar dk
                ON dr.id_detail = dk.id_detail
             WHERE dr.id_reservasi = $id_reservasi
             AND dk.status_kamar = 'Terisi'"
        );

        $hasilKamar = mysqli_fetch_assoc($cekStatusKamar);

        if (
            (int) $hasilKamar['total']
            != mysqli_num_rows($cekKamar)
        ) {
            throw new Exception(
                "Status seluruh kamar belum berhasil diperbarui."
            );
        }

        // SIMPAN TRANSAKSI
        mysqli_commit($koneksi);

        echo "<script>
            window.location.href =
            'fo_index.php?page=dtReservasi&id=$id_reservasi&success=checkin';
        </script>";
        exit;

    } catch (Exception $e) {

        mysqli_rollback($koneksi);

        $pesan = htmlspecialchars(
            $e->getMessage(),
            ENT_QUOTES,
            'UTF-8'
        );

        echo "<script>
            alert('Check-in gagal: $pesan');
            window.location.href =
            'fo_index.php?page=dtReservasi&id=$id_reservasi';
        </script>";
        exit;
    }
}




// =====================================================
// PROSES CHECK OUT
// =====================================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['aksi_checkout'])
) {

    $id_reservasi = isset($_POST['id_reservasi'])
        ? (int) $_POST['id_reservasi']
        : 0;

    if ($id_reservasi <= 0) {
        die("ID reservasi tidak valid.");
    }

    // CEK STATUS RESERVASI
    $cek = mysqli_query(
        $koneksi,
        "SELECT status_pemesanan, status_checkin
         FROM tabel_reservasi
         WHERE id_reservasi = $id_reservasi"
    );

    if (!$cek || mysqli_num_rows($cek) == 0) {
        die("Data reservasi tidak ditemukan.");
    }

    $dataCek = mysqli_fetch_assoc($cek);

    // VALIDASI CHECK OUT
    if (
        $dataCek['status_pemesanan'] !== 'Check In'
        || $dataCek['status_checkin'] !== 'Sudah Check In'
    ) {
        echo "<script>
            alert('Reservasi belum dapat melakukan check-out.');
            window.location.href =
            'fo_index.php?page=dtReservasi&id=$id_reservasi';
        </script>";
        exit;
    }

    // CEK KAMAR RESERVASI
    $cekKamar = mysqli_query(
        $koneksi,
        "SELECT id_detail
         FROM tabel_detailreservasi
         WHERE id_reservasi = $id_reservasi"
    );

    if (!$cekKamar || mysqli_num_rows($cekKamar) == 0) {
        die("Data kamar pada reservasi tidak ditemukan.");
    }

    // MULAI TRANSAKSI
    mysqli_begin_transaction($koneksi);

    try {

        // UPDATE STATUS RESERVASI
        $updateReservasi = mysqli_query(
            $koneksi,
            "UPDATE tabel_reservasi
             SET
                status_pemesanan = 'Check Out',
                status_checkin = 'Sudah Check Out'
             WHERE id_reservasi = $id_reservasi
             AND status_pemesanan = 'Check In'
             AND status_checkin = 'Sudah Check In'"
        );

        if (
            !$updateReservasi
            || mysqli_affected_rows($koneksi) != 1
        ) {
            throw new Exception(
                "Gagal memperbarui status check-out."
            );
        }

        // UPDATE STATUS DETAIL RESERVASI
        $updateDetail = mysqli_query(
            $koneksi,
            "UPDATE tabel_detailreservasi
            SET status_checkin = 'Sudah Check Out'
            WHERE id_reservasi = $id_reservasi"
        );

        if (!$updateDetail) {
            throw new Exception(
                "Gagal memperbarui status detail reservasi: "
                . mysqli_error($koneksi)
            );
        }

        // PERBARUI STATUS SELURUH KAMAR
        $updateKamar = mysqli_query(
            $koneksi,
            "UPDATE tabel_detailkamar dk
            INNER JOIN tabel_detailreservasi dr
                ON dk.id_detail = dr.id_detail

            SET dk.status_kamar =

                CASE

                    -- JIKA MASIH DIGUNAKAN RESERVASI LAIN
                    WHEN EXISTS (
                        SELECT 1
                        FROM tabel_detailreservasi dr2
                        INNER JOIN tabel_reservasi r2
                            ON dr2.id_reservasi = r2.id_reservasi
                        WHERE dr2.id_detail = dk.id_detail
                        AND r2.id_reservasi != $id_reservasi
                        AND r2.status_pemesanan = 'Check In'
                        AND r2.status_checkin = 'Sudah Check In'
                    )
                    THEN 'Terisi'

                    -- JIKA SUDAH DIPESAN RESERVASI LAIN
                    WHEN EXISTS (
                        SELECT 1
                        FROM tabel_detailreservasi dr2
                        INNER JOIN tabel_reservasi r2
                            ON dr2.id_reservasi = r2.id_reservasi
                        WHERE dr2.id_detail = dk.id_detail
                        AND r2.id_reservasi != $id_reservasi
                        AND r2.status_pemesanan = 'Dikonfirmasi'
                        AND r2.status_checkin = 'Belum Check In'
                        AND r2.check_out > CURDATE()
                    )
                    THEN 'Dipesan'

                    -- JIKA TIDAK ADA RESERVASI AKTIF LAIN
                    ELSE 'Tersedia'

                END

            WHERE dr.id_reservasi = $id_reservasi"
        );

        if (!$updateKamar) {
            throw new Exception(
                "Gagal memperbarui status kamar: "
                . mysqli_error($koneksi)
            );
        }

        // VERIFIKASI JUMLAH KAMAR
        $cekStatusKamar = mysqli_query(
            $koneksi,
            "SELECT COUNT(*) AS total
             FROM tabel_detailreservasi dr
             INNER JOIN tabel_detailkamar dk
                ON dr.id_detail = dk.id_detail
             WHERE dr.id_reservasi = $id_reservasi"
        );

        if (!$cekStatusKamar) {
            throw new Exception(
                "Gagal memeriksa status kamar."
            );
        }

        $hasilKamar = mysqli_fetch_assoc($cekStatusKamar);

        if ((int) $hasilKamar['total'] != mysqli_num_rows($cekKamar)) {
            throw new Exception(
                "Verifikasi data kamar gagal."
            );
        }

        // SIMPAN TRANSAKSI
        mysqli_commit($koneksi);

        echo "<script>
            window.location.href =
            'fo_index.php?page=dtReservasi&id=$id_reservasi&success=checkout';
        </script>";
        exit;

    } catch (Exception $e) {

        mysqli_rollback($koneksi);

        $pesan = htmlspecialchars(
            $e->getMessage(),
            ENT_QUOTES,
            'UTF-8'
        );

        echo "<script>
            alert('Check-out gagal: $pesan');
            window.location.href =
            'fo_index.php?page=dtReservasi&id=$id_reservasi';
        </script>";
        exit;
    }
}


// =====================================================
// AMBIL ID RESERVASI
// =====================================================

$id_reservasi = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($id_reservasi <= 0) {

    echo "<script>
        alert('Data reservasi tidak ditemukan!');
        window.location.href = 'fo_index.php?page=dtReservasi';
    </script>";

    exit;
}


// =====================================================
// AMBIL DATA RESERVASI
// =====================================================

$query = mysqli_query(
    $koneksi,

    "SELECT
        r.id_reservasi,
        r.kode_reservasi,
        r.nama_pemesan,
        r.no_hp,
        r.email,
        r.tanggal_reservasi,
        r.jml_dewasa,
        r.jml_anak,
        r.check_in,
        r.check_out,
        r.metode_byr,
        r.paket_kamar,
        r.status_bayar,
        r.status_pemesanan,
        r.status_checkin,

        GROUP_CONCAT(
            DISTINCT tk.nama_tipe
            ORDER BY tk.nama_tipe
            SEPARATOR ', '
        ) AS tipe_kamar,

        GROUP_CONCAT(
            DISTINCT dk.nomor_kamar
            ORDER BY dk.nomor_kamar
            SEPARATOR ', '
        ) AS nomor_kamar,

        COUNT(
            DISTINCT dr.id_detail
        ) AS jumlah_kamar

    FROM tabel_reservasi r

    LEFT JOIN tabel_detailreservasi dr
        ON r.id_reservasi = dr.id_reservasi

    LEFT JOIN tabel_detailkamar dk
        ON dr.id_detail = dk.id_detail

    LEFT JOIN tabel_tipekamar tk
        ON dk.id_tipekamar = tk.id_tipekamar

    WHERE r.id_reservasi = $id_reservasi

    GROUP BY
        r.id_reservasi,
        r.kode_reservasi,
        r.nama_pemesan,
        r.no_hp,
        r.email,
        r.tanggal_reservasi,
        r.jml_dewasa,
        r.jml_anak,
        r.check_in,
        r.check_out,
        r.metode_byr,
        r.paket_kamar,
        r.status_bayar,
        r.status_pemesanan,
        r.status_checkin"
);


if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$reservasi = mysqli_fetch_assoc($query);

if (!$reservasi) {

    echo "<script>
        alert('Data reservasi tidak ditemukan!');
        window.location.href = 'fo_index.php?page=dtReservasi';
    </script>";

    exit;
}

?>


<!-- =====================================================
     HALAMAN DETAIL RESERVASI
===================================================== -->

<div class="detail-reservasi">

    <!-- HEADER -->
    <div class="detail-header">

        <div>
            <h1>Detail Reservasi</h1>
            <p>Informasi lengkap mengenai reservasi pengunjung.</p>
        </div>

        <a
            href="fo_index.php?page=dtReservasi"
            class="btn-kembali"
        >
            KEMBALI
        </a>

    </div>


    <!-- CARD -->
    <div class="detail-card">

        <!-- KODE RESERVASI -->
        <div class="kode-card">

            <span>Kode Reservasi</span>

            <strong>
                <?= htmlspecialchars($reservasi['kode_reservasi']); ?>
            </strong>

        </div>


        <!-- DATA PEMESAN -->
        <div class="detail-section">

            <h2>Data Pemesan</h2>

            <div class="detail-grid">

                <div class="detail-item">
                    <span>Nama Lengkap</span>
                    <strong>
                        <?= htmlspecialchars($reservasi['nama_pemesan']); ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Nomor Telepon / WhatsApp</span>
                    <strong>
                        <?= htmlspecialchars($reservasi['no_hp']); ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Email</span>
                    <strong>
                        <?= htmlspecialchars($reservasi['email']); ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Tanggal Reservasi</span>
                    <strong>
                        <?= !empty($reservasi['tanggal_reservasi'])
                            ? date('d-m-Y', strtotime($reservasi['tanggal_reservasi']))
                            : '-'; ?>
                    </strong>
                </div>

            </div>

        </div>


        <!-- DETAIL KAMAR -->
        <div class="detail-section">

            <h2>Detail Kamar</h2>

            <div class="detail-grid">

                <div class="detail-item">
                    <span>Tipe Kamar</span>
                    <strong>
                        <?= htmlspecialchars($reservasi['tipe_kamar'] ?? '-'); ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Paket Kamar</span>
                    <strong>
                        <?php
                        if ($reservasi['paket_kamar'] === 'BF') {
                            echo 'Room + Breakfast (BF)';
                        } elseif ($reservasi['paket_kamar'] === 'NBF') {
                            echo 'Room Only (NBF)';
                        } else {
                            echo '-';
                        }
                        ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Nomor Kamar</span>
                    <strong>
                        <?= htmlspecialchars($reservasi['nomor_kamar'] ?? '-'); ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Jumlah Kamar</span>
                    <strong>
                        <?= (int) $reservasi['jumlah_kamar']; ?> Kamar
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Jumlah Dewasa</span>
                    <strong>
                        <?= (int) $reservasi['jml_dewasa']; ?> Orang
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Jumlah Anak</span>
                    <strong>
                        <?= (int) $reservasi['jml_anak']; ?> Orang
                    </strong>
                </div>

            </div>

        </div>


        <!-- WAKTU MENGINAP -->
        <div class="detail-section">

            <h2>Waktu Menginap</h2>

            <div class="detail-grid">

                <div class="detail-item">
                    <span>Check-In</span>
                    <strong>
                        <?= !empty($reservasi['check_in'])
                            ? date('d-m-Y', strtotime($reservasi['check_in']))
                            : '-'; ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Check-Out</span>
                    <strong>
                        <?= !empty($reservasi['check_out'])
                            ? date('d-m-Y', strtotime($reservasi['check_out']))
                            : '-'; ?>
                    </strong>
                </div>

            </div>

        </div>


        <!-- PEMBAYARAN -->
        <div class="detail-section">

            <h2>Pembayaran</h2>

            <div class="detail-grid">

                <div class="detail-item">
                    <span>Metode Pembayaran</span>
                    <strong>
                        <?= htmlspecialchars($reservasi['metode_byr']); ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Status Pembayaran</span>
                    <strong>
                        <?= htmlspecialchars($reservasi['status_bayar']); ?>
                    </strong>
                </div>

            </div>

        </div>


        <!-- STATUS RESERVASI -->
        <div class="detail-section">

            <h2>Status Reservasi</h2>

            <div class="detail-grid">

                <div class="detail-item">
                    <span>Status Pemesanan</span>
                    <strong>
                        <?= htmlspecialchars($reservasi['status_pemesanan']); ?>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Status Check-In</span>
                    <strong>
                        <?= htmlspecialchars($reservasi['status_checkin']); ?>
                    </strong>
                </div>

            </div>

        </div>


        <!-- AKSI RESERVASI -->
        <div class="detail-action">

            <?php if (
                $reservasi['status_pemesanan'] === 'Dikonfirmasi'
                && $reservasi['status_checkin'] === 'Belum Check In'
            ): ?>

                <form method="post" id="formCheckIn">

                    <input
                        type="hidden"
                        name="aksi_checkin"
                        value="1"
                    >

                    <input
                        type="hidden"
                        name="id_reservasi"
                        value="<?= $id_reservasi; ?>"
                    >

                    <button
                        type="button"
                        class="btn-checkin"
                        onclick="bukaModalCheckIn()"
                    >
                        VALIDASI CHECK IN
                    </button>

                </form>

            <?php elseif (
                $reservasi['status_pemesanan'] === 'Check In'
                && $reservasi['status_checkin'] === 'Sudah Check In'
            ): ?>

                <form method="post" id="formCheckOut">

                    <input
                        type="hidden"
                        name="aksi_checkout"
                        value="1"
                    >

                    <input
                        type="hidden"
                        name="id_reservasi"
                        value="<?= $id_reservasi; ?>"
                    >

                    <button
                        type="button"
                        class="btn-checkout"
                        onclick="bukaModalCheckOut()"
                    >
                        VALIDASI CHECK OUT
                    </button>

                </form>

            <?php elseif (
                $reservasi['status_pemesanan'] === 'Check Out'
                && $reservasi['status_checkin'] === 'Sudah Check Out'
            ): ?>

                <span class="status-success">
                    SELESAI
                </span>

            <?php else: ?>

                <span class="status-success">
                    <?= htmlspecialchars($reservasi['status_pemesanan']); ?>
                </span>

            <?php endif; ?>

        </div>

    </div>

</div>


<!-- =====================================================
     MODAL
===================================================== -->

<div id="reservasiModal" class="reservasi-modal">

    <div class="reservasi-modal-box">

        <h2 id="modalJudul">Perhatian</h2>

        <p id="modalPesan"></p>

        <div id="modalButtons" class="modal-buttons"></div>

    </div>

</div>


<style>

.reservasi-modal {
    display: none;
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.55);
    align-items: center;
    justify-content: center;
    padding: 20px;
    box-sizing: border-box;
    z-index: 99999;
}

.reservasi-modal-box {
    width: 420px;
    max-width: 100%;
    background: #ffffff;
    border-radius: 16px;
    padding: 30px;
    box-sizing: border-box;
    text-align: center;
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.25);
}

.reservasi-modal-box h2 {
    margin: 0 0 15px;
    color: #333333;
    font-size: 22px;
}

.reservasi-modal-box p {
    margin: 0 0 25px;
    color: #555555;
    font-size: 15px;
    line-height: 1.6;
}

.modal-buttons {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.modal-buttons button {
    min-width: 90px;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
}

.btn-modal-ya,
.btn-modal-ok {
    background: #c99b55;
    color: white;
}

.btn-modal-tidak {
    background: #eeeeee;
    color: #333333;
}

.btn-checkin,
.btn-checkout {
    border: none;
    padding: 11px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    background: #c99b55;
    color: white;
}

.status-success {
    display: inline-block;
    padding: 11px 20px;
    border-radius: 8px;
    background: #e8f5e9;
    color: #2e7d32;
    font-weight: 600;
}

</style>


<script>

// =====================================================
// ELEMENT MODAL
// =====================================================

const modal = document.getElementById('reservasiModal');
const modalJudul = document.getElementById('modalJudul');
const modalPesan = document.getElementById('modalPesan');
const modalButtons = document.getElementById('modalButtons');


// =====================================================
// MODAL CHECK IN
// =====================================================

function bukaModalCheckIn() {

    modalJudul.textContent = 'Konfirmasi Check-In';

    modalPesan.textContent =
        'Apakah Anda yakin ingin melakukan check-in?';

    modalButtons.innerHTML = `
        <button
            type="button"
            class="btn-modal-ya"
            onclick="submitCheckIn()"
        >
            Ya
        </button>

        <button
            type="button"
            class="btn-modal-tidak"
            onclick="tutupModal()"
        >
            Tidak
        </button>
    `;

    modal.style.display = 'flex';
}


// =====================================================
// SUBMIT CHECK IN
// =====================================================

function submitCheckIn() {
    document.getElementById('formCheckIn').submit();
}


// =====================================================
// MODAL CHECK OUT
// =====================================================

function bukaModalCheckOut() {

    modalJudul.textContent = 'Konfirmasi Check-Out';

    modalPesan.textContent =
        'Apakah Anda yakin ingin melakukan check-out?';

    modalButtons.innerHTML = `
        <button
            type="button"
            class="btn-modal-ya"
            onclick="submitCheckOut()"
        >
            Ya
        </button>

        <button
            type="button"
            class="btn-modal-tidak"
            onclick="tutupModal()"
        >
            Tidak
        </button>
    `;

    modal.style.display = 'flex';
}


// =====================================================
// SUBMIT CHECK OUT
// =====================================================

function submitCheckOut() {
    document.getElementById('formCheckOut').submit();
}


// =====================================================
// TUTUP MODAL
// =====================================================

function tutupModal() {
    modal.style.display = 'none';
}


// =====================================================
// MODAL BERHASIL
// =====================================================

function modalBerhasil(pesan) {

    modalJudul.textContent = 'Berhasil';

    modalPesan.textContent = pesan;

    modalButtons.innerHTML = `
        <button
            type="button"
            class="btn-modal-ok"
            onclick="tutupModal()"
        >
            OK
        </button>
    `;

    modal.style.display = 'flex';
}


// =====================================================
// NOTIFIKASI BERHASIL
// =====================================================

<?php if (
    isset($_GET['success'])
    && $_GET['success'] === 'checkin'
): ?>

    modalBerhasil('Check-In berhasil dilakukan.');

<?php elseif (
    isset($_GET['success'])
    && $_GET['success'] === 'checkout'
): ?>

    modalBerhasil('Check-Out berhasil dilakukan.');

<?php endif; ?>

</script>
