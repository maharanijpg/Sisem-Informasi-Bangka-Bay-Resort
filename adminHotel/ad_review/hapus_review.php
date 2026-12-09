<?php

require_once __DIR__ . '/../../config/koneksi.php';


/* =====================================================
   CEK REQUEST
===================================================== */

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !isset($_POST['id_ulasan']) ||
    !is_numeric($_POST['id_ulasan'])
) {

    echo popupSiap() . "<script>
        popupAlert('Data ulasan tidak valid.', -1);
    </script>";

    exit;
}


$id_ulasan = (int) $_POST['id_ulasan'];


/* =====================================================
   CEK DATA ULASAN
===================================================== */

$cek = mysqli_query(
    $koneksi,
    "SELECT id_ulasan
     FROM tabel_ulasan
     WHERE id_ulasan = $id_ulasan
     LIMIT 1"
);


if (!$cek) {

    die(
        "Query gagal: " .
        mysqli_error($koneksi)
    );

}


if (mysqli_num_rows($cek) == 0) {

    echo popupSiap() . "<script>
        popupAlert('Data ulasan tidak ditemukan.', -1);
    </script>";

    exit;
}


/* =====================================================
   HAPUS ULASAN
===================================================== */

$hapus = mysqli_query(
    $koneksi,

    "DELETE FROM tabel_ulasan
     WHERE id_ulasan = $id_ulasan"
);


if (!$hapus) {

    die(
        "Gagal menghapus ulasan: " .
        mysqli_error($koneksi)
    );

}


/* =====================================================
   BERHASIL
===================================================== */

echo popupSiap() . "<script>

    popupAlert('Ulasan berhasil dihapus.', '../ad_index.php?page=dt_review');

</script>";

exit;

?>