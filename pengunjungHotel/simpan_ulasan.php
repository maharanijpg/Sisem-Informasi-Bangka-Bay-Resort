<?php
mysqli_report(MYSQLI_REPORT_OFF);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/koneksi.php';

class KonflikException extends Exception {}

function respons($berhasil, $pesan, $data = []) {
    echo json_encode(array_merge(['berhasil' => $berhasil, 'pesan' => $pesan], $data));
    exit;
}

if (!isset($koneksi) || mysqli_connect_errno()) respons(false, 'Koneksi database gagal.');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respons(false, 'Metode permintaan tidak valid.');

if (empty($_SESSION['is_login']) || ($_SESSION['role'] ?? '') !== 'pengunjung' || empty($_SESSION['user_id'])) {
    respons(false, 'Silakan login terlebih dahulu untuk menulis ulasan.', ['perlu_login' => true]);
}

$idUser   = (int)$_SESSION['user_id'];
$mode     = $_POST['mode'] ?? '';
$rating   = (int)($_POST['rating'] ?? 0);
$komentar = trim($_POST['komentar'] ?? '');

if (!in_array($mode, ['tambah', 'edit'], true)) respons(false, 'Permintaan tidak valid.');
if ($rating < 1 || $rating > 5)                 respons(false, 'Pilih rating 1 sampai 5 bintang.');
if ($komentar === '')                           respons(false, 'Ulasan tidak boleh kosong.');
if (mb_strlen($komentar) > 500)                 respons(false, 'Ulasan maksimal 500 karakter.');

mysqli_begin_transaction($koneksi);

try {
    // Kunci baris ulasan milik akun ini agar dua permintaan bersamaan tidak saling menimpa
    $stmt = mysqli_prepare($koneksi, "SELECT id_ulasan FROM tabel_ulasan WHERE id_user = ? FOR UPDATE");
    mysqli_stmt_bind_param($stmt, 'i', $idUser);
    mysqli_stmt_execute($stmt);
    $ada = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($mode === 'tambah') {
        if ($ada) throw new KonflikException('Anda sudah memiliki ulasan. Silakan gunakan Edit Ulasan.');

        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO tabel_ulasan (id_user, rating, komentar, tgl_ulasan) VALUES (?, ?, ?, CURDATE())");
        mysqli_stmt_bind_param($stmt, 'iis', $idUser, $rating, $komentar);
        if (!mysqli_stmt_execute($stmt)) {
            $kode = mysqli_stmt_errno($stmt);
            mysqli_stmt_close($stmt);
            if ($kode === 1062) throw new KonflikException('Anda sudah memiliki ulasan. Silakan gunakan Edit Ulasan.');
            throw new Exception('Gagal menyimpan ulasan.');
        }
        mysqli_stmt_close($stmt);
        $pesan = 'Ulasan berhasil ditambahkan. Terima kasih!';

    } else { // edit
        if (!$ada) throw new KonflikException('Ulasan tidak ditemukan. Mungkin sudah dihapus.');

        $stmt = mysqli_prepare($koneksi,
            "UPDATE tabel_ulasan SET rating = ?, komentar = ?, tgl_ulasan = CURDATE() WHERE id_user = ?");
        mysqli_stmt_bind_param($stmt, 'isi', $rating, $komentar, $idUser);
        if (!mysqli_stmt_execute($stmt)) throw new Exception('Gagal memperbarui ulasan.');
        mysqli_stmt_close($stmt);
        $pesan = 'Ulasan berhasil diperbarui.';
    }

    mysqli_commit($koneksi);
    respons(true, $pesan);

} catch (Throwable $e) {
    mysqli_rollback($koneksi);
    respons(false, $e->getMessage(), ['konflik' => ($e instanceof KonflikException)]);
}