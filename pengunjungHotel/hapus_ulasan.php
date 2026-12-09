<?php
mysqli_report(MYSQLI_REPORT_OFF);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/koneksi.php';

function respons($berhasil, $pesan, $data = []) {
    echo json_encode(array_merge(['berhasil' => $berhasil, 'pesan' => $pesan], $data));
    exit;
}

if (!isset($koneksi) || mysqli_connect_errno()) respons(false, 'Koneksi database gagal.');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respons(false, 'Metode permintaan tidak valid.');

if (empty($_SESSION['is_login']) || ($_SESSION['role'] ?? '') !== 'pengunjung' || empty($_SESSION['user_id'])) {
    respons(false, 'Silakan login terlebih dahulu.', ['perlu_login' => true]);
}

$idUser = (int)$_SESSION['user_id'];

// Hanya ulasan milik akun yang sedang login yang bisa dihapus
$stmt = mysqli_prepare($koneksi, "DELETE FROM tabel_ulasan WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, 'i', $idUser);

if (!mysqli_stmt_execute($stmt)) {
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    respons(false, 'Gagal menghapus ulasan: ' . $err);
}

$terhapus = mysqli_stmt_affected_rows($stmt) > 0;
mysqli_stmt_close($stmt);

if (!$terhapus) respons(false, 'Ulasan tidak ditemukan. Mungkin sudah dihapus.', ['konflik' => true]);
respons(true, 'Ulasan berhasil dihapus.');