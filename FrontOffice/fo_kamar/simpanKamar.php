<?php

// =====================================================
// KONEKSI DATABASE
// =====================================================

require_once __DIR__ . "/../../config/koneksi.php";


// =====================================================
// CEK METHOD
// =====================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header(
        "Location: ../fo_index.php?page=dtKamar"
    );

    exit;
}


// =====================================================
// AMBIL DATA FORM
// =====================================================

$idTipe = isset($_POST['id_tipekamar'])
    ? (int) $_POST['id_tipekamar']
    : 0;

$jumlah = isset($_POST['jumlah_kamar'])
    ? (int) $_POST['jumlah_kamar']
    : 0;


// =====================================================
// VALIDASI
// =====================================================

if ($idTipe <= 0) {

    die("Tipe kamar belum dipilih.");

}

if ($jumlah <= 0) {

    die("Jumlah kamar harus lebih dari 0.");

}

if ($jumlah > 200) {

    die("Jumlah kamar maksimal 200.");

}


// =====================================================
// CEK TIPE KAMAR
// =====================================================

$stmtTipe = mysqli_prepare(
    $koneksi,
    "
    SELECT
        id_tipekamar,
        nama_tipe
    FROM tabel_tipekamar
    WHERE id_tipekamar = ?
    LIMIT 1
    "
);


if (!$stmtTipe) {

    die(
        "Gagal menyiapkan query tipe kamar: "
        . mysqli_error($koneksi)
    );

}


mysqli_stmt_bind_param(
    $stmtTipe,
    "i",
    $idTipe
);


mysqli_stmt_execute($stmtTipe);


$resultTipe =
    mysqli_stmt_get_result($stmtTipe);


$dataTipe =
    mysqli_fetch_assoc($resultTipe);


mysqli_stmt_close($stmtTipe);


if (!$dataTipe) {

    die("Tipe kamar tidak ditemukan.");

}


$namaTipe =
    $dataTipe['nama_tipe'];


// =====================================================
// BUAT PREFIX KODE KAMAR
// =====================================================

$prefix = strtoupper(
    substr(
        preg_replace(
            '/[^A-Za-z]/',
            '',
            $namaTipe
        ),
        0,
        3
    )
);


if ($prefix === '') {

    $prefix = 'KMR';

}


// =====================================================
// CARI NOMOR KAMAR TERAKHIR
// =====================================================

$stmtMax = mysqli_prepare(
    $koneksi,
    "
    SELECT
        MAX(CAST(nomor_kamar AS UNSIGNED)) AS nomor_terakhir
    FROM tabel_detailkamar
    WHERE id_tipekamar = ?
    "
);


if (!$stmtMax) {

    die(
        "Gagal mencari nomor kamar: "
        . mysqli_error($koneksi)
    );

}


mysqli_stmt_bind_param(
    $stmtMax,
    "i",
    $idTipe
);


mysqli_stmt_execute($stmtMax);


$resultMax =
    mysqli_stmt_get_result($stmtMax);


$dataMax =
    mysqli_fetch_assoc($resultMax);


mysqli_stmt_close($stmtMax);


// =====================================================
// TENTUKAN NOMOR AWAL
// =====================================================

if (
    empty($dataMax['nomor_terakhir'])
) {

    $nomorAwal = 101;

} else {

    $nomorAwal =
        (int) $dataMax['nomor_terakhir'] + 1;

}


// =====================================================
// MULAI TRANSACTION
// =====================================================

mysqli_begin_transaction($koneksi);


try {


    // =================================================
    // SIAPKAN QUERY INSERT
    // =================================================

    $stmtInsert = mysqli_prepare(
        $koneksi,
        "
        INSERT INTO tabel_detailkamar
        (
            id_tipekamar,
            kode_kamar,
            nomor_kamar,
            status_kamar
        )
        VALUES
        (?, ?, ?, 'Tersedia')
        "
    );


    if (!$stmtInsert) {

        throw new Exception(
            "Gagal menyiapkan query simpan kamar: "
            . mysqli_error($koneksi)
        );

    }


    // =================================================
    // INSERT SESUAI JUMLAH KAMAR
    // =================================================

    for (
        $i = 0;
        $i < $jumlah;
        $i++
    ) {


        $nomorKamar =
            $nomorAwal + $i;


        $kodeKamar =
            $prefix . '-' . $nomorKamar;


        mysqli_stmt_bind_param(
            $stmtInsert,
            "isi",
            $idTipe,
            $kodeKamar,
            $nomorKamar
        );


        if (
            !mysqli_stmt_execute($stmtInsert)
        ) {

            throw new Exception(
                "Gagal menyimpan kamar nomor "
                . $nomorKamar
                . ": "
                . mysqli_stmt_error($stmtInsert)
            );

        }

    }


    mysqli_stmt_close($stmtInsert);


    // =================================================
    // SIMPAN PERUBAHAN
    // =================================================

    mysqli_commit($koneksi);


    // =================================================
    // KEMBALI KE DATA KAMAR
    // =================================================

    header(
        "Location: ../fo_index.php?page=dtKamar"
    );

    exit;


} catch (Throwable $e) {


    // =================================================
    // BATALKAN SEMUA PERUBAHAN
    // =================================================

    mysqli_rollback($koneksi);


    die(
        "Gagal menambahkan kamar: "
        . htmlspecialchars(
            $e->getMessage()
        )
    );

}

?>