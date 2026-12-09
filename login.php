<?php
session_start();
include "config/koneksi.php";

if (isset($_POST['submit'])) {

    $username = trim($_POST['usern']);
    $password = trim($_POST['passw']);

    if (empty($username) || empty($password)) {
        echo popupSiap() . "<script>
                popupAlert('Kolom tidak boleh kosong!', -1);
              </script>";
        exit;
    }

    // Cek username dan password
    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM tabel_user 
         WHERE username = '$username' 
         AND password = '$password'"
    );

    if (mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        // Simpan data login ke session
        $_SESSION['user_id'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['email'] = $data['email'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['is_login'] = true;

        // Arahkan berdasarkan role
        if ($data['role'] == 'admin') {

            echo popupSiap() . "<script>
                    popupAlert('Login sebagai Admin berhasil!', '/ProyekTI1/adminHotel/ad_index.php');
                  </script>";

        } elseif ($data['role'] == 'frontoffice') {

            echo popupSiap() . "<script>
                    popupAlert('Login sebagai Front Office berhasil!', '/ProyekTI1/FrontOffice/fo_index.php');
                  </script>";

        } elseif ($data['role'] == 'pengunjung') {

            echo popupSiap() . "<script>
                    popupAlert('Login berhasil!', '/ProyekTI1/index.php');
                  </script>";

        } else {

            echo popupSiap() . "<script>
                    popupAlert('Role pengguna tidak dikenali!', 'login.php');
                  </script>";
        }

        exit;

    } else {

        echo popupSiap() . "<script>
                popupAlert('Username atau Password salah!', -1);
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
  <title>Bangka Bay Resort</title>
  <link rel="stylesheet" href="css/style_pengunjung.css">
</head>

<body class="login-page">

  <div class="login-bg-lines"></div>

  <div class="content-user">
    <div class="card-user">

      <form method="post">
        <fieldset>

          <legend>LOGIN</legend>

          <p>Username</p>
          <input 
            type="text" 
            name="usern" 
            placeholder="Masukkan username" 
            required
          >

          <p>Password</p>
          <input 
            type="password" 
            name="passw" 
            placeholder="Masukkan password" 
            required
          >

          <input type="submit" name="submit" value="LOGIN">
            <p class="lupa-password">
                <a href="lupa_password.php">Lupa Password?</a>
            </p>
        </fieldset>
      </form>

    </div>
  </div>

</body>
</html>