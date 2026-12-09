<?php

require_once __DIR__ . '/../../config/koneksi.php';


/* =====================================================
   CEK METHOD
===================================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header(
        "Location: ../ad_index.php?page=dt_informasikamar"
    );

    exit;
}


/* =====================================================
   AMBIL DATA
===================================================== */

$nama_tipe =
    trim($_POST['nama_tipe'] ?? '');

$deskripsi =
    trim($_POST['deskripsi'] ?? '');

$harga_non_breakfast =
    trim($_POST['harga_non_breakfast'] ?? '');

$harga_breakfast =
    trim($_POST['harga_breakfast'] ?? '');

$kapasitas =
    trim($_POST['kapasitas'] ?? '');


/* =====================================================
   VALIDASI
===================================================== */

if (
    empty($nama_tipe) ||
    empty($deskripsi) ||
    $harga_non_breakfast === '' ||
    $harga_breakfast === '' ||
    empty($kapasitas)
) {

    echo popupSiap() . "<script>

        popupAlert('Semua data tipe kamar wajib diisi!', '../ad_index.php?page=dt_informasikamar');

    </script>";

    exit;
}


if (
    !is_numeric($harga_non_breakfast) ||
    $harga_non_breakfast < 0 ||
    !is_numeric($harga_breakfast) ||
    $harga_breakfast < 0
) {

    echo popupSiap() . "<script>

        popupAlert('Harga kamar tidak valid!', '../ad_index.php?page=dt_informasikamar');

    </script>";

    exit;
}


/* =====================================================
   AMANKAN DATA
===================================================== */

$nama_aman =
    mysqli_real_escape_string(
        $koneksi,
        $nama_tipe
    );


$deskripsi_aman =
    mysqli_real_escape_string(
        $koneksi,
        $deskripsi
    );


$harga_non_breakfast_aman =
    (float) $harga_non_breakfast;

$harga_breakfast_aman =
    (float) $harga_breakfast;


$kapasitas_aman =
    mysqli_real_escape_string(
        $koneksi,
        $kapasitas
    );


/* =====================================================
   UPLOAD FOTO
===================================================== */

$nama_foto = '';


if (
    isset($_FILES['foto_kamar']) &&
    $_FILES['foto_kamar']['error'] !== UPLOAD_ERR_NO_FILE
) {

    if (
        $_FILES['foto_kamar']['error']
        !== UPLOAD_ERR_OK
    ) {

        echo popupSiap() . "<script>

            popupAlert('Foto gagal diupload!', '../ad_index.php?page=dt_informasikamar');

        </script>";

        exit;
    }


    $nama_asli =
        $_FILES['foto_kamar']['name'];

    $tmp_file =
        $_FILES['foto_kamar']['tmp_name'];

    $ukuran =
        $_FILES['foto_kamar']['size'];


    $ekstensi =
        strtolower(
            pathinfo(
                $nama_asli,
                PATHINFO_EXTENSION
            )
        );


    $ekstensi_valid = [
        'jpg',
        'jpeg',
        'png',
        'webp'
    ];


    if (
        !in_array(
            $ekstensi,
            $ekstensi_valid
        )
    ) {

        echo popupSiap() . "<script>

            popupAlert('Format foto harus JPG, JPEG, PNG, atau WEBP!', '../ad_index.php?page=dt_informasikamar');

        </script>";

        exit;
    }


    if (
        $ukuran > 10 * 1024 * 1024
    ) {

        echo popupSiap() . "<script>

            popupAlert('Ukuran foto maksimal 2 MB!', '../ad_index.php?page=dt_informasikamar');

        </script>";

        exit;
    }


    /* Folder foto kamar */

    $folder = __DIR__ . '/../../Gambar/kamar/';


    if (!is_dir($folder)) {

        mkdir(
            $folder,
            0777,
            true
        );
    }


    /* Nama file unik */

    $nama_foto =
        "KAMAR_" .
        time() .
        "_" .
        uniqid() .
        "." .
        $ekstensi;


    /* Upload */

    if (
        !move_uploaded_file(
            $tmp_file,
            $folder . $nama_foto
        )
    ) {

        echo popupSiap() . "<script>

            popupAlert('Foto gagal disimpan!', '../ad_index.php?page=dt_informasikamar');

        </script>";

        exit;
    }
}


/* =====================================================
   SIMPAN DATA
===================================================== */

$nama_foto_aman =
    mysqli_real_escape_string(
        $koneksi,
        $nama_foto
    );


$query = mysqli_query(
    $koneksi,

    "INSERT INTO tabel_tipekamar
    (
        nama_tipe,
        deskripsi,
        harga_non_breakfast,
        harga_breakfast,
        kapasitas,
        foto_kamar
    )
    VALUES
    (
        '$nama_aman',
        '$deskripsi_aman',
        '$harga_non_breakfast_aman',
        '$harga_breakfast_aman',
        '$kapasitas_aman',
        '$nama_foto_aman'
    )"
);


/* =====================================================
   HASIL
===================================================== */

if ($query) {

    echo popupSiap() . "<script>

        popupAlert('Tipe kamar berhasil ditambahkan!', '../ad_index.php?page=dt_informasikamar');

    </script>";

    exit;

} else {


    /* Hapus foto kalau database gagal */

    if (
        !empty($nama_foto) &&
        file_exists(
            __DIR__ . '/../../Gambar/kamar/' .
            $nama_foto
        )
    ) {

        unlink(
            "../Gambar/kamar/" .
            $nama_foto
        );
    }


    echo popupSiap() . "<script>

        popupAlert('Tipe kamar gagal ditambahkan: " .
            addslashes(
                mysqli_error($koneksi)
            ) .
            "', '../ad_index.php?page=dt_informasikamar');

    </script>";

    exit;
}

?>