<?php

// =====================================================
// AMBIL RIWAYAT PESANAN PENGUNJUNG
// =====================================================

mysqli_report(MYSQLI_REPORT_OFF);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';


// =====================================================
// FUNGSI RESPONSE
// =====================================================

function responsRiwayat(
    $berhasil,
    $pesan,
    $data = [],
    $login = true
) {
    echo json_encode([
        'berhasil' => $berhasil,
        'login'    => $login,
        'pesan'    => $pesan,
        'data'     => $data
    ]);

    exit;
}


// =====================================================
// CEK KONEKSI DATABASE
// =====================================================

if (
    !isset($koneksi) ||
    !$koneksi ||
    mysqli_connect_errno()
) {

    http_response_code(500);

    responsRiwayat(
        false,
        'Koneksi database gagal.'
    );
}


// =====================================================
// CEK LOGIN PENGUNJUNG
// =====================================================

if (
    empty($_SESSION['is_login']) ||
    ($_SESSION['role'] ?? '') !== 'pengunjung' ||
    empty($_SESSION['email'])
) {

    responsRiwayat(
        true,
        'Silakan login untuk melihat riwayat pesanan.',
        [],
        false
    );
}


$email = $_SESSION['email'];


// =====================================================
// QUERY RIWAYAT
// =====================================================
//
// Relasi:
//
// tabel_reservasi
//       ↓
// tabel_detailreservasi
//       ↓
// tabel_detailkamar
//       ↓
// tabel_tipekamar
//
// =====================================================

$sql = "

    SELECT

        r.id_reservasi,
        r.versi,

        /*
         * Jika kode_reservasi tersedia,
         * gunakan kode tersebut.
         *
         * Jika kosong atau NULL,
         * gunakan ID reservasi sebagai cadangan.
         *
         * Contoh:
         * RSV-20261018-ABCDE
         *
         * atau jika kosong:
         * BBR-000001
         */

        CASE
            WHEN r.kode_reservasi IS NOT NULL
                 AND TRIM(r.kode_reservasi) <> ''
            THEN r.kode_reservasi

            ELSE CONCAT(
                'BBR-',
                LPAD(r.id_reservasi, 6, '0')
            )
        END AS kode_reservasi,

        r.tanggal_reservasi,
        r.paket_kamar,


        /*
         * TIPE KAMAR
         */

        r.id_tipekamar,

        /*
         * DATA PEMESAN
         */

        r.nama_pemesan AS nama,

        r.no_hp AS noHP,

        r.email,


        /*
         * NAMA TIPE KAMAR
         */

        t.nama_tipe AS nama_kamar,


        /*
         * NOMOR KAMAR
         */

        GROUP_CONCAT(
            dk.nomor_kamar
            ORDER BY dk.nomor_kamar
            SEPARATOR ', '
        ) AS nomor_kamar,


        /*
         * JUMLAH TAMU
         */

        r.jml_dewasa,

        r.jml_anak,


        /*
         * JUMLAH KAMAR
         */

        r.jumlah_kamar AS jml_kamar,


        /*
         * TANGGAL MENGINAP
         */

        r.check_in,

        r.check_out,


        /*
         * LAMA MENGINAP
         */

        DATEDIFF(
            r.check_out,
            r.check_in
        ) AS malam,


        r.total_harga,


        /*
         * PEMBAYARAN
         */

        r.metode_byr,

        r.status_bayar,


        /*
         * STATUS RESERVASI
         */

        r.status_pemesanan,

        r.status_checkin


    FROM tabel_reservasi r


    /*
     * DETAIL RESERVASI
     */

    LEFT JOIN tabel_detailreservasi dr
        ON dr.id_reservasi = r.id_reservasi


    /*
     * DETAIL KAMAR
     */

    LEFT JOIN tabel_detailkamar dk
        ON dk.id_detail = dr.id_detail


    /*
     * TIPE KAMAR
     */

    LEFT JOIN tabel_tipekamar t
    ON t.id_tipekamar = r.id_tipekamar


    /*
     * HANYA PESANAN MILIK USER YANG LOGIN
     */

    WHERE r.email = ?


    /*
     * SATU BARIS UNTUK SATU RESERVASI
     */

    GROUP BY
        r.id_reservasi,
        r.versi,
        r.kode_reservasi,
        r.tanggal_reservasi,
        r.paket_kamar,
        r.total_harga,
        r.nama_pemesan,
        r.no_hp,
        r.email,
        r.jml_dewasa,
        r.jml_anak,
        r.check_in,
        r.check_out,
        r.metode_byr,
        r.status_bayar,
        r.status_pemesanan,
        r.status_checkin


    /*
     * PESANAN TERBARU DI ATAS
     */

    ORDER BY
        r.id_reservasi DESC

";


// =====================================================
// PREPARE QUERY
// =====================================================

$stmt = mysqli_prepare(
    $koneksi,
    $sql
);


if (!$stmt) {

    http_response_code(500);

    responsRiwayat(
        false,
        'Gagal menyiapkan query: ' .
        mysqli_error($koneksi)
    );
}


// =====================================================
// PARAMETER EMAIL
// =====================================================

mysqli_stmt_bind_param(
    $stmt,
    's',
    $email
);


// =====================================================
// EKSEKUSI QUERY
// =====================================================

if (!mysqli_stmt_execute($stmt)) {

    http_response_code(500);

    responsRiwayat(
        false,
        'Gagal mengambil riwayat: ' .
        mysqli_stmt_error($stmt)
    );
}


// =====================================================
// AMBIL HASIL QUERY
// =====================================================

$hasil = mysqli_stmt_get_result($stmt);


if ($hasil === false) {

    http_response_code(500);

    responsRiwayat(
        false,
        'Gagal membaca hasil query: ' .
        mysqli_stmt_error($stmt)
    );
}


$data = [];


// =====================================================
// MASUKKAN DATA KE ARRAY
// =====================================================

while ($baris = mysqli_fetch_assoc($hasil)) {

    /*
     * Pastikan kode reservasi tidak pernah kosong
     */

    if (
        empty($baris['kode_reservasi'])
    ) {

        $baris['kode_reservasi'] =
            'BBR-' .
            str_pad(
                $baris['id_reservasi'],
                6,
                '0',
                STR_PAD_LEFT
            );
    }


    /*
     * Pastikan jumlah kamar minimal 1
     * apabila data detail belum tersedia.
     */

    if (
        empty($baris['jml_kamar']) ||
        (int)$baris['jml_kamar'] < 1
    ) {

        $baris['jml_kamar'] = 1;
    }


    /*
     * Pastikan nilai total harga berupa angka.
     */

    $baris['total_harga'] =
        (float)($baris['total_harga'] ?? 0);


    /*
     * Masukkan ke data.
     */

    $data[] = $baris;
}


// =====================================================
// TUTUP STATEMENT
// =====================================================

mysqli_stmt_close($stmt);


// =====================================================
// RESPONSE BERHASIL
// =====================================================

responsRiwayat(
    true,
    'Riwayat berhasil dimuat.',
    $data
);

?>