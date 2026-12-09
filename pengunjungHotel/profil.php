<?php

// =====================================================
// SESSION
// =====================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../config/koneksi.php";


// =====================================================
// CEK LOGIN
// =====================================================

if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
    header("Location: /ProyekTI1/login.php");
    exit;
}


// =====================================================
// CEK ROLE
// =====================================================

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pengunjung') {
    header("Location: /ProyekTI1/login.php");
    exit;
}


// =====================================================
// AMBIL ID USER
// =====================================================

$id_user = $_SESSION['user_id'];


// =====================================================
// AMBIL DATA USER
// =====================================================

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM tabel_user WHERE id_user = '$id_user'"
);

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo popupSiap() . "<script>
            popupAlert('Data pengguna tidak ditemukan!', '/ProyekTI1/login.php');
          </script>";
    exit;
}


// =====================================================
// SIMPAN PERUBAHAN PROFIL
// =====================================================

if (isset($_POST['simpan_profil'])) {

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $no_hp    = trim($_POST['no_hp']);

    // Cek apakah ada perubahan data profil
    if (
        $username === $data['username'] &&
        $email === $data['email'] &&
        $no_hp === $data['no_hp']
    ) {

        echo popupSiap() . "<script>
                popupAlert('Belum ada perubahan data profil.', '/ProyekTI1/PengunjungHotel/profil.php');
              </script>";
        exit;
    }

    // Cek input kosong
    if (empty($username) || empty($email) || empty($no_hp)) {

        echo popupSiap() . "<script>
                popupAlert('Username, email, dan nomor HP tidak boleh kosong!', -1);
              </script>";
        exit;
    }


    // Cek username
    $cek_username = mysqli_query(
        $koneksi,
        "SELECT * FROM tabel_user
         WHERE username = '$username'
         AND id_user != '$id_user'"
    );

    if (!$cek_username) {
        die("Query cek username gagal: " . mysqli_error($koneksi));
    }


    if (mysqli_num_rows($cek_username) > 0) {

        echo popupSiap() . "<script>
                popupAlert('Username sudah digunakan!', -1);
              </script>";
        exit;
    }


    // Cek email
    $cek_email = mysqli_query(
        $koneksi,
        "SELECT * FROM tabel_user
         WHERE email = '$email'
         AND id_user != '$id_user'"
    );

    if (!$cek_email) {
        die("Query cek email gagal: " . mysqli_error($koneksi));
    }


    if (mysqli_num_rows($cek_email) > 0) {

        echo popupSiap() . "<script>
                popupAlert('Email sudah digunakan!', -1);
              </script>";
        exit;
    }


    // Update profil
    $update = mysqli_query(
        $koneksi,
        "UPDATE tabel_user
         SET username = '$username',
             email = '$email',
             no_hp = '$no_hp'
         WHERE id_user = '$id_user'"
    );


    if ($update) {

        $_SESSION['username'] = $username;

        echo popupSiap() . "<script>
                popupAlert('Profil berhasil diperbarui!', '/ProyekTI1/PengunjungHotel/profil.php');
              </script>";
        exit;

    } else {

        echo popupSiap() . "<script>
                popupAlert('Profil gagal diperbarui!', -1);
              </script>";
        exit;
    }
}


// =====================================================
// UPLOAD FOTO PROFIL
// =====================================================

