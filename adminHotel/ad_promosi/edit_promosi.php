<?php

include "../config/koneksi.php";


// =====================================================
// CEK METHOD
// =====================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: ../ad_index.php?page=dt_promosi");
    exit;
}


// =====================================================
// AMBIL DATA
// =====================================================

$id_promosi = (int) ($_POST['id_promosi'] ?? 0);

$nama_promosi = trim($_POST['nama_promosi'] ?? '');
$deskripsi    = trim($_POST['deskripsi'] ?? '');
$diskon       = trim($_POST['diskon'] ?? '');
$status       = trim($_POST['status'] ?? 'Aktif');


// =====================================================
// CEK ID
// =====================================================

if ($id_promosi <= 0) {

    echo popupSiap() . "<script>

        popupAlert('Data promosi tidak valid!', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;
}


// =====================================================
// VALIDASI
// =====================================================

if (
    empty($nama_promosi) ||
    empty($deskripsi) ||
    $diskon === ''
) {

    echo popupSiap() . "<script>

        popupAlert('Semua data promosi wajib diisi!', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;
}


if (
    !is_numeric($diskon) ||
    $diskon < 0 ||
    $diskon > 100
) {

    echo popupSiap() . "<script>

        popupAlert('Diskon harus berupa angka antara 0 sampai 100!', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;
}


// =====================================================
// AMANKAN DATA
// =====================================================

$nama_aman = mysqli_real_escape_string(
    $koneksi,
    $nama_promosi
);

$deskripsi_aman = mysqli_real_escape_string(
    $koneksi,
    $deskripsi
);

$diskon_aman = (float) $diskon;

$status_aman = mysqli_real_escape_string(
    $koneksi,
    $status
);


// =====================================================
// AMBIL FOTO LAMA
// =====================================================

$query_lama = mysqli_query(
    $koneksi,
    "SELECT foto
     FROM tabel_promosi
     WHERE id_promosi = '$id_promosi'"
);


if (!$query_lama || mysqli_num_rows($query_lama) === 0) {

    echo popupSiap() . "<script>

        popupAlert('Data promosi tidak ditemukan!', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;
}


$data_lama = mysqli_fetch_assoc($query_lama);

$foto_lama = $data_lama['foto'];


// =====================================================
// UPLOAD FOTO BARU
// =====================================================

$nama_foto = $foto_lama;

if (
    isset($_FILES['foto']) &&
    $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
) {

    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {

        echo popupSiap() . "<script>

            popupAlert('Foto gagal diupload!', '../ad_index.php?page=dt_promosi');

        </script>";

        exit;
    }


    $nama_asli = $_FILES['foto']['name'];

    $tmp_file = $_FILES['foto']['tmp_name'];

    $ukuran = $_FILES['foto']['size'];


    // -------------------------------------------------
    // CEK EKSTENSI
    // -------------------------------------------------

    $ekstensi = strtolower(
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


    if (!in_array($ekstensi, $ekstensi_valid)) {

        echo popupSiap() . "<script>

            popupAlert('Format foto harus JPG, JPEG, PNG, atau WEBP!', '../ad_index.php?page=dt_promosi');

        </script>";

        exit;
    }


    // -------------------------------------------------
    // CEK UKURAN
    // -------------------------------------------------

    if ($ukuran > 10 * 1024 * 1024) {

        echo popupSiap() . "<script>

            popupAlert('Ukuran foto maksimal 10 MB!', '../ad_index.php?page=dt_promosi');

        </script>";

        exit;
    }


    // -------------------------------------------------
    // FOLDER
    // -------------------------------------------------

    $folder = "../Gambar/promosi/";


    if (!is_dir($folder)) {

        mkdir(
            $folder,
            0777,
            true
        );
    }


    // -------------------------------------------------
    // NAMA FOTO BARU
    // -------------------------------------------------

    $nama_foto =
        "promo_" .
        time() .
        "_" .
        uniqid() .
        "." .
        $ekstensi;


    // -------------------------------------------------
    // UPLOAD
    // -------------------------------------------------

    if (
        !move_uploaded_file(
            $tmp_file,
            $folder . $nama_foto
        )
    ) {

        echo popupSiap() . "<script>

            popupAlert('Foto gagal disimpan!', '../ad_index.php?page=dt_promosi');

        </script>";

        exit;
    }
}


// =====================================================
// UPDATE DATABASE
// =====================================================

$nama_foto_aman = mysqli_real_escape_string(
    $koneksi,
    $nama_foto
);


$query = mysqli_query(
    $koneksi,
    "UPDATE tabel_promosi
     SET
        nama_promosi = '$nama_aman',
        deskripsi = '$deskripsi_aman',
        diskon = '$diskon_aman',
        foto = '$nama_foto_aman',
        status = '$status_aman'
     WHERE id_promosi = '$id_promosi'"
);


// =====================================================
// HASIL UPDATE
// =====================================================

if ($query) {

    // Hapus foto lama kalau berhasil diganti
    if (
        !empty($foto_lama) &&
        $foto_lama !== $nama_foto &&
        file_exists("../Gambar/promosi/" . $foto_lama)
    ) {

        unlink(
            "../Gambar/promosi/" . $foto_lama
        );
    }


    echo popupSiap() . "<script>

        popupAlert('Promosi berhasil diperbarui!', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;

} else {

    // Kalau update gagal dan ada foto baru,
    // hapus foto baru agar tidak jadi file sampah.

    if (
        $nama_foto !== $foto_lama &&
        file_exists("../Gambar/promosi/" . $nama_foto)
    ) {

        unlink(
            "../Gambar/promosi/" . $nama_foto
        );
    }


    echo popupSiap() . "<script>

        popupAlert('Promosi gagal diperbarui: " .
            addslashes(mysqli_error($koneksi)) .
            "', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;
}

?>