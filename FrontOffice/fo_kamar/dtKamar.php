<?php

include "../config/koneksi.php";


// =====================================================
// DATA KAMAR
// =====================================================

$sql = "
    SELECT
        tk.id_tipekamar,
        tk.nama_tipe,

        COUNT(dk.id_detail) AS jumlah_kamar,

        SUM(
            CASE
                WHEN dk.status_kamar = 'Tersedia'
                THEN 1
                ELSE 0
            END
        ) AS jumlah_tersedia,

        SUM(
            CASE
                WHEN dk.status_kamar = 'Terisi'
                THEN 1
                ELSE 0
            END
        ) AS jumlah_terisi

    FROM tabel_tipekamar tk

    LEFT JOIN tabel_detailkamar dk
        ON tk.id_tipekamar = dk.id_tipekamar

    GROUP BY
        tk.id_tipekamar,
        tk.nama_tipe

    ORDER BY
        tk.id_tipekamar ASC
";


$query = mysqli_query($koneksi, $sql);


if (!$query) {

    die(
        "Gagal mengambil data kamar: " .
        mysqli_error($koneksi)
    );

}

?>


<!-- =====================================================
     HALAMAN KELOLA KAMAR
===================================================== -->

<div class="reservation-page">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="page-header">

        <div>

            <h1>Kelola Data Kamar</h1>

            <p>
                Kelola jumlah kamar berdasarkan tipe kamar.
            </p>

        </div>



    </div>

    <!-- =================================================
         TOOLBAR
    ================================================== -->

    <div class="reservation-toolbar" style="justify-content: flex-end;">

        <a
            href="fo_index.php?page=tambahKamar"
            class="btn-tambah"
        >
            + Tambah Kamar
        </a>

    </div>


    <!-- =================================================
         CARD TABEL
    ================================================== -->

    <div class="reservation-table-card">

        <div class="table-title">

            <h2>Data Jumlah Kamar</h2>

        </div>


        <div class="table-responsive">

            <table class="reservation-table">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Tipe Kamar</th>

                        <th>Jumlah Kamar</th>

                        <th>Tersedia</th>

                        <th>Terisi</th>

                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>

                <?php

                $no = 1;

                if (mysqli_num_rows($query) > 0):

                    while ($row = mysqli_fetch_assoc($query)):

                ?>

                    <tr>


                        <!-- NO -->

                        <td>
                            <?= $no++; ?>
                        </td>


                        <!-- TIPE KAMAR -->

                        <td>

                            <?= htmlspecialchars(
                                $row['nama_tipe'] ?? '-'
                            ); ?>

                        </td>


                        <!-- JUMLAH KAMAR -->

                        <td>

                            <?= (int)$row['jumlah_kamar']; ?>

                        </td>


                        <!-- TERSEDIA -->

                        <td>

                            <?= (int)$row['jumlah_tersedia']; ?>

                        </td>


                        <!-- TERISI -->

                        <td>

                            <?= (int)$row['jumlah_terisi']; ?>

                        </td>


                        <!-- AKSI -->

                        <td>

                            <div class="aksi">

                                <a
                                    href="fo_index.php?page=lihatKamar&id_tipekamar=<?= (int)$row['id_tipekamar']; ?>"
                                    class="btn-detail"
                                >
                                    Lihat Kamar
                                </a>

                            </div>

                        </td>

                    </tr>

                <?php

                    endwhile;

                else:

                ?>

                    <tr>

                        <td
                            colspan="6"
                            class="data-kosong"
                        >
                            Belum ada data kamar.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>