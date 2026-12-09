<?php

// =====================================================
// DASHBOARD ADMIN
// =====================================================

include "../config/koneksi.php";


// =====================================================
// STATISTIK PEGAWAI
// =====================================================

$queryPegawai = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM tabel_dtpegawai"
);

$dataPegawai = mysqli_fetch_assoc($queryPegawai);

$totalPegawai = $dataPegawai['total'];


// =====================================================
// STATISTIK TIPE KAMAR
// =====================================================

$queryTipeKamar = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM tabel_tipekamar"
);

$dataTipeKamar = mysqli_fetch_assoc($queryTipeKamar);

$totalTipeKamar = $dataTipeKamar['total'];


// =====================================================
// HARGA KAMAR
// =====================================================

$queryHarga = mysqli_query(
    $koneksi,
    "SELECT
        MIN(LEAST(harga_non_breakfast, harga_breakfast)) AS harga_min,
        MAX(GREATEST(harga_non_breakfast, harga_breakfast)) AS harga_max
     FROM tabel_tipekamar"
);

$dataHarga = mysqli_fetch_assoc($queryHarga);

$hargaMin = $dataHarga['harga_min'] ?? 0;
$hargaMax = $dataHarga['harga_max'] ?? 0;


// =====================================================
// DATA TIPE KAMAR
// =====================================================

$queryKamar = mysqli_query(
    $koneksi,
    "SELECT
        id_tipekamar,
        nama_tipe,
        deskripsi,
        harga_non_breakfast,
        harga_breakfast,
        kapasitas,
        foto_kamar
     FROM tabel_tipekamar
     ORDER BY id_tipekamar ASC"
);


// =====================================================
// DATA PEGAWAI
// =====================================================

$queryDataPegawai = mysqli_query(
    $koneksi,
    "SELECT
        id_pegawai,
        nama,
        email,
        posisi,
        nohp
     FROM tabel_dtpegawai
     ORDER BY id_pegawai DESC
     LIMIT 5"
);

?>

<!-- =====================================================
     DASHBOARD ADMIN
===================================================== -->

