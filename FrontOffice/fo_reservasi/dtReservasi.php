<?php

include "../config/koneksi.php";


// =====================================================
// PENCARIAN RESERVASI
// =====================================================

$keyword = trim($_GET['keyword'] ?? '');
$pesanValidasi = '';

if (isset($_GET['cari']) && $keyword === '') {
    $pesanValidasi = 'Silakan masukkan kode reservasi terlebih dahulu.';
}


// =====================================================
// QUERY DATA RESERVASI PER KAMAR
// =====================================================

$sql = "
    SELECT
        r.id_reservasi,
        r.kode_reservasi,
        r.id_user,
        r.nama_pemesan,
        r.tanggal_reservasi,
        r.check_in,
        r.check_out,
        r.jml_dewasa,
        r.jml_anak,
        r.metode_byr,
        r.status_bayar,
        r.status_pemesanan,
        r.status_checkin,

        u.username,
        u.no_hp,

        dr.id_detail,
        tk.nama_tipe AS tipe_kamar,
        dk.nomor_kamar AS nomor_kamar

    FROM tabel_reservasi r

    LEFT JOIN tabel_user u
        ON r.id_user = u.id_user

    LEFT JOIN tabel_detailreservasi dr
        ON r.id_reservasi = dr.id_reservasi

    LEFT JOIN tabel_detailkamar dk
        ON dr.id_detail = dk.id_detail

    LEFT JOIN tabel_tipekamar tk
        ON dk.id_tipekamar = tk.id_tipekamar
";


// =====================================================
// FILTER PENCARIAN
// =====================================================

if (!empty($keyword)) {

    $keyword = mysqli_real_escape_string(
        $koneksi,
        $keyword
    );

    $sql .= "
        WHERE r.kode_reservasi LIKE '%$keyword%'
    ";
}

// =====================================================
// URUTAN DATA
// =====================================================

$sql .= "
    ORDER BY
        r.id_reservasi DESC,
        dr.id_detail ASC
";


// =====================================================
// EKSEKUSI QUERY
// =====================================================

$query = mysqli_query($koneksi, $sql);

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

?>

<!-- =====================================================
     HALAMAN RESERVASI
===================================================== -->

<div class="reservation-page">


    <!-- =================================================
         HEADER HALAMAN
    ================================================== -->

    <div class="page-header">
        <div>
            <h1>
                Reservasi
            </h1>
            <p>
                Kelola dan validasi status reservasi.
            </p>
        </div>

    </div>


    <!-- =================================================
         TOOLBAR
    ================================================== -->

    <div class="reservation-toolbar">


        <!-- SEARCH -->

    <form
        method="GET"
        action="fo_index.php"
        class="search-form"
        id="formCariReservasi"
    >
        <input
            type="hidden"
            name="page"
            value="dtReservasi"
        >

        <div class="search-input-group">
            <input
                type="text"
                name="keyword"
                id="keywordReservasi"
                placeholder="Masukkan kode reservasi"
                value="<?= htmlspecialchars($keyword); ?>"
            >

            <?php if ($pesanValidasi !== '') : ?>
                <small class="search-error">
                    <?= htmlspecialchars($pesanValidasi); ?>
                </small>
            <?php endif; ?>
        </div>

        <button
            type="submit"
            name="cari"
            value="1"
            class="btn-search"
        >
            Cari
        </button>
    </form>


        <!-- TOMBOL TAMBAH -->

        <a
            href="fo_index.php?page=tambahReservasi"
            class="btn-tambah"
        >
            + Tambah
        </a>

    </div>


    <!-- =================================================
         TABEL RESERVASI
    ================================================== -->

    <div class="reservation-table-card">

        <div class="table-title">

            <h2>Data Reservasi</h2>

        </div>


        <div class="table-responsive">

            <table class="reservation-table">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Kode Reservasi</th>

                        <th>Nama Pemesan</th>

                        <th>Tipe Kamar</th>

                        <th>Nomor Kamar</th>

                        <th>Check-in</th>

                        <th>Check-out</th>

                        <th>Status</th>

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


                        <!-- KODE RESERVASI -->

                        <td>

                            <a
                                href="fo_index.php?page=detailReservasi&id=<?= $row['id_reservasi']; ?>"
                                class="kode-reservasi"
                            >
                                <?= htmlspecialchars($row['kode_reservasi']); ?>
                            </a>

                        </td>


                        <!-- NAMA PEMESAN -->

                        <td>

                            <?= htmlspecialchars(
                                !empty($row['nama_pemesan'])
                                    ? $row['nama_pemesan']
                                    : ($row['username'] ?? '-')
                            ); ?>

                        </td>


                        <!-- TIPE KAMAR -->

                        <td>

                            <?= htmlspecialchars(
                                $row['tipe_kamar'] ?? '-'
                            ); ?>

                        </td>

                        <td>
                            <?= htmlspecialchars($row['nomor_kamar'] ?? '-'); ?>
                        </td>


                        <!-- CHECK IN -->

                        <td>

                            <?php

                            if (!empty($row['check_in'])) {

                                echo date(
                                    'd-m-Y',
                                    strtotime($row['check_in'])
                                );

                            } else {

                                echo '-';

                            }

                            ?>

                        </td>


                        <!-- CHECK OUT -->

                        <td>

                            <?php

                            if (!empty($row['check_out'])) {

                                echo date(
                                    'd-m-Y',
                                    strtotime($row['check_out'])
                                );

                            } else {

                                echo '-';

                            }

                            ?>

                        </td>


                        <!-- STATUS -->

                        <td>

                            <?php

                            $status = $row['status_pemesanan'];

                            $class_status = '';

                            if ($status === 'Divalidasi') {

                                $class_status = 'status-valid';

                            } elseif ($status === 'Dibatalkan') {

                                $class_status = 'status-cancel';

                            } elseif ($status === 'Selesai') {

                                $class_status = 'status-selesai';

                            } else {

                                $class_status = 'status-menunggu';

                            }

                            ?>

                            <span class="status <?= $class_status; ?>">

                                <?= htmlspecialchars($status); ?>

                            </span>

                        </td>


                        <!-- AKSI -->

                        <td>

                            <div class="aksi">


                                <!-- DETAIL -->

                                <a href="fo_index.php?page=detailReservasi&id=<?= $row['id_reservasi']; ?>"
                                class="btn-detail">
                                    Detail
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
                            colspan="8"
                            class="data-kosong"
                        >
                            Data reservasi tidak ditemukan.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


