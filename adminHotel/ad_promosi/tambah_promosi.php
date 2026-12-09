<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['is_login']) ||
    $_SESSION['is_login'] !== true ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: ../../login.php");
    exit;
}

include __DIR__ . "/../../config/koneksi.php";
$folder_foto = __DIR__ . "/../../Gambar/promosi/";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../ad_index.php?page=dt_promosi");
    exit;
}

$nama_promosi = trim($_POST['nama_promosi'] ?? '');
$deskripsi    = trim($_POST['deskripsi'] ?? '');
$diskon       = trim($_POST['diskon'] ?? '');
$status       = trim($_POST['status'] ?? 'Aktif');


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


if (!is_numeric($diskon) || $diskon < 0 || $diskon > 100) {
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
// UPLOAD FOTO
// =====================================================

$nama_foto = '';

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
    $tmp_file  = $_FILES['foto']['tmp_name'];
    $ukuran    = $_FILES['foto']['size'];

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


    if ($ukuran > 10 * 1024 * 1024) {

        echo popupSiap() . "<script>
            popupAlert('Ukuran foto maksimal 2 MB!', '../ad_index.php?page=dt_promosi');
        </script>";

        exit;
    }


    // Folder foto promosi

    if (!is_dir($folder_foto)) {

        mkdir(
            $folder,
            0777,
            true
        );
    }


    // Nama file unik
    $nama_foto =
        "promo_" .
        time() .
        "_" .
        uniqid() .
        "." .
        $ekstensi;


    if (
        !move_uploaded_file(
            $tmp_file,
            $folder_foto . $nama_foto
        )
    ) {

        echo popupSiap() . "<script>
            popupAlert('Foto gagal disimpan!', '../ad_index.php?page=dt_promosi');
        </script>";

        exit;
    }
}


// =====================================================
// SIMPAN DATA PROMOSI
// =====================================================

$nama_foto_aman = mysqli_real_escape_string(
    $koneksi,
    $nama_foto
);


$query = mysqli_query(
    $koneksi,
    "INSERT INTO tabel_promosi
    (
        nama_promosi,
        deskripsi,
        diskon,
        foto,
        status
    )
    VALUES
    (
        '$nama_aman',
        '$deskripsi_aman',
        '$diskon_aman',
        '$nama_foto_aman',
        '$status_aman'
    )"
);


if ($query) {

    echo popupSiap() . "<script>

        popupAlert('Promosi berhasil ditambahkan!', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;

} else {

    // Kalau database gagal, hapus foto
    if (
        !empty($nama_foto) &&
        file_exists($folder_foto . $nama_foto)
    ) {
        unlink($folder_foto . $nama_foto);
    }


    echo popupSiap() . "<script>

        popupAlert('Promosi gagal ditambahkan: " .
            addslashes(mysqli_error($koneksi)) .
            "', '../ad_index.php?page=dt_promosi');

    </script>";

    exit;
}
?>