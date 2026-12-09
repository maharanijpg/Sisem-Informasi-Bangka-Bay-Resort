<?php

include "../config/koneksi.php";


// =====================================================
// CEK ID PEMBAYARAN
// =====================================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    echo popupSiap() . "<script>
        popupAlert('ID pembayaran tidak valid.', '../fo_index.php?page=pembayaran');
    </script>";

    exit;
}

$idPembayaran = (int) $_GET['id'];


// =====================================================
// AMBIL DATA PEMBAYARAN
// =====================================================

$sql = "
    SELECT
        p.id_pembayaran,
        p.id_reservasi,
        p.metode_byr,
        p.status_bayar,

        r.kode_reservasi,
        r.nama_pemesan

    FROM tabel_pembayaran p

    INNER JOIN tabel_reservasi r
        ON p.id_reservasi = r.id_reservasi

    WHERE p.id_pembayaran = ?
";

$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {

    die(
        "Gagal menyiapkan query: " .
        mysqli_error($koneksi)
    );

}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $idPembayaran
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


// =====================================================
// CEK DATA
// =====================================================

if (!$data) {

    echo popupSiap() . "<script>
        popupAlert('Data pembayaran tidak ditemukan.', '../fo_index.php?page=pembayaran');
    </script>";

    exit;
}


// =====================================================
// CEK STATUS
// =====================================================

if ($data['status_bayar'] === 'Lunas') {

    echo popupSiap() . "<script>
        popupAlert('Pembayaran yang sudah lunas tidak dapat ditolak.', '../fo_index.php?page=pembayaran');
    </script>";

    exit;
}


if ($data['status_bayar'] === 'Ditolak') {

    echo popupSiap() . "<script>
        popupAlert('Pembayaran ini sudah ditolak.', '../fo_index.php?page=pembayaran');
    </script>";

    exit;
}


// =====================================================
// PROSES PENOLAKAN
// =====================================================

mysqli_begin_transaction($koneksi);

try {

    // -------------------------------------------------
    // UPDATE TABEL PEMBAYARAN
    // -------------------------------------------------

    $sqlPembayaran = "
        UPDATE tabel_pembayaran
        SET status_bayar = 'Ditolak'
        WHERE id_pembayaran = ?
    ";

    $stmtPembayaran = mysqli_prepare(
        $koneksi,
        $sqlPembayaran
    );

    if (!$stmtPembayaran) {

        throw new Exception(
            "Gagal menyiapkan update pembayaran."
        );

    }

    mysqli_stmt_bind_param(
        $stmtPembayaran,
        "i",
        $idPembayaran
    );

    if (!mysqli_stmt_execute($stmtPembayaran)) {

        throw new Exception(
            "Gagal memperbarui status pembayaran."
        );

    }

    mysqli_stmt_close($stmtPembayaran);


    // -------------------------------------------------
    // UPDATE TABEL RESERVASI
    // -------------------------------------------------

    $sqlReservasi = "
        UPDATE tabel_reservasi
        SET status_bayar = 'Ditolak'
        WHERE id_reservasi = ?
    ";

    $stmtReservasi = mysqli_prepare(
        $koneksi,
        $sqlReservasi
    );

    if (!$stmtReservasi) {

        throw new Exception(
            "Gagal menyiapkan update reservasi."
        );

    }

    mysqli_stmt_bind_param(
        $stmtReservasi,
        "i",
        $data['id_reservasi']
    );

    if (!mysqli_stmt_execute($stmtReservasi)) {

        throw new Exception(
            "Gagal memperbarui status reservasi."
        );

    }

    mysqli_stmt_close($stmtReservasi);


    // -------------------------------------------------
    // SIMPAN PERUBAHAN
    // -------------------------------------------------

   mysqli_commit($koneksi);

echo popupSiap() . "<script>
    popupAlert('Pembayaran berhasil ditolak.', '/ProyekTI1/FrontOffice/fo_index.php?page=pembayaran');
</script>";

exit;


} catch (Exception $e) {

    mysqli_rollback($koneksi);

    echo popupSiap() . "<script>
        popupAlert('Gagal menolak pembayaran: " .
        addslashes($e->getMessage()) .
        "', '/ProyekTI1/FrontOffice/fo_index.php?page=pembayaran');
    </script>";

    exit;
}