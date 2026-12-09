<?php

require_once __DIR__ . '/../../config/koneksi.php';

if (isset($_POST['edit_pegawai'])) {

    $id      = (int) $_POST['id_pegawai'];

    $nama    = mysqli_real_escape_string(
        $koneksi,
        $_POST['nama']
    );

    $email   = mysqli_real_escape_string(
        $koneksi,
        $_POST['email']
    );

    $alamat  = mysqli_real_escape_string(
        $koneksi,
        $_POST['alamat']
    );

    $posisi  = mysqli_real_escape_string(
        $koneksi,
        $_POST['posisi']
    );

    $nohp    = mysqli_real_escape_string(
        $koneksi,
        $_POST['nohp']
    );


    $query = mysqli_query(
        $koneksi,

        "UPDATE tabel_dtpegawai

         SET
            nama = '$nama',
            email = '$email',
            alamat = '$alamat',
            posisi = '$posisi',
            nohp = '$nohp'

         WHERE
            id_pegawai = $id"
    );


    if ($query) {

        echo popupSiap() . "<script>
            popupAlert('Data pegawai berhasil diperbarui.', '../ad_index.php?page=dt_datapegawai');
        </script>";

    } else {

        echo popupSiap() . "<script>
            popupAlert('Data pegawai gagal diperbarui.', -1);
        </script>";

    }

}

?>