<?php
require_once __DIR__ . '/../config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$halamanAktif = basename(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bangka Bay Resort - Comfort for Every Moment</title>
  <link rel="stylesheet" href="/ProyekTI1/css/style_pengunjung.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<?php echo popupSiap(); ?>
</head>

<body>

  <header class="site-header">
    <div class="navbar">
      <div class="logo-hotel">
        <img src="/ProyekTI1/Gambar/logoBBR.png" width="500" height="500" alt="Logo Bangka Bay Resort">
      </div>

      <nav>
        <ul class="navbar__links">
          <li><a href="/ProyekTI1/index.php#beranda">Beranda</a></li>
          <li><a href="/ProyekTI1/index.php#about">Tentang</a></li>
          <li><a href="/ProyekTI1/index.php#rooms">Tipe Kamar</a></li>
          <li>
            <a href="/ProyekTI1/Fasilitas.php"
              class="<?= $halamanAktif === 'Fasilitas.php' ? 'active' : '' ?>">
                Fasilitas
            </a>
          </li>
          <li>
              <a href="/ProyekTI1/Promosi.php"
                class="<?= $halamanAktif === 'Promosi.php' ? 'active' : '' ?>">
                  Penawaran
              </a>
          </li>
          <li>
              <a href="/ProyekTI1/Reservasi.php"
                class="<?= $halamanAktif === 'Reservasi.php' ? 'active' : '' ?>">
                  Reservasi
              </a>
          </li>
          <li><a href="/ProyekTI1/index.php#ulasan">Ulasan</a></li>
          <li><a href="/ProyekTI1/index.php#contact">Kontak</a></li>
        </ul>
      </nav>

<div class="navbar__actions">

  <?php if (isset($_SESSION['is_login']) && $_SESSION['is_login'] === true && $_SESSION['role'] === 'pengunjung'): ?>

    <!-- Jika sudah login -->
    <a href="/ProyekTI1/PengunjungHotel/profil.php" class="profile-btn" title="Profil">
      <i class="fa-solid fa-user"></i>
    </a>

  <?php else: ?>

    <!-- Jika belum login -->
    <button type="button" class="register-btn"
    onclick="window.location.href='register.php'">
    Register
</button>

  <?php endif; ?>

</div>
    </div>
  </header>