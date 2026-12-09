<?php

include "../config/koneksi.php";

header('Content-Type: application/json; charset=utf-8');

$sql = "
    SELECT
        p.id_pembayaran,
        p.id_reservasi,
        p.tgl_bayar,
        p.metode_byr,
        p.bukti_bayar,
        p.status_bayar,
        r.kode_reservasi,
        r.nama_pemesan
    FROM tabel_pembayaran p
    INNER JOIN tabel_reservasi r
        ON p.id_reservasi = r.id_reservasi
    WHERE p.id_pembayaran = (
        SELECT MAX(p2.id_pembayaran)
        FROM tabel_pembayaran p2
        WHERE p2.id_reservasi = p.id_reservasi
    )
    ORDER BY p.id_pembayaran DESC
";

$query = mysqli_query($koneksi, $sql);

if (!$query) {

    echo json_encode([
        'berhasil' => false,
        'pesan' => 'Gagal mengambil data pembayaran.'
    ]);

    exit;
}

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode([
    'berhasil' => true,
    'data' => $data
]);