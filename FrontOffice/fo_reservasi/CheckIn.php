
<?php

include "../config/koneksi.php";

// =====================================================
// AMBIL ID RESERVASI
// =====================================================

$id_reservasi = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($id_reservasi <= 0) {
    echo popupSiap() . "<script>
        popupAlert('Data reservasi tidak ditemukan!', '../fo_index.php?page=dtReservasi');
    </script>";
    exit;
}

// =====================================================
// CEK DATA RESERVASI
// =====================================================

$query = mysqli_query(
    $koneksi,
    "SELECT
        id_reservasi,
        kode_reservasi,
        status_pemesanan,
        status_checkin
     FROM tabel_reservasi
     WHERE id_reservasi = $id_reservasi"
);

if (!$query || mysqli_num_rows($query) == 0) {
    echo popupSiap() . "<script>
        popupAlert('Data reservasi tidak ditemukan!', '../fo_index.php?page=dtReservasi');
    </script>";
    exit;
}

$reservasi = mysqli_fetch_assoc($query);

// =====================================================
// CEK STATUS CHECK-IN
// =====================================================

if ($reservasi['status_checkin'] === 'Sudah Check In') {
    echo popupSiap() . "<script>
        popupAlert('Reservasi ini sudah melakukan check-in!', '../fo_index.php?page=detailReservasi&id=$id_reservasi');
    </script>";
    exit;
}

// =====================================================
// CEK KETERKAITAN KAMAR
// =====================================================

$queryKamar = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total_kamar
     FROM tabel_detailreservasi
     WHERE id_reservasi = $id_reservasi"
);

if (!$queryKamar) {
    echo popupSiap() . "<script>
        popupAlert('Gagal memeriksa data kamar!', -1);
    </script>";
    exit;
}

$dataKamar = mysqli_fetch_assoc($queryKamar);

if ((int) $dataKamar['total_kamar'] <= 0) {
    echo popupSiap() . "<script>
        popupAlert('Reservasi belum memiliki kamar yang terhubung!', -1);
    </script>";
    exit;
}

// =====================================================
// PROSES CHECK-IN DAN UPDATE STATUS KAMAR
// =====================================================

mysqli_begin_transaction($koneksi);

try {

    // Update status check-in reservasi
    $updateReservasi = mysqli_query(
        $koneksi,
        "UPDATE tabel_reservasi
         SET status_checkin = 'Sudah Check In'
         WHERE id_reservasi = $id_reservasi
         AND status_checkin != 'Sudah Check In'"
    );

    if (!$updateReservasi || mysqli_affected_rows($koneksi) != 1) {
        throw new Exception("Gagal memperbarui status check-in.");
    }

    // Update seluruh kamar yang terhubung dengan reservasi
    $updateKamar = mysqli_query(
        $koneksi,
        "UPDATE tabel_detailkamar dk
         INNER JOIN tabel_detailreservasi dr
             ON dk.id_detail = dr.id_detail
         SET dk.status_kamar = 'Terisi'
         WHERE dr.id_reservasi = $id_reservasi"
    );

    if (!$updateKamar) {
        throw new Exception("Gagal memperbarui status kamar: " . mysqli_error($koneksi));
    }

    // Simpan kedua perubahan
    mysqli_commit($koneksi);

    echo popupSiap() . "<script>
        popupAlert(
            'Check-in berhasil!\\n\\nKode Reservasi: {$reservasi['kode_reservasi']}\\nStatus kamar berhasil diperbarui menjadi Terisi.',
            '/ProyekTI1/FrontOffice/fo_index.php?page=detailReservasi&id=$id_reservasi'
        );
    </script>";

} catch (Exception $e) {

    mysqli_rollback($koneksi);

    $pesan = addslashes($e->getMessage());

    echo popupSiap() . "<script>
        popupAlert('Proses check-in gagal: $pesan', -1);
    </script>";
}

exit;

?>
