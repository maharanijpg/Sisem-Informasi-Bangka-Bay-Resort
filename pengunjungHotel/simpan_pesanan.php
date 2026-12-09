<?php

mysqli_report(MYSQLI_REPORT_OFF);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/koneksi.php';


// =====================================================
// FUNGSI RESPONSE
// =====================================================

function respons($berhasil, $pesan, $data = [])
{
    echo json_encode(
        array_merge(
            [
                'berhasil' => $berhasil,
                'pesan' => $pesan
            ],
            $data
        )
    );

    exit;
}


// =====================================================
// CEK DATABASE
// =====================================================

if (!isset($koneksi) || mysqli_connect_errno()) {

    respons(
        false,
        'Koneksi database gagal. Periksa koneksi.php dan MySQL.'
    );
}


// =====================================================
// CEK METHOD
// =====================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    respons(
        false,
        'Metode permintaan tidak valid.'
    );
}


// =====================================================
// CEK LOGIN
// =====================================================

if (
    empty($_SESSION['is_login']) ||
    empty($_SESSION['email'])
) {

    respons(
        false,
        'Silakan login terlebih dahulu untuk membuat pesanan.'
    );
}


// =====================================================
// AMBIL DATA FORM
// =====================================================

$nama = trim($_POST['nama'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');

$email = $_SESSION['email'];

$tipe = trim($_POST['tipe_kamar'] ?? '');

$jumlah = (int)($_POST['jumlah_kamar'] ?? 1);

$dewasa = (int)($_POST['dewasa'] ?? 1);

$anak = (int)($_POST['anak'] ?? 0);

$checkIn = $_POST['check_in'] ?? '';

$checkOut = $_POST['check_out'] ?? '';

$metode = $_POST['metode_byr'] ?? '';

$paket = $_POST['paket_kamar'] ?? '';


// =====================================================
// VALIDASI DATA
// =====================================================

if (
    $nama === '' ||
    $telepon === '' ||
    $email === '' ||
    $tipe === '' ||
    $checkIn === '' ||
    $checkOut === '' ||
    !in_array($metode, ['Transfer', 'QRIS', 'Cash'], true) ||
    $jumlah < 1 ||
    $dewasa < 1 ||
    $anak < 0 ||
    !in_array($paket, ['NBF', 'BF'], true)
) {

    respons(
        false,
        'Lengkapi data reservasi terlebih dahulu.'
    );
}


$tanggalMasukValid = DateTime::createFromFormat('!Y-m-d', $checkIn);
$tanggalKeluarValid = DateTime::createFromFormat('!Y-m-d', $checkOut);

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !$tanggalMasukValid ||
    !$tanggalKeluarValid ||
    $tanggalMasukValid->format('Y-m-d') !== $checkIn ||
    $tanggalKeluarValid->format('Y-m-d') !== $checkOut ||
    $tanggalKeluarValid <= $tanggalMasukValid
) {
    respons(
        false,
        'Periksa kembali email dan tanggal reservasi.'
    );
}

// =====================================================
// VALIDASI BUKTI PEMBAYARAN
// =====================================================

$butuhBukti = in_array($metode, ['Transfer', 'QRIS'], true);

$file = null;

$mime = null;

$ekstensiDiizinkan = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];


if ($butuhBukti) {

    if (
        !isset($_FILES['bukti']) ||
        $_FILES['bukti']['error'] !== UPLOAD_ERR_OK
    ) {

        respons(
            false,
            'Bukti pembayaran wajib diunggah.'
        );
    }


    $file = $_FILES['bukti'];


    if ($file['size'] > 5 * 1024 * 1024) {

        respons(
            false,
            'Ukuran bukti pembayaran maksimal 5 MB.'
        );
    }


    if (!class_exists('finfo')) {

        respons(
            false,
            'Fitur pemeriksaan file tidak tersedia di PHP.'
        );
    }


    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $mime = $finfo->file($file['tmp_name']);


    if (!isset($ekstensiDiizinkan[$mime])) {

        respons(
            false,
            'Bukti harus berupa gambar JPG, PNG, atau WebP.'
        );
    }
}


// =====================================================
// CARI TIPE KAMAR
// =====================================================

$idTipeInput = (int)$tipe;


$stmtTipe = mysqli_prepare(
    $koneksi,
    "
    SELECT
    id_tipekamar,
    nama_tipe,
    harga_non_breakfast,
    harga_breakfast
    FROM tabel_tipekamar
    WHERE id_tipekamar = ?
    LIMIT 1
    "
);


if (!$stmtTipe) {

    respons(
        false,
        'Query tipe kamar gagal: ' .
        mysqli_error($koneksi)
    );
}


mysqli_stmt_bind_param(
    $stmtTipe,
    'i',
    $idTipeInput
);


if (!mysqli_stmt_execute($stmtTipe)) {

    $error = mysqli_stmt_error($stmtTipe);

    mysqli_stmt_close($stmtTipe);

    respons(
        false,
        'Gagal mencari tipe kamar: ' . $error
    );
}


$hasilTipe = mysqli_stmt_get_result($stmtTipe);

$dataTipe = mysqli_fetch_assoc($hasilTipe);

mysqli_stmt_close($stmtTipe);


if (!$dataTipe) {

    respons(
        false,
        'Tipe kamar tidak ditemukan.'
    );
}


$idTipe = (int)$dataTipe['id_tipekamar'];

// =====================================================
// HITUNG TOTAL HARGA RESERVASI
// =====================================================