if (isset($_POST['ubah_foto'])) {

    if (
        !isset($_FILES['foto']) ||
        $_FILES['foto']['error'] !== UPLOAD_ERR_OK
    ) {

        echo popupSiap() . "<script>
                popupAlert('Silakan pilih foto terlebih dahulu!', '/ProyekTI1/PengunjungHotel/profil.php');
              </script>";
        exit;
    }


    $nama_file   = $_FILES['foto']['name'];
    $tmp_file    = $_FILES['foto']['tmp_name'];
    $ukuran_file = $_FILES['foto']['size'];


    // Ambil ekstensi
    $ekstensi = strtolower(
        pathinfo($nama_file, PATHINFO_EXTENSION)
    );


    // Format yang diperbolehkan
    $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];


    if (!in_array($ekstensi, $ekstensi_valid)) {

        echo popupSiap() . "<script>
                popupAlert('Format foto harus JPG, JPEG, PNG, atau WEBP!', '/ProyekTI1/PengunjungHotel/profil.php');
              </script>";
        exit;
    }


    // Maksimal 2 MB
    if ($ukuran_file > 2 * 1024 * 1024) {

        echo popupSiap() . "<script>
                popupAlert('Ukuran foto maksimal 2 MB!', '/ProyekTI1/PengunjungHotel/profil.php');
              </script>";
        exit;
    }


    // Folder penyimpanan
    $folder = "../Gambar/profile/";


    // Buat folder jika belum ada
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }


    // Nama file baru
    $nama_baru = "user_" . $id_user . "_" . time() . "." . $ekstensi;


    // Upload foto
    if (move_uploaded_file($tmp_file, $folder . $nama_baru)) {


        // Hapus foto lama jika ada
        if (
            !empty($data['foto']) &&
            $data['foto'] !== 'profile.jpg'
        ) {

            $foto_lama = $folder . $data['foto'];

            if (file_exists($foto_lama)) {
                unlink($foto_lama);
            }
        }


        // Simpan nama foto ke database
        $update_foto = mysqli_query(
            $koneksi,
            "UPDATE tabel_user
             SET foto = '$nama_baru'
             WHERE id_user = '$id_user'"
        );


        if ($update_foto) {

            echo popupSiap() . "<script>
                    popupAlert('Foto profil berhasil diperbarui!', '/ProyekTI1/PengunjungHotel/profil.php');
                  </script>";
            exit;

        } else {

            echo popupSiap() . "<script>
                    popupAlert('Foto berhasil diupload tetapi gagal disimpan ke database!', '/ProyekTI1/PengunjungHotel/profil.php');
                  </script>";
            exit;
        }

    } else {

        echo popupSiap() . "<script>
                popupAlert('Foto gagal diupload!', '/ProyekTI1/PengunjungHotel/profil.php');
              </script>";
        exit;
    }
}


// =====================================================
// UBAH PASSWORD
// =====================================================

if (isset($_POST['ubah_password'])) {

    $password_lama       = trim($_POST['password_lama']);
    $password_baru       = trim($_POST['password_baru']);
    $konfirmasi_password = trim($_POST['konfirmasi_password']);


    // Cek input kosong
    if (
        empty($password_lama) ||
        empty($password_baru) ||
        empty($konfirmasi_password)
    ) {

        echo popupSiap() . "<script>
                popupAlert('Semua kolom password harus diisi!', -1);
              </script>";
        exit;
    }


    // Cek password lama
    if ($password_lama !== $data['password']) {

        echo popupSiap() . "<script>
                popupAlert('Password lama salah!', -1);
              </script>";
        exit;
    }


    // Cek konfirmasi password
    if ($password_baru !== $konfirmasi_password) {

        echo popupSiap() . "<script>
                popupAlert('Konfirmasi password tidak sesuai!', -1);
              </script>";
        exit;
    }


    // Update password
    $update_password = mysqli_query(
        $koneksi,
        "UPDATE tabel_user
         SET password = '$password_baru'
         WHERE id_user = '$id_user'"
    );


    if ($update_password) {

        echo popupSiap() . "<script>
                popupAlert('Password berhasil diubah!', '/ProyekTI1/PengunjungHotel/profil.php');
              </script>";
        exit;

    } else {

        echo popupSiap() . "<script>
                popupAlert('Password gagal diubah!', -1);
              </script>";
        exit;
    }
}


// =====================================================
// TENTUKAN FOTO PROFIL
// =====================================================

if (!empty($data['foto'])) {

    $foto_profil = "/ProyekTI1/Gambar/profile/" . $data['foto'];

} else {

    $foto_profil = "/ProyekTI1/Gambar/avatar-default.svg";
}


// =====================================================
// PANGGIL HEADER
// =====================================================

include "header.php";

?>



