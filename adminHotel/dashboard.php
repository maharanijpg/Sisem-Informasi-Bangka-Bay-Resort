<?php
// dashboard.php
include '../config/koneksi.php';

// Hitung total tiap entitas 
$jmlPegawai  = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_pegawai  FROM tabel_pegawai"));
$jmlKamar    = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_kamar    FROM tabel_kamar"));
$jmlReservasi= mysqli_num_rows(mysqli_query($koneksi, "SELECT id_reservasi FROM tabel_reservasi"));
$jmlReview   = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_review   FROM tabel_review"));

// Tamu
if (mysqli_num_rows(mysqli_query($koneksi, "SHOW TABLES LIKE 'tabel_tamu'")) > 0) {
    $jmlTamu = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tabel_tamu"));
} else {
    $jmlTamu = $jmlReservasi; 
}
?>

<!-- WELCOME BANNER -->
<div class="welcome-banner">
    <div class="welcome-text">
        <h2>Dashboard Admin</h2>
        <p>Selamat datang di Dashboard Admin KiRa Hotel &mdash; <?php echo date('l, d F Y'); ?></p>
    </div>
    <div class="welcome-icon">🏨</div>
</div>

<!-- STAT CARDS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">👨‍💼</div>
        <div class="stat-info">
            <p class="stat-label">Total Pegawai</p>
            <h2 class="stat-number"><?= $jmlPegawai ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🧳</div>
        <div class="stat-info">
            <p class="stat-label">Total Tamu</p>
            <h2 class="stat-number"><?= $jmlTamu ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🛏️</div>
        <div class="stat-info">
            <p class="stat-label">Total Kamar</p>
            <h2 class="stat-number"><?= $jmlKamar ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div class="stat-info">
            <p class="stat-label">Total Reservasi</p>
            <h2 class="stat-number"><?= $jmlReservasi ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-info">
            <p class="stat-label">Total Review</p>
            <h2 class="stat-number"><?= $jmlReview ?></h2>
        </div>
    </div>
</div>
