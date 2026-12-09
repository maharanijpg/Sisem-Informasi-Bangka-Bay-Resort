<?php

require_once __DIR__ . '/../../config/koneksi.php';

if (isset($_POST['simpan'])) {

    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email   = mysqli_real_escape_string($koneksi, $_POST['email']);
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $posisi  = mysqli_real_escape_string($koneksi, $_POST['posisi']);
    $nohp    = mysqli_real_escape_string($koneksi, $_POST['nohp']);


    $query = mysqli_query(
        $koneksi,

        "INSERT INTO tabel_dtpegawai
        (
            nama,
            email,
            alamat,
            posisi,
            nohp
        )
        VALUES
        (
            '$nama',
            '$email',
            '$alamat',
            '$posisi',
            '$nohp'
        )"
    );


    if ($query) {

        echo popupSiap() . "<script>
            popupAlert('Data pegawai berhasil ditambahkan.', '../ad_index.php?page=dt_datapegawai');
        </script>";

    } else {

        echo popupSiap() . "<script>
            popupAlert('Data pegawai gagal ditambahkan.', -1);
        </script>";

    }

}

?>