<main class="profile-container">
    <div class="profile-card">

        <!-- HEADER PROFIL -->
        <div class="profile-heading">
            <h1>Profil Saya</h1>
        </div>

        <div class="profile-content">

            <!-- PANEL FOTO PROFIL -->
            <aside class="profile-sidebar">

                <div class="profile-avatar">
                    <label for="inputFoto" class="photo-circle">
                        <img
                            src="<?= htmlspecialchars($foto_profil); ?>"
                            alt="Foto Profil"
                        >
                        <span class="photo-edit-icon">
                            <i class="fa-solid fa-camera"></i>
                        </span>
                    </label>

                    <form
                        method="post"
                        enctype="multipart/form-data"
                        id="formFoto"
                        class="form-foto-profil"
                    >
                        <input
                            type="file"
                            name="foto"
                            id="inputFoto"
                            accept=".jpg,.jpeg,.png,.webp"
                            hidden
                            onchange="document.getElementById('formFoto').submit();"
                        >

                        <input
                            type="hidden"
                            name="ubah_foto"
                            value="1"
                        >
                    </form>
                </div>

                <h2><?= htmlspecialchars($data['username']); ?></h2>
                <p class="profile-role">Pengunjung Bangka Bay Resort</p>

                <div class="profile-divider"></div>

                <div class="profile-photo-info">
                    <i class="fa-regular fa-image"></i>
                    <span>
                        <?php if (!empty($data['foto']) && $data['foto'] !== 'profile.jpg') : ?>
                            Klik foto untuk mengganti foto profil.
                        <?php else : ?>
                            Tambahkan foto agar profil lebih personal.
                        <?php endif; ?>
                    </span>
                </div>

                <a
                    href="/ProyekTI1/logout.php"
                    class="profile-logout"
                    onclick="return popupKonfirmasi(this, 'Apakah kamu yakin ingin logout?')"
                >
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>

            </aside>

            <!-- FORM EDIT PROFIL -->
            <div class="profile-form-area">

                <div class="profile-form-heading">
                    <span>PERSONAL INFORMATION</span>
                    <h2>Informasi Pribadi</h2>
                    <p>Pastikan informasi akun Anda selalu terbaru.</p>
                </div>

                <form method="post" class="profile-edit-form">

                    <div class="profile-form-group">
                        <label for="username">Username</label>
                        <div class="profile-input-wrapper">
                            <i class="fa-regular fa-user"></i>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="<?= htmlspecialchars($data['username']); ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="profile-form-group">
                        <label for="email">Email</label>
                        <div class="profile-input-wrapper">
                            <i class="fa-regular fa-envelope"></i>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="<?= htmlspecialchars($data['email']); ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="profile-form-group">
                        <label for="no_hp">Nomor Handphone</label>
                        <div class="profile-input-wrapper">
                            <i class="fa-solid fa-phone"></i>
                            <input
                                type="text"
                                id="no_hp"
                                name="no_hp"
                                value="<?= htmlspecialchars($data['no_hp']); ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="profile-form-actions">
                        <button
                            type="submit"
                            name="simpan_profil"
                            class="profile-save-button"
                        >
                            <i class="fa-regular fa-floppy-disk"></i>
                            Simpan Perubahan
                        </button>

                        <button
                            type="button"
                            class="profile-password-button"
                            onclick="document.getElementById('passwordModal').style.display='flex'"
                        >
                            <i class="fa-solid fa-lock"></i>
                            Ubah Kata Sandi
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</main>


<!-- MODAL UBAH PASSWORD -->
<div id="passwordModal" class="password-modal">

    <div class="password-box">

        <div class="password-modal-heading">
            <div class="password-modal-icon">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h2>Ubah Kata Sandi</h2>
            <p>Perbarui kata sandi untuk menjaga keamanan akun Anda.</p>
        </div>

        <form method="post">

            <label>Password Lama</label>
            <input
                type="password"
                name="password_lama"
                placeholder="Masukkan password lama"
                required
            >

            <label>Password Baru</label>
            <input
                type="password"
                name="password_baru"
                placeholder="Masukkan password baru"
                required
            >

            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="konfirmasi_password"
                placeholder="Ulangi password baru"
                required
            >

            <button
                type="submit"
                name="ubah_password"
                class="profile-save-button"
            >
                Simpan Password
            </button>

            <button
                type="button"
                class="close-button"
                onclick="document.getElementById('passwordModal').style.display='none'"
            >
                Batal
            </button>

        </form>

    </div>
</div>
