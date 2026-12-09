<?php

include "../config/koneksi.php";


// ========================================
// TOTAL RESERVASI
// ========================================

$query_reservasi = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM tabel_reservasi"
);

$total_reservasi = mysqli_fetch_assoc($query_reservasi)['total'];


// ========================================
// TOTAL KAMAR TERPESAN
// ========================================

$query_kamar_terpesan = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM tabel_detailreservasi"
);

$total_kamar_terpesan =
    mysqli_fetch_assoc($query_kamar_terpesan)['total'];


// ========================================
// TOTAL KAMAR TERSEDIA
// ========================================

$query_kamar_tersedia = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM tabel_detailkamar
     WHERE status_kamar = 'Tersedia'"
);

$total_kamar_tersedia =
    mysqli_fetch_assoc($query_kamar_tersedia)['total'];


// ========================================
// CHECK-IN HARI INI
// ========================================

$hari_ini = date('Y-m-d');

$query_checkin = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM tabel_reservasi
     WHERE check_in = '$hari_ini'"
);

$total_checkin =
    mysqli_fetch_assoc($query_checkin)['total'];


// ========================================
// RESERVASI TERBARU
// ========================================

$query_terbaru = mysqli_query(
    $koneksi,
    "SELECT
        r.id_reservasi,
        r.kode_reservasi,
        r.nama_pemesan,
        r.check_in,
        r.check_out,
        r.status_pemesanan

     FROM tabel_reservasi r

     ORDER BY r.id_reservasi DESC

     LIMIT 5"
);

?>

<div class="dashboard">

    <div class="dashboard-title">

        <h1>Selamat Datang di Dashboard Front Office</h1>

        <h1>Bangka Bay Resort</h1>

        <p>
            Kelola operasional Bangka Bay Resort dengan sepenuh hati.
        </p>

    </div>


    <!-- STATISTIK -->

    <div class="statistik">


        <div class="stat-card">

            <div class="stat-icon">
                📋
            </div>

            <div>
                <p>Total Reservasi</p>
                <h2><?= $total_reservasi; ?></h2>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">
                🛏️
            </div>

            <div>
                <p>Kamar Terpesan</p>
                <h2><?= $total_kamar_terpesan; ?></h2>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">
                🏨
            </div>

            <div>
                <p>Kamar Tersedia</p>
                <h2><?= $total_kamar_tersedia; ?></h2>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">
                📅
            </div>

            <div>
                <p>Check-in Hari Ini</p>
                <h2><?= $total_checkin; ?></h2>
            </div>

        </div>

    </div>


    <!-- RESERVASI TERBARU -->

    <div class="reservation-card">

        <h2>Reservasi Terbaru</h2>

        <table>

            <thead>

                <tr>
                    <th>Kode Reservasi</th>
                    <th>Pengunjung</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                <?php while ($row = mysqli_fetch_assoc($query_terbaru)) { ?>

                    <tr>

                        <td>
                            <a
                                href="fo_index.php?page=detailReservasi&id=<?= (int) $row['id_reservasi']; ?>"
                                class="kode-reservasi"
                            >
                                <?= htmlspecialchars($row['kode_reservasi']); ?>
                            </a>
                        </td>   

                        <td>
                            <?= htmlspecialchars($row['nama_pemesan']); ?>
                        </td>

                        <td>
                            <?= date('d-m-Y', strtotime($row['check_in'])); ?>
                        </td>

                        <td>
                            <?= date('d-m-Y', strtotime($row['check_out'])); ?>
                        </td>

                        <td>
                            <span class="status">
                                <?= htmlspecialchars($row['status_pemesanan']); ?>
                            </span>
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

    </main>

</div>

</body>
</html>