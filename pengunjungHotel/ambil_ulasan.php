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

$login  = !empty($_SESSION['is_login']) && ($_SESSION['role'] ?? '') === 'pengunjung';
$idUser = $login ? (int)($_SESSION['user_id'] ?? 0) : 0;

$q = mysqli_query($koneksi, "
    SELECT u.id_user, u.rating, u.komentar, u.tgl_ulasan, t.username, t.foto
    FROM tabel_ulasan u
    JOIN tabel_user t ON t.id_user = u.id_user
    ORDER BY u.tgl_ulasan DESC, u.id_ulasan DESC
");
if (!$q) respons(false, 'Gagal memuat ulasan: ' . mysqli_error($koneksi));

$data = [];
$ulasanSaya = null;

while ($r = mysqli_fetch_assoc($q)) {
    $milikSaya = ($idUser > 0 && (int)$r['id_user'] === $idUser);

    if ($milikSaya) {
        $ulasanSaya = ['rating' => (int)$r['rating'], 'komentar' => $r['komentar']];
    }

    $data[] = [
        'username'   => $r['username'],
        'foto'       => !empty($r['foto']) ? '/ProyekTI1/Gambar/profile/' . rawurlencode($r['foto']) : '',
        'rating'     => max(0, min(5, (int)$r['rating'])),
        'komentar'   => $r['komentar'],
        'tanggal'    => date('m/d/y', strtotime($r['tgl_ulasan'])),   // contoh: 07/22/26
        'milik_saya' => $milikSaya
    ];
}

respons(true, 'OK', [
    'login'       => $login,
    'ulasan_saya' => $ulasanSaya,
    'data'        => $data
]);