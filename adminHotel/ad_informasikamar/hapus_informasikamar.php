<?php

require_once __DIR__ . '/../../config/koneksi.php';

/* =====================================================
   CEK ID
===================================================== */

$id_tipekamar =
    isset($_POST['id_tipekamar'])
    ? (int) $_POST['id_tipekamar']
    : 0;


if (
    $id_tipekamar <= 0
) {

    echo popupSiap() . "<script>

        popupAlert('ID tipe kamar tidak valid!', '../ad_index.php?page=dt_informasikamar');

    </script>";

    exit;
}


/* =====================================================
   AMBIL DATA KAMAR
===================================================== */

$query_data =
    mysqli_query(
        $koneksi,

        "SELECT foto_kamar
         FROM tabel_tipekamar
         WHERE id_tipekamar =
         '$id_tipekamar'"
    );


if (!$query_data) {

    die(
        "Query gagal: " .
        mysqli_error($koneksi)
    );
}


$data =
    mysqli_fetch_assoc(
        $query_data
    );


if (!$data) {

    echo popupSiap() . "<script>

        popupAlert('Data tipe kamar tidak ditemukan!', '../ad_index.php?page=dt_informasikamar');

    </script>";

    exit;
}


/* =====================================================
   CEK KETERKAITAN DATA KAMAR
===================================================== */

$cek_kamar = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM tabel_detailkamar
     WHERE id_tipekamar = '$id_tipekamar'"
);

if (!$cek_kamar) {
    die("Query pengecekan kamar gagal: " . mysqli_error($koneksi));
}

$hasil_cek = mysqli_fetch_assoc($cek_kamar);
$jumlah_kamar = (int) $hasil_cek['total'];

if ($jumlah_kamar > 0) {

    echo popupSiap() . "<script>
        popupAlert(
            'Tipe kamar tidak dapat dihapus karena masih memiliki data kamar yang terpakai.',
            '../ad_index.php?page=dt_informasikamar'
        );
    </script>";

    exit;
}

/* =====================================================
   HAPUS DATA TIPE KAMAR
===================================================== */

$hapus = mysqli_query(
    $koneksi,
    "DELETE FROM tabel_tipekamar
     WHERE id_tipekamar = '$id_tipekamar'"
);


if ($hapus) {


    /* =================================================
       HAPUS FOTO
    ================================================= */

    if (
        !empty($data['foto_kamar'])
    ) {

        $file_foto =
            "../Gambar/kamar/" .
            $data['foto_kamar'];


        if (
            file_exists($file_foto)
        ) {

            unlink($file_foto);
        }
    }


    echo popupSiap() . "<script>

        popupAlert('Tipe kamar berhasil dihapus!', '../ad_index.php?page=dt_informasikamar');

    </script>";

    exit;

} else {


    echo popupSiap() . "<script>

        popupAlert('Tipe kamar gagal dihapus: " .
            addslashes(
                mysqli_error($koneksi)
            ) .
            "', '../ad_index.php?page=dt_informasikamar');

    </script>";

    exit;
}

?>