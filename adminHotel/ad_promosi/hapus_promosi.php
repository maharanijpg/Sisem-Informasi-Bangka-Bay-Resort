<?php

include "../config/koneksi.php";


// =====================================================
// CEK ID
// =====================================================

$id_promosi = isset($_POST['id_promosi'])
    ? (int) $_POST['id_promosi']
    : 0;


if ($id_promosi <= 0) {

    echo popupSiap() . "<script>

        popupAlert('ID promosi tidak valid!', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;
}


// =====================================================
// AMBIL DATA PROMOSI
// =====================================================

$query_data = mysqli_query(
    $koneksi,
    "SELECT foto
     FROM tabel_promosi
     WHERE id_promosi = '$id_promosi'"
);


if (!$query_data) {

    die(
        "Query gagal: " .
        mysqli_error($koneksi)
    );
}


$data = mysqli_fetch_assoc($query_data);


if (!$data) {

    echo popupSiap() . "<script>

        popupAlert('Data promosi tidak ditemukan!', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;
}


// =====================================================
// HAPUS DATA DARI DATABASE
// =====================================================

$hapus = mysqli_query(
    $koneksi,
    "DELETE FROM tabel_promosi
     WHERE id_promosi = '$id_promosi'"
);


if ($hapus) {


    // =================================================
    // HAPUS FOTO
    // =================================================

    if (!empty($data['foto'])) {

        $file_foto =
            "../Gambar/promosi/" .
            $data['foto'];


        if (file_exists($file_foto)) {

            unlink($file_foto);
        }
    }


    echo popupSiap() . "<script>

        popupAlert('Promosi berhasil dihapus!', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;

} else {

    echo popupSiap() . "<script>

        popupAlert('Promosi gagal dihapus: " .
            addslashes(mysqli_error($koneksi)) .
            "', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;
}
?>