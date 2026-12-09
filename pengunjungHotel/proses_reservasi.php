<?php

require_once __DIR__ . '/../config/koneksi.php';


// ==============================
// AMBIL DATA DARI KONFIRMASI
// ==============================

$nama = $_POST['nama'] ?? '';
$telepon = $_POST['telepon'] ?? '';
$tanggal_pengajuan = $_POST['tanggal_pengajuan'] ?? '';
$tipe_kamar = $_POST['tipe_kamar'] ?? '';
$jumlah_kamar = $_POST['jumlah_kamar'] ?? 0;
$dewasa = $_POST['dewasa'] ?? 0;
$anak = $_POST['anak'] ?? 0;
$check_in = $_POST['check_in'] ?? '';
$check_out = $_POST['check_out'] ?? '';
$pembayaran = $_POST['pembayaran'] ?? '';
$harga_kamar = $_POST['harga_kamar'] ?? 0;
$total_pesanan = $_POST['total_pesanan'] ?? 0;


// ==============================
// STATUS AWAL
// ==============================

$status_reservasi = "Menunggu Konfirmasi";

if ($pembayaran == "Transfer") {

    $status_pembayaran = "Menunggu Verifikasi";

} else {

    $status_pembayaran = "Belum Dibayar";
}


// ==============================
// UPLOAD BUKTI PEMBAYARAN
// ==============================

$nama_bukti = null;

if ($pembayaran == "Transfer") {

    if (
        isset($_FILES['bukti_pembayaran']) &&
        $_FILES['bukti_pembayaran']['error'] == 0
    ) {

        $folder = __DIR__ . "/uploads_bukti/";

        // Membuat folder uploads jika belum ada
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama_bukti =
            time() . "_" .
            basename($_FILES['bukti_pembayaran']['name']);

        $lokasi_bukti = $folder . $nama_bukti;

        move_uploaded_file(
            $_FILES['bukti_pembayaran']['tmp_name'],
            $lokasi_bukti
        );

    } else {

        echo popupSiap() . "<script>
                popupAlert('Bukti pembayaran belum diupload.', -1);
              </script>";

        exit;
    }
}


// ==============================
// SIMPAN KE DATABASE
// ==============================

$query = mysqli_query(
    $koneksi,

    "INSERT INTO reservasi
    (
        nama,
        telepon,
        tanggal_pengajuan,
        tipe_kamar,
        jumlah_kamar,
        dewasa,
        anak,
        check_in,
        check_out,
        pembayaran,
        status_pembayaran,
        status_reservasi,
        total_pesanan
    )

    VALUES
    (
        '$nama',
        '$telepon',
        '$tanggal_pengajuan',
        '$tipe_kamar',
        '$jumlah_kamar',
        '$dewasa',
        '$anak',
        '$check_in',
        '$check_out',
        '$pembayaran',
        '$status_pembayaran',
        '$status_reservasi',
        '$total_pesanan'
    )"
);


// ==============================
// CEK HASIL
// ==============================

if ($query) {

    echo popupSiap() . "<script>

            popupAlert('Reservasi berhasil dikirim.', 'riwayat.php');

          </script>";

    exit;

} else {

    echo "Gagal menyimpan reservasi.";

    echo "<br><br>";

    echo "Error : " . mysqli_error($koneksi);

}

?>