<div class="admin-dashboard">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="admin-dashboard-header">

        <div>

            <p class="admin-dashboard-label">
                DASHBOARD ADMIN
            </p>

            <h1>
                Selamat Datang di Dashboard Admin
            </h1>

            <p class="admin-dashboard-description">
                Kelola operasional Bangka Bay Resort
                dengan mudah dan terorganisir.
            </p>

        </div>

    </div>


    <!-- =================================================
         STATISTIK
    ================================================== -->

    <div class="admin-statistics">


        <!-- TOTAL PEGAWAI -->

        <div class="admin-stat-card">

            <div class="admin-stat-icon">
                👥
            </div>

            <div>

                <p>
                    Total Pegawai
                </p>

                <h2>
                    <?= $totalPegawai; ?>
                </h2>

            </div>

        </div>


        <!-- TOTAL TIPE KAMAR -->

        <div class="admin-stat-card">

            <div class="admin-stat-icon">
                🛏
            </div>

            <div>

                <p>
                    Tipe Kamar
                </p>

                <h2>
                    <?= $totalTipeKamar; ?>
                </h2>

            </div>

        </div>


        <!-- HARGA TERMURAH -->

        <div class="admin-stat-card">

            <div class="admin-stat-icon">
                💰
            </div>

            <div>

                <p>
                    Harga Mulai
                </p>

                <h2>
                    Rp <?= number_format(
                        $hargaMin,
                        0,
                        ',',
                        '.'
                    ); ?>
                </h2>

                <span>
                    / malam
                </span>

            </div>

        </div>


        <!-- HARGA TERTINGGI -->

        <div class="admin-stat-card">

            <div class="admin-stat-icon">
                ⭐
            </div>

            <div>

                <p>
                    Harga Tertinggi
                </p>

                <h2>
                    Rp <?= number_format(
                        $hargaMax,
                        0,
                        ',',
                        '.'
                    ); ?>
                </h2>

                <span>
                    / malam
                </span>

            </div>

        </div>

    </div>


    <!-- =================================================
         BAGIAN INFORMASI
    ================================================== -->

    <div class="admin-dashboard-content">


        <!-- =================================================
             TIPE KAMAR
        ================================================== -->

        <div class="admin-dashboard-box">

            <div class="admin-box-header">

                <div>

                    <span>
                        INFORMASI KAMAR
                    </span>

                    <h2>
                        Tipe Kamar Resort
                    </h2>

                </div>

                <a
                    href="ad_index.php?page=dt_informasikamar"
                    class="admin-view-button"
                >
                    Kelola
                </a>

            </div>


            <div class="admin-room-list">

                <?php if (mysqli_num_rows($queryKamar) > 0): ?>

                    <?php while (
                        $kamar = mysqli_fetch_assoc(
                            $queryKamar
                        )
                    ): ?>

                        <div class="admin-room-item">


                            <!-- FOTO -->

                            <div class="admin-room-image">

                                <?php if (
                                    !empty(
                                        $kamar['foto_kamar']
                                    )
                                ): ?>

                                    <img
                                        src="/ProyekTI1/Gambar/kamar/<?= htmlspecialchars(
                                            $kamar['foto_kamar']
                                        ); ?>"
                                        alt="<?= htmlspecialchars(
                                            $kamar['nama_tipe']
                                        ); ?>"
                                    >

                                <?php else: ?>

                                    <div class="admin-room-no-image">
                                        BBR
                                    </div>

                                <?php endif; ?>

                            </div>


                            <!-- INFORMASI -->

                            <div class="admin-room-info">

                                <h3>
                                    <?= htmlspecialchars(
                                        $kamar['nama_tipe']
                                    ); ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars(
                                        $kamar['deskripsi']
                                    ); ?>
                                </p>

                                <small>
                                    Kapasitas:
                                    <?= htmlspecialchars(
                                        $kamar['kapasitas']
                                    ); ?>
                                </small>

                            </div>


                            <!-- HARGA -->

                            <!-- HARGA -->

                            <div class="admin-room-price">

                                <span>
                                    NBF (Room Only)
                                </span>

                                <strong>
                                    Rp <?= number_format(
                                        $kamar['harga_non_breakfast'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </strong>

                                <small>/ malam</small>

                                <br>

                                <span>
                                    BF (Room + Breakfast)
                                </span>

                                <strong>
                                    Rp <?= number_format(
                                        $kamar['harga_breakfast'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </strong>

                                <small>/ malam</small>

                            </div>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="admin-empty-data">

                        Belum ada data tipe kamar.

                    </div>

                <?php endif; ?>

            </div>

        </div>


        <!-- =================================================
             DATA PEGAWAI
        ================================================== -->

        <div class="admin-dashboard-box">

            <div class="admin-box-header">

                <div>

                    <span>
                        DATA PEGAWAI
                    </span>

                    <h2>
                        Pegawai Terbaru
                    </h2>

                </div>

                <a
                    href="ad_index.php?page=dt_datapegawai"
                    class="admin-view-button"
                >
                    Kelola
                </a>
            </div>

            <div class="admin-employee-list">

                <?php if (
                    mysqli_num_rows(
                        $queryDataPegawai
                    ) > 0
                ): ?>

                    <?php while (
                        $pegawai =
                        mysqli_fetch_assoc(
                            $queryDataPegawai
                        )
                    ): ?>

                        <div class="admin-employee-item">

                            <div class="admin-employee-avatar">

                                <?= strtoupper(
                                    substr(
                                        $pegawai['nama'],
                                        0,
                                        1
                                    )
                                ); ?>

                            </div>


                            <div class="admin-employee-info">

                                <h3>
                                    <?= htmlspecialchars(
                                        $pegawai['nama']
                                    ); ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars(
                                        $pegawai['posisi']
                                    ); ?>
                                </p>

                            </div>


                            <div class="admin-employee-contact">

                                <span>
                                    <?= htmlspecialchars(
                                        $pegawai['email']
                                    ); ?>
                                </span>

                                <small>
                                    <?= htmlspecialchars(
                                        $pegawai['nohp']
                                    ); ?>
                                </small>

                            </div>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="admin-empty-data">

                        Belum ada data pegawai.

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>


</div>