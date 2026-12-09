<?php
mysqli_report(MYSQLI_REPORT_OFF);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/koneksi.php';

function responsBatal($berhasil, $pesan) {
    echo json_encode(['berhasil' => $berhasil, 'pesan' => $pesan]);
    exit;
}

if (!isset($koneksi) || !$koneksi || mysqli_connect_errno()) {
    responsBatal(false, 'Koneksi database gagal.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responsBatal(false, 'Metode permintaan tidak valid.');
}

if (empty($_SESSION['is_login']) || empty($_SESSION['email'])) {
    responsBatal(false, 'Silakan login terlebih dahulu.');
}

$id    = (int)($_POST['id_reservasi'] ?? 0);
$email = $_SESSION['email'];

if ($id < 1) {
    responsBatal(false, 'ID pesanan tidak valid.');
}

$stmt = mysqli_prepare($koneksi, "
    UPDATE tabel_reservasi
    SET status_pemesanan = 'Dibatalkan', versi = versi + 1
    WHERE id_reservasi = ?
      AND email = ?
      AND status_pemesanan IN ('Proses', 'Dikonfirmasi')
      AND status_checkin = 'Belum Check In'
");

if (!$stmt) {
    responsBatal(false, 'Query gagal: ' . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, 'is', $id, $email);

if (!mysqli_stmt_execute($stmt)) {
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    responsBatal(false, 'Gagal membatalkan pesanan: ' . $err);
}

$berubah = mysqli_stmt_affected_rows($stmt) > 0;
mysqli_stmt_close($stmt);

if ($berubah) {
    responsBatal(true, 'Pesanan berhasil dibatalkan.');
}

responsBatal(false, 'Pesanan tidak ditemukan atau sudah tidak bisa dibatalkan.');