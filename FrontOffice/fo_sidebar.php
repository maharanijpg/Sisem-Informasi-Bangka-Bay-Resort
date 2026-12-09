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

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Dashboard Front Office - Bangka Bay Resort
    </title>

    <link
        rel="stylesheet"
        href="/ProyekTI1/CSS/style_frontoffice.css"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >
<?php echo popupSiap(); ?>
</head>


<body>

<div class="layout">


    <!-- =====================================================
     SIDEBAR
====================================================== -->

<aside class="sidebar">

    <!-- LOGO DAN JUDUL -->
    <div class="logo-area">

        <img
            src="../Gambar/logoBBR.png"
            alt="Bangka Bay Resort"
        >

        <h3>Dashboard</h3>
        <h3>Front Office</h3>
        <h3>Bangka Bay Resort</h3>

    </div>


    <!-- MENU UTAMA -->
    <nav class="menu">

        <div class="menu-main">

            <!-- BERANDA -->
            <a
                href="fo_index.php?page=dashboard"
                class="<?= ($_GET['page'] ?? 'dashboard') == 'dashboard' ? 'active' : ''; ?>"
            >
                <i class="fa-solid fa-house"></i>
                <span>Beranda</span>
            </a>


            <!-- RESERVASI -->
            <a
                href="fo_index.php?page=dtReservasi"
                class="<?= ($_GET['page'] ?? '') == 'dtReservasi' ? 'active' : ''; ?>"
            >
                <i class="fa-solid fa-calendar-check"></i>
                <span>Reservasi</span>
            </a>


            <!-- PEMBAYARAN -->
            <a
                href="fo_index.php?page=pembayaran"
                class="<?= ($_GET['page'] ?? '') == 'pembayaran' ? 'active' : ''; ?>"
            >
                <i class="fa-solid fa-credit-card"></i>
                <span>Pembayaran</span>
            </a>


            <!-- KAMAR -->
            <a
                href="fo_index.php?page=dtKamar"
                class="<?= ($_GET['page'] ?? '') == 'dtKamar' ? 'active' : ''; ?>"
            >
                <i class="fa-solid fa-bed"></i>
                <span>Kamar</span>
            </a>

        </div>


        <!-- MENU BAGIAN BAWAH -->
        <div class="menu-bottom">

            <!-- PROFIL -->
            <a
                href="fo_index.php?page=profil"
                class="<?= ($_GET['page'] ?? '') == 'profil' ? 'active' : ''; ?>"
            >
                <i class="fa-solid fa-circle-user"></i>
                <span>Profil</span>
            </a>


            <!-- LOGOUT -->
            <a
                href="../logout.php"
                class="logout"
                onclick="bukaLogoutModal(event)"
            >
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

        </div>

    </nav>

</aside>



    <!-- =====================================================
         MODAL KONFIRMASI LOGOUT
    ====================================================== -->

    <div
        id="logoutModal"
        class="logout-modal"
        style="
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.55);
            z-index: 99999;
            align-items: center;
            justify-content: center;
        "
    >


        <!-- KOTAK MODAL -->

        <div
            class="logout-box"
            style="
                width: 400px;
                max-width: 90%;
                background: white;
                padding: 30px;
                border-radius: 15px;
                text-align: center;
                box-sizing: border-box;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            "
        >


            <h2>
                Konfirmasi Logout
            </h2>


            <p>
                Apakah kamu yakin ingin logout?
            </p>


            <!-- =================================================
                 TOMBOL MODAL
            ================================================== -->

            <div
                class="logout-actions"
                style="
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: 12px;
                    margin-top: 20px;
                "
            >


                <!-- TIDAK -->

                <button
                    type="button"
                    class="logout-batal"
                    onclick="tutupLogoutModal()"
                    style="
                        padding: 10px 25px;
                        border: none;
                        border-radius: 8px;
                        background: #ddd;
                        color: #333;
                        cursor: pointer;
                    "
                >
                    Tidak
                </button>


                <!-- YA, LOGOUT -->

                <a
                    href="../logout.php"
                    class="logout-ya"
                    style="
                        display: inline-block;
                        padding: 10px 25px;
                        border-radius: 8px;
                        background: #d89b00;
                        color: white;
                        text-decoration: none;
                    "
                >
                    Ya, Logout
                </a>


            </div>

        </div>

    </div>



    <!-- =====================================================
         JAVASCRIPT MODAL LOGOUT
    ====================================================== -->

    <script>

        function bukaLogoutModal(event) {

            event.preventDefault();

            document
                .getElementById('logoutModal')
                .style.display = 'flex';

        }


        function tutupLogoutModal() {

            document
                .getElementById('logoutModal')
                .style.display = 'none';

        }


        // Tutup modal jika klik area luar kotak

        document
            .getElementById('logoutModal')
            .addEventListener(
                'click',
                function(event) {

                    if (event.target === this) {

                        tutupLogoutModal();

                    }

                }
            );

    </script>



    <!-- =====================================================
         CONTENT
    ====================================================== -->

    <main class="main-content">