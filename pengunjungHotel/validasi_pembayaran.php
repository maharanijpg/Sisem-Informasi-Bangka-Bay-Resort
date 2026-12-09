<?php

require_once __DIR__ . '/../config/koneksi.php';

$id = $_GET['id'] ?? '';

if (empty($id)) {

    echo popupSiap() . "<script>
            popupAlert('ID reservasi tidak ditemukan.', 'pembayaran.php');
          </script>";

    exit;
}


// Ambil data reservasi
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM reservasi
     WHERE id_reservasi = '$id'"
);

if (!$query || mysqli_num_rows($query) == 0) {

    echo popupSiap() . "<script>
            popupAlert('Data reservasi tidak ditemukan.', 'pembayaran.php');
          </script>";

    exit;
}

$data = mysqli_fetch_assoc($query);


// Cek apakah pembayaran memang menunggu verifikasi
if ($data['status_pembayaran'] != 'Menunggu Verifikasi') {

    echo popupSiap() . "<script>
            popupAlert('Pembayaran ini sudah divalidasi.', 'pembayaran.php');
          </script>";

    exit;
}


// Validasi pembayaran
$update = mysqli_query(
    $koneksi,

    "UPDATE reservasi
     SET status_pembayaran = 'Lunas'
     WHERE id_reservasi = '$id'"
);


// Cek hasil update
if ($update) {

    echo popupSiap() . "<script>
            popupAlert('Pembayaran berhasil divalidasi dan status menjadi Lunas.', 'pembayaran.php');
          </script>";

} else {

    echo popupSiap() . "<script>
            popupAlert('Gagal memvalidasi pembayaran.', 'pembayaran.php');
          </script>";
}

?>