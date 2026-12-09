<?php

include "../config/koneksi.php";


// =====================================================
// CEK ID TIPE KAMAR
// =====================================================

$idTipe = (int)($_GET['id_tipekamar'] ?? 0);

if ($idTipe <= 0) {
    die("Tipe kamar tidak valid.");
}


// =====================================================
// DATA TIPE KAMAR
// =====================================================

$sqlTipe = "
    SELECT
        id_tipekamar,
        nama_tipe
    FROM tabel_tipekamar
    WHERE id_tipekamar = $idTipe
    LIMIT 1
";

$queryTipe = mysqli_query($koneksi, $sqlTipe);

if (!$queryTipe) {
    die(
        "Gagal mengambil data tipe kamar: " .
        mysqli_error($koneksi)
    );
}

$dataTipe = mysqli_fetch_assoc($queryTipe);

if (!$dataTipe) {
    die("Tipe kamar tidak ditemukan.");
}


// =====================================================
// DATA DETAIL KAMAR
// =====================================================

$sqlKamar = "
    SELECT
        id_detail,
        kode_kamar,
        nomor_kamar,
        status_kamar
    FROM tabel_detailkamar
    WHERE id_tipekamar = $idTipe
    ORDER BY nomor_kamar ASC
";

$queryKamar = mysqli_query($koneksi, $sqlKamar);

if (!$queryKamar) {
    die(
        "Gagal mengambil data kamar: " .
        mysqli_error($koneksi)
    );
}

?>


<!-- =====================================================
     HALAMAN DETAIL KAMAR
===================================================== -->

<div class="reservation-page">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="page-header">

        <div>

            <h1>
                Kamar <?= htmlspecialchars($dataTipe['nama_tipe']); ?>
            </h1>

            <p>
                Daftar kamar berdasarkan tipe kamar.
            </p>

        </div>


    </div>


    <!-- =================================================
         CARD TABEL
    ================================================== -->

    <div class="reservasi-container">


    <div class="reservasi-header">

    </div>

    <div class="reservation-toolbar" style="justify-content: flex-end;">
        <a href="fo_index.php?page=dtKamar" class="btn-tambah">Kembali</a>
    </div>

    <div class="reservation-table-card">

        <div class="table-title">
            <h2>Daftar Kamar</h2>
        </div>

        <div class="table-responsive">

            <table class="reservation-table">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Kode Kamar</th>

                        <th>Nomor Kamar</th>

                        <th>Status</th>

                    </tr>

                </thead>


                <tbody>

                <?php

                $no = 1;

                if (mysqli_num_rows($queryKamar) > 0):

                    while ($row = mysqli_fetch_assoc($queryKamar)):

                        $status = $row['status_kamar'];

                        if ($status === 'Tersedia') {
                            $classStatus = 'status-valid';
                        } elseif ($status === 'Terisi') {
                            $classStatus = 'status-cancel';
                        } else {
                            $classStatus = 'status-selesai';
                        }

                ?>

                    <tr>

                        <!-- NO -->

                        <td>
                            <?= $no++; ?>
                        </td>


                        <!-- KODE KAMAR -->

                        <td>

                            <strong>
                                <?= htmlspecialchars(
                                    $row['kode_kamar']
                                ); ?>
                            </strong>

                        </td>


                        <!-- NOMOR KAMAR -->

                        <td>

                            <?= htmlspecialchars(
                                $row['nomor_kamar']
                            ); ?>

                        </td>


                        <!-- STATUS -->

                        <td>

                            <span
                                class="status <?= $classStatus; ?>"
                            >
                                <?= htmlspecialchars(
                                    $status
                                ); ?>
                            </span>

                        </td>

                    </tr>

                <?php

                    endwhile;

                else:

                ?>

                    <tr>

                        <td
                            colspan="4"
                            class="data-kosong"
                        >
                            Belum ada kamar untuk tipe ini.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>