<?php
require_once __DIR__ . '/../config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - Bangka Bay Resort</title>

    <link rel="stylesheet" href="/ProyekTI1/css/style_admin.css">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<?php echo popupSiap(); ?>
</head>

<body>

<div class="layout">

    
<!-- SIDEBAR -->
<aside class="sidebar">

    <!-- LOGO DAN JUDUL -->
    <div class="logo-area">

        <img
            src="../Gambar/logoBBR.png"
            alt="Bangka Bay Resort"
        >

        <h3>Dashboard</h3>
        <h3>Admin</h3>
        <h3>Bangka Bay Resort</h3>

    </div>


    <!-- MENU SIDEBAR -->
    <nav class="menu">

        <!-- MENU UTAMA -->
        <div class="menu-main">

            <!-- BERANDA -->
            <a
                href="ad_index.php?page=dashboard"
                class="<?= ($_GET['page'] ?? 'dashboard') == 'dashboard' ? 'active' : ''; ?>"
            >
                <i class="fa-solid fa-house"></i>
                <span>Beranda</span>
            </a>


            <!-- PROMOSI -->
            <a
                href="ad_index.php?page=dt_promosi"
                class="<?= ($_GET['page'] ?? '') == 'dt_promosi' ? 'active' : ''; ?>"
            >
                <i class="fa-solid fa-tags"></i>
                <span>Promosi</span>
            </a>


            <!-- INFORMASI KAMAR -->
            <a
                href="ad_index.php?page=dt_informasikamar"
                class="<?= ($_GET['page'] ?? '') == 'dt_informasikamar' ? 'active' : ''; ?>"
            >
                <i class="fa-solid fa-bed"></i>
                <span>Informasi Kamar</span>
            </a>


            <!-- DATA PEGAWAI -->
            <a
                href="ad_index.php?page=dt_datapegawai"
                class="<?= ($_GET['page'] ?? '') == 'dt_datapegawai' ? 'active' : ''; ?>"
            >
                <i class="fa-solid fa-users"></i>
                <span>Data Pegawai</span>
            </a>


            <!-- REVIEW -->
            <a
                href="ad_index.php?page=dt_review"
                class="<?= ($_GET['page'] ?? '') == 'dt_review' ? 'active' : ''; ?>"
            >
                <i class="fa-solid fa-star"></i>
                <span>Review</span>
            </a>

        </div>


        <!-- MENU BAGIAN BAWAH -->
        <div class="menu-bottom">

            <!-- PROFIL -->
            <a
                href="ad_index.php?page=ad_profil"
                class="<?= ($_GET['page'] ?? '') == 'ad_profil' ? 'active' : ''; ?>"
            >
                <i class="fa-solid fa-circle-user"></i>
                <span>Profil</span>
            </a>


            <!-- LOGOUT -->
            <a
                href="../logout.php"
                class="logout"
                onclick="return popupKonfirmasi(this, 'Apakah kamu yakin ingin logout?')"
            >
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

        </div>

    </nav>

</aside>



    <!-- CONTENT -->
    <main class="main-content">