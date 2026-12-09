<?php

include "fo_ceksesi.php";
include "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {



    if (isset($_POST['aksi_checkin'])) {

        $id_reservasi = (int) ($_POST['id_reservasi'] ?? 0);


        if ($id_reservasi <= 0) {

            header(
                "Location: fo_index.php?page=dtReservasi"
            );

            exit;
        }


        // ---------------------------------------------
        // Ambil status reservasi terlebih dahulu
        // ---------------------------------------------

        $sql = "
            SELECT
                status_pemesanan,
                status_bayar,
                status_checkin

            FROM tabel_reservasi

            WHERE id_reservasi = ?
        ";


        $stmt = mysqli_prepare(
            $koneksi,
            $sql
        );


        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $id_reservasi
        );


        mysqli_stmt_execute($stmt);


        $result =
            mysqli_stmt_get_result($stmt);


        $data =
            mysqli_fetch_assoc($result);


        mysqli_stmt_close($stmt);


        // ---------------------------------------------
        // Validasi data
        // ---------------------------------------------

        if (!$data) {

            header(
                "Location: fo_index.php?page=dtReservasi"
            );

            exit;
        }


        /*
         * CHECK IN HANYA BOLEH JIKA:
         *
         * status_pemesanan = Dikonfirmasi
         * status_bayar     = Lunas
         * status_checkin   = Belum Check In
         */

        if (
            $data['status_pemesanan'] !== 'Dikonfirmasi'
            ||
            $data['status_bayar'] !== 'Lunas'
            ||
            $data['status_checkin'] !== 'Belum Check In'
        ) {

            header(
                "Location: fo_index.php?page=dtReservasi&id="
                . $id_reservasi
                . "&error=checkin"
            );

            exit;
        }


        // ---------------------------------------------
        // Update Check In
        // ---------------------------------------------

        $sqlUpdate = "
            UPDATE tabel_reservasi

            SET
                status_pemesanan = 'Check In',
                status_checkin = 'Sudah Check In'

            WHERE id_reservasi = ?
        ";


        $stmtUpdate =
            mysqli_prepare(
                $koneksi,
                $sqlUpdate
            );


        mysqli_stmt_bind_param(
            $stmtUpdate,
            "i",
            $id_reservasi
        );


        $berhasil =
            mysqli_stmt_execute(
                $stmtUpdate
            );


        mysqli_stmt_close(
            $stmtUpdate
        );


        if (!$berhasil) {

            header(
                "Location: fo_index.php?page=dtReservasi&id="
                . $id_reservasi
                . "&error=checkin"
            );

            exit;
        }

        // UBAH STATUS KAMAR MENJADI TERISI
        $sqlKamar = "
            UPDATE tabel_detailkamar dk
            INNER JOIN tabel_detailreservasi dr
                ON dk.id_detail = dr.id_detail
            SET dk.status_kamar = 'Terisi'
            WHERE dr.id_reservasi = ?
        ";

        $stmtKamar = mysqli_prepare($koneksi, $sqlKamar);
        mysqli_stmt_bind_param($stmtKamar, "i", $id_reservasi);
        $berhasilKamar = mysqli_stmt_execute($stmtKamar);
        mysqli_stmt_close($stmtKamar);

        if (!$berhasilKamar) {
            die('Gagal mengubah status kamar menjadi Terisi: '
                . mysqli_error($koneksi));
        }

        // ---------------------------------------------
        // Berhasil
        // ---------------------------------------------

        header(
            "Location: fo_index.php?page=dtReservasi&id="
            . $id_reservasi
            . "&success=checkin"
        );

        exit;
    }



    // =================================================
    // CHECK OUT
    // =================================================

    if (isset($_POST['aksi_checkout'])) {

        $id_reservasi = (int) ($_POST['id_reservasi'] ?? 0);


        if ($id_reservasi <= 0) {

            header(
                "Location: fo_index.php?page=dtReservasi"
            );

            exit;
        }


        // ---------------------------------------------
        // Ambil status reservasi
        // ---------------------------------------------

        $sql = "
            SELECT
                status_pemesanan,
                status_bayar,
                status_checkin

            FROM tabel_reservasi

            WHERE id_reservasi = ?
        ";


        $stmt = mysqli_prepare(
            $koneksi,
            $sql
        );


        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $id_reservasi
        );


        mysqli_stmt_execute($stmt);


        $result =
            mysqli_stmt_get_result($stmt);


        $data =
            mysqli_fetch_assoc($result);


        mysqli_stmt_close($stmt);


        // ---------------------------------------------
        // Validasi data
        // ---------------------------------------------

        if (!$data) {

            header(
                "Location: fo_index.php?page=dtReservasi"
            );

            exit;
        }


        /*
         * CHECK OUT HANYA BOLEH JIKA:
         *
         * status_pemesanan = Check In
         * status_checkin   = Sudah Check In
         */

        if (
            $data['status_pemesanan'] !== 'Check In'
            ||
            $data['status_checkin'] !== 'Sudah Check In'
        ) {

            header(
                "Location: fo_index.php?page=dtReservasi&id="
                . $id_reservasi
                . "&error=checkout"
            );

            exit;
        }


        // ---------------------------------------------
        // Update Check Out
        // ---------------------------------------------

        $sqlUpdate = "
            UPDATE tabel_reservasi

            SET
                status_pemesanan = 'Check Out',
                status_checkin = 'Sudah Check Out'

            WHERE id_reservasi = ?
        ";


        $stmtUpdate =
            mysqli_prepare(
                $koneksi,
                $sqlUpdate
            );


        mysqli_stmt_bind_param(
            $stmtUpdate,
            "i",
            $id_reservasi
        );


        $berhasil =
            mysqli_stmt_execute(
                $stmtUpdate
            );


        mysqli_stmt_close(
            $stmtUpdate
        );


        if (!$berhasil) {

            header(
                "Location: fo_index.php?page=dtReservasi&id="
                . $id_reservasi
                . "&error=checkout"
            );

            exit;
        }

        // PERBARUI STATUS KAMAR SETELAH CHECK OUT
        $sqlKamar = "
            UPDATE tabel_detailkamar dk
            INNER JOIN tabel_detailreservasi dr
                ON dk.id_detail = dr.id_detail
            SET dk.status_kamar = CASE

                WHEN EXISTS (
                    SELECT 1
                    FROM tabel_detailreservasi dr2
                    INNER JOIN tabel_reservasi r2
                        ON dr2.id_reservasi = r2.id_reservasi
                    WHERE dr2.id_detail = dk.id_detail
                    AND r2.id_reservasi != ?
                    AND r2.status_bayar = 'Lunas'
                    AND r2.status_pemesanan = 'Check In'
                    AND r2.check_in <= CURDATE()
                    AND r2.check_out > CURDATE()
                )
                THEN 'Terisi'

                WHEN EXISTS (
                    SELECT 1
                    FROM tabel_detailreservasi dr2
                    INNER JOIN tabel_reservasi r2
                        ON dr2.id_reservasi = r2.id_reservasi
                    WHERE dr2.id_detail = dk.id_detail
                    AND r2.id_reservasi != ?
                    AND r2.status_bayar = 'Lunas'
                    AND r2.status_pemesanan = 'Dikonfirmasi'
                    AND r2.check_out > CURDATE()
                )
                THEN 'Dipesan'

                ELSE 'Tersedia'

            END
            WHERE dr.id_reservasi = ?
        ";

        $stmtKamar = mysqli_prepare($koneksi, $sqlKamar);
        mysqli_stmt_bind_param(
            $stmtKamar,
            "iii",
            $id_reservasi,
            $id_reservasi,
            $id_reservasi
        );

        $berhasilKamar = mysqli_stmt_execute($stmtKamar);
        mysqli_stmt_close($stmtKamar);

        if (!$berhasilKamar) {
            die('Gagal memperbarui status kamar: '
                . mysqli_error($koneksi));
        }
        
        // ---------------------------------------------
        // Berhasil
        // ---------------------------------------------

        header(
            "Location: fo_index.php?page=dtReservasi&id="
            . $id_reservasi
            . "&success=checkout"
        );

        exit;
    }
}


