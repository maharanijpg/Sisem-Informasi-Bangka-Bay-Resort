<?php

include "../config/koneksi.php";


// =====================================================
// AMBIL ID RESERVASI
// =====================================================

$id_reservasi = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;


// =====================================================
// VALIDASI ID
// =====================================================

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
    check_in,
    check_out,
    status_bayar,
    status_pemesanan,
    status_checkin
     FROM tabel_reservasi
     WHERE id_reservasi = $id_reservasi"
);


if (mysqli_num_rows($query) == 0) {

    echo popupSiap() . "<script>
        popupAlert('Data reservasi tidak ditemukan!', '../fo_index.php?page=dtReservasi');
    </script>";

    exit;
}


$reservasi = mysqli_fetch_assoc($query);


// =====================================================
// CEK STATUS CHECK-IN
// =====================================================

if (
    strtolower(trim($reservasi['status_bayar'])) !== 'lunas' ||
    $reservasi['status_pemesanan'] !== 'Check In' ||
    $reservasi['status_checkin'] !== 'Sudah Check In'
) {

    echo popupSiap() . "<script>
        popupAlert(
            'Reservasi belum memenuhi syarat check-out!',
            '../fo_index.php?page=detailReservasi&id=$id_reservasi'
        );
    </script>";

    exit;
}


// =====================================================
// CEK SUDAH CHECK-OUT
// =====================================================

if ($reservasi['status_checkin'] === 'Sudah Check Out') {

    echo popupSiap() . "<script>
        popupAlert('Reservasi ini sudah melakukan check-out!', '../fo_index.php?page=detailReservasi&id=$id_reservasi');
    </script>";

    exit;
}



 // =====================================================
 // PROSES CHECK-OUT
 // =====================================================

 mysqli_begin_transaction($koneksi);

 try {

     // Update status reservasi
     $update = mysqli_query(
         $koneksi,
         "UPDATE tabel_reservasi
          SET
              status_checkin = 'Sudah Check Out',
              status_pemesanan = 'Check Out'
          WHERE id_reservasi = $id_reservasi"
     );

     if (!$update) {
         throw new Exception("Gagal memperbarui status reservasi.");
     }

     // Update status seluruh kamar yang terhubung
     $updateKamar = mysqli_query(
         $koneksi,
         "UPDATE tabel_detailkamar dk
          INNER JOIN tabel_detailreservasi dr
              ON dk.id_detail = dr.id_detail

          SET dk.status_kamar = CASE

              WHEN EXISTS (
                  SELECT 1
                  FROM tabel_detailreservasi dr2
                  INNER JOIN tabel_reservasi r2
                      ON dr2.id_reservasi = r2.id_reservasi
                  WHERE dr2.id_detail = dk.id_detail
                    AND r2.id_reservasi != $id_reservasi
                    AND r2.status_bayar = 'Lunas'
                    AND r2.status_pemesanan = 'Check In'
                    AND r2.status_checkin = 'Sudah Check In'
              ) THEN 'Terisi'

              WHEN EXISTS (
                  SELECT 1
                  FROM tabel_detailreservasi dr2
                  INNER JOIN tabel_reservasi r2
                      ON dr2.id_reservasi = r2.id_reservasi
                  WHERE dr2.id_detail = dk.id_detail
                    AND r2.id_reservasi != $id_reservasi
                    AND r2.status_bayar = 'Lunas'
                    AND r2.status_pemesanan = 'Dikonfirmasi'
                    AND r2.status_checkin = 'Belum Check In'
              ) THEN 'Dipesan'

              ELSE 'Tersedia'

          END

          WHERE dr.id_reservasi = $id_reservasi"
     );

     if (!$updateKamar) {
         throw new Exception(
             "Gagal memperbarui status kamar: " . mysqli_error($koneksi)
         );
     }

     mysqli_commit($koneksi);

     echo popupSiap() . "<script>
         popupAlert(
             'Check-out berhasil!\\n\\nKode Reservasi: {$reservasi['kode_reservasi']}\\nStatus kamar berhasil diperbarui.',
             '/ProyekTI1/FrontOffice/fo_index.php?page=detailReservasi&id=$id_reservasi'
         );
     </script>";

 } catch (Exception $e) {

     mysqli_rollback($koneksi);

     $pesan = addslashes($e->getMessage());

     echo popupSiap() . "<script>
         popupAlert('Proses check-out gagal: $pesan', -1);
     </script>";
 }

 exit;

?>