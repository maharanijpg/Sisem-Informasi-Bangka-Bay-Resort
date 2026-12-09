<?php
include "config/koneksi.php";

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email    = trim($_POST['email']);
    $no_hp    = trim($_POST['no_hp']);

    // Cek apakah ada data yang kosong
    if (empty($username) || empty($password) || empty($email) || empty($no_hp)) {
        echo popupSiap() . "<script>
                popupAlert('Semua kolom harus diisi!', -1);
              </script>";
        exit;
    }

    // Rapikan nomor HP: buang spasi dan tanda hubung
    $no_hp = preg_replace('/[\s\-]/', '', $no_hp);

    // Validasi format: 08xx / 628xx / +628xx, total 10-15 digit
    if (!preg_match('/^(\+62|62|0)8[0-9]{8,12}$/', $no_hp)) {
        echo popupSiap() . "<script>
                popupAlert('Format nomor HP tidak valid! Contoh: 081234567890', -1);
              </script>";
        exit;
    }

    // Cek username sudah digunakan atau belum
    $stmt = mysqli_prepare($koneksi, "SELECT id_user FROM tabel_user WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        echo popupSiap() . "<script>
                popupAlert('Username sudah digunakan!', -1);
              </script>";
        exit;
    }
    mysqli_stmt_close($stmt);

    // Cek email sudah digunakan atau belum
    $stmt = mysqli_prepare($koneksi, "SELECT id_user FROM tabel_user WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        echo popupSiap() . "<script>
                popupAlert('Email sudah digunakan!', -1);
              </script>";
        exit;
    }
    mysqli_stmt_close($stmt);

    // Role otomatis menjadi pengunjung
    $role = "pengunjung";

    // Simpan data ke database
    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO tabel_user (username, password, email, no_hp, role)
         VALUES (?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "sssss", $username, $password, $email, $no_hp, $role);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        echo popupSiap() . "<script>
                popupAlert('Registrasi berhasil! Silakan login.', 'login.php');
              </script>";
        exit;
    } else {
        mysqli_stmt_close($stmt);
        echo popupSiap() . "<script>
                popupAlert('Registrasi gagal!', -1);
              </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Bangka Bay Resort</title>

    <link rel="stylesheet" href="css/style_pengunjung.css">
</head>

<body class="login-page">

    <div class="login-bg-lines"></div>

    <div class="content-user">
        <div class="card-user">
            <form method="post">
                <fieldset>
                    <legend>REGISTER</legend>

                    <p>USERNAME</p>
                    <input 
                        type="text"
                        name="username"
                        placeholder="Masukkan Username"
                        required
                    >

                    <p>PASSWORD</p>
                    <input 
                        type="password"
                        name="password"
                        placeholder="Masukkan Password"
                        required
                    >

                    <p>EMAIL</p>
                    <input 
                        type="email"
                        name="email"
                        placeholder="Masukkan Email"
                        required
                    >

                    <p>NOMOR HP</p>
                    <input
                        type="tel"
                        name="no_hp"
                        placeholder="Contoh: 081234567890"
                        pattern="(\+62|62|0)8[0-9\s\-]{8,15}"
                        title="Masukkan nomor HP yang valid, contoh: 081234567890"
                        required
                    >

                    <input 
                        type="submit"
                        name="register"
                        value="REGISTER"
                    >

                    <p class="login-link">
                        Sudah punya akun?
                        <a href="login.php">Login</a>
                    </p>
                </fieldset>

            </form>
        </div>
    </div>
</body>
</html>