// =====================================================
// ROUTING HALAMAN
// =====================================================

$page = $_GET['page'] ?? 'dashboard';


switch ($page) {


    // =========================
    // DASHBOARD
    // =========================

    case 'dashboard':

        $file = 'fodashboard.php';

        break;


    // =========================
    // RESERVASI
    // =========================

    case 'dtReservasi':

        $file = 'fo_reservasi/dtReservasi.php';

        break;


    case 'tambahReservasi':

        $file = 'fo_reservasi/tambahReservasi.php';

        break;


    case 'detailReservasi':

        $file = 'fo_reservasi/detailReservasi.php';

        break;


    case 'CheckIn':

        $file = 'fo_reservasi/CheckIn.php';

        break;


    case 'CheckOut':

        $file = 'fo_reservasi/CheckOut.php';

        break;


    // =========================
    // PEMBAYARAN
    // =========================

    case 'pembayaran':

        $file = 'fo_pembayaran/dtPembayaran.php';

        break;


    case 'konfirmasiPembayaran':

        $file = 'fo_pembayaran/konfirmasiPembayaran.php';

        break;


    case 'tolakPembayaran':

        $file = 'fo_pembayaran/tolakPembayaran.php';

        break;


    // =========================
    // KAMAR
    // =========================

    case 'dtKamar':

        $file = 'fo_kamar/dtKamar.php';

        break;


    case 'tambahKamar':

        $file = 'fo_kamar/tambahKamar.php';

        break;


    case 'lihatKamar':

        $file = 'fo_kamar/lihatKamar.php';

        break;
    
    case 'simpanKamar':

        $file = 'fo_kamar/simpanKamar.php';

        break;


    // =========================
    // PROFIL
    // =========================

    case 'profil':

        $file = 'fo_profil.php';

        break;


    // =========================
    // LOGOUT
    // =========================

    case 'logout':

        header(
            "Location: ../logout.php"
        );

        exit;


    // =========================
    // DEFAULT
    // =========================

    default:

        $file = 'fodashboard.php';

        break;
}


// =====================================================
// TEMPLATE
// =====================================================

require 'fo_sidebar.php';

require $file;

?>