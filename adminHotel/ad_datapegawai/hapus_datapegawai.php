<?php

require_once __DIR__ . '/../../config/koneksi.php';

if (isset($_POST['hapus_pegawai'])) {

    $id = (int) $_POST['id_pegawai'];


    $query = mysqli_query(
        $koneksi,

        "DELETE FROM tabel_dtpegawai
         WHERE id_pegawai = $id"
    );


    if ($query) {

        echo popupSiap() . "<script>
            popupAlert('Data pegawai berhasil dihapus.', '../ad_index.php?page=dt_datapegawai');
        </script>";

    } else {

        echo popupSiap() . "<script>
            popupAlert('Data pegawai gagal dihapus.', -1);
        </script>";

    }

}

?>