// Ambil harga berdasarkan paket
if ($paket === 'NBF') {
    $hargaPerMalam = (float)$dataTipe['harga_non_breakfast'];
} else {
    $hargaPerMalam = (float)$dataTipe['harga_breakfast'];
}

// Hitung jumlah malam
$tanggalMasuk = new DateTime($checkIn);
$tanggalKeluar = new DateTime($checkOut);

$jumlahMalam = (int)$tanggalMasuk->diff($tanggalKeluar)->days;

// Hitung total harga
$total = $hargaPerMalam * $jumlah * $jumlahMalam;

if ($jumlahMalam < 1 || $total <= 0) {
    respons(false, 'Total harga reservasi tidak valid.');
}

// =====================================================
// SIAPKAN FILE BUKTI PEMBAYARAN
// =====================================================

$lokasiFile = '';

$jalurBukti = '';


if ($butuhBukti) {

    $folderBukti = __DIR__ . '/uploads_bukti';


    if (
        !is_dir($folderBukti) &&
        !mkdir($folderBukti, 0775, true) &&
        !is_dir($folderBukti)
    ) {

        respons(
            false,
            'Folder uploads_bukti tidak dapat dibuat.'
        );
    }


    $namaFile =
        'bukti_' .
        bin2hex(random_bytes(8)) .
        '.' .
        $ekstensiDiizinkan[$mime];


    $lokasiFile =
        $folderBukti .
        '/' .
        $namaFile;


    $jalurBukti =
        'uploads_bukti/' .
        $namaFile;


    if (
        !move_uploaded_file(
            $file['tmp_name'],
            $lokasiFile
        )
    ) {

        respons(
            false,
            'Gagal menyimpan file bukti pembayaran.'
        );
    }
}


// =====================================================
// STATUS AWAL
// =====================================================

$statusBayar =
    in_array($metode, ['Transfer', 'QRIS'], true)
        ? 'Menunggu Verifikasi'
        : 'Belum Dibayar';


$statusPemesanan = 'Proses';

$statusCheckin = 'Belum Check In';


// =====================================================
// MULAI TRANSAKSI
// =====================================================

mysqli_begin_transaction($koneksi);


try {

    // =================================================
    // 1. SIMPAN RESERVASI
    // =================================================

        $idUser =
            isset($_SESSION['user_id'])
                ? (int)$_SESSION['user_id']
                : null;

        $tglReservasi = date('Y-m-d');

        $kodeReservasi =
            'RSV-' .
            date('Ymd') .
            '-' .
            strtoupper(
                substr(
                    bin2hex(random_bytes(3)),
                    0,
                    5
                )
            );

        $stmt = mysqli_prepare(
            $koneksi,
            "
            INSERT INTO tabel_reservasi
            (
                id_user,
                nama_pemesan,
                no_hp,
                email,
                id_tipekamar,
                jumlah_kamar,
                tanggal_reservasi,
                kode_reservasi,
                jml_dewasa,
                jml_anak,
                check_in,
                check_out,
                metode_byr,
                paket_kamar,
                total_harga,
                status_bayar,
                status_pemesanan,
                status_checkin
            )
            VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            "
        );

        if (!$stmt) {
            throw new Exception(
                'Query reservasi gagal: ' .
                mysqli_error($koneksi)
            );
        }

        mysqli_stmt_bind_param(
            $stmt,
            'isssiissiissssdsss',
            $idUser,
            $nama,
            $telepon,
            $email,
            $idTipe,
            $jumlah,
            $tglReservasi,
            $kodeReservasi,
            $dewasa,
            $anak,
            $checkIn,
            $checkOut,
            $metode,
            $paket,
            $total,
            $statusBayar,
            $statusPemesanan,
            $statusCheckin
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(
                'Gagal menyimpan reservasi: ' .
                mysqli_stmt_error($stmt)
            );
        }

        $idReservasi = mysqli_insert_id($koneksi);

        mysqli_stmt_close($stmt);


    // =================================================
    // 4. SIMPAN PEMBAYARAN
    // =================================================

    $tanggalBayar = date('Y-m-d');


    $buktiDb =
        ($jalurBukti !== '')
            ? $jalurBukti
            : null;


    $stmtBayar = mysqli_prepare(
        $koneksi,
        "
        INSERT INTO tabel_pembayaran
        (
            id_reservasi,
            tgl_bayar,
            metode_byr,
            bukti_bayar,
            status_bayar
        )
        VALUES
        (?, ?, ?, ?, ?)
        "
    );


    if (!$stmtBayar) {

        throw new Exception(
            'Query pembayaran gagal: ' .
            mysqli_error($koneksi)
        );
    }


    mysqli_stmt_bind_param(
        $stmtBayar,
        'issss',
        $idReservasi,
        $tanggalBayar,
        $metode,
        $buktiDb,
        $statusBayar
    );


    if (!mysqli_stmt_execute($stmtBayar)) {

        throw new Exception(
            'Gagal menyimpan pembayaran: ' .
            mysqli_stmt_error($stmtBayar)
        );
    }


    mysqli_stmt_close($stmtBayar);


    // =================================================
    // SELESAI
    // =================================================

    mysqli_commit($koneksi);


    respons(
        true,
        'Pesanan berhasil disimpan.',
        [
            'id_reservasi' => $idReservasi,
            'kode_reservasi' => $kodeReservasi
        ]
    );


} catch (Throwable $e) {

    mysqli_rollback($koneksi);


    if (
        $lokasiFile !== '' &&
        is_file($lokasiFile)
    ) {

        unlink($lokasiFile);
    }


    respons(
        false,
        $e->getMessage()
    );
}

?>