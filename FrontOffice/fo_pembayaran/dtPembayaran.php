<?php

include "../config/koneksi.php";


// =====================================================
// SEARCH KODE RESERVASI
// =====================================================

$keyword = trim($_GET['keyword'] ?? '');
$pesanValidasi = '';

if (isset($_GET['cari']) && $keyword === '') {
    $pesanValidasi = 'Silakan masukkan kode reservasi terlebih dahulu.';
}


// =====================================================
// DATA PEMBAYARAN
// =====================================================

$sql = "
    SELECT
        p.id_pembayaran,
        p.id_reservasi,
        p.tgl_bayar,
        p.metode_byr,
        p.bukti_bayar,
        p.status_bayar,

        r.kode_reservasi,
        r.nama_pemesan

    FROM tabel_pembayaran p

    INNER JOIN tabel_reservasi r
        ON p.id_reservasi = r.id_reservasi

    WHERE p.id_pembayaran = (
        SELECT MAX(p2.id_pembayaran)
        FROM tabel_pembayaran p2
        WHERE p2.id_reservasi = p.id_reservasi
    )
";

if ($keyword !== '') {

    $keywordEscaped = mysqli_real_escape_string(
        $koneksi,
        $keyword
    );

    $sql .= "
        AND r.kode_reservasi LIKE '%$keywordEscaped%'
    ";
}


// =====================================================
// URUTKAN DATA
// =====================================================

$sql .= "
    ORDER BY p.id_pembayaran DESC
";


// =====================================================
// JALANKAN QUERY
// =====================================================

$query = mysqli_query(
    $koneksi,
    $sql
);


if (!$query) {

    die(
        "Gagal mengambil data pembayaran: " .
        mysqli_error($koneksi)
    );

}

?>


<!-- =====================================================
     HALAMAN PEMBAYARAN
===================================================== -->

<div class="reservation-page">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="page-header">

        <div>

            <h1>
                Data Pembayaran
            </h1>

            <p>
                Kelola dan konfirmasi pembayaran reservasi.
            </p>

        </div>

    </div>

    <!-- TOOLBAR PEMBAYARAN -->
    <div class="reservation-toolbar">

        <form
            method="GET"
            action="fo_index.php"
            class="search-form"
            id="formCariPembayaran"
        >

            <input
                type="hidden"
                name="page"
                value="pembayaran"
            >

            <div class="search-input-group">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Masukkan kode reservasi"
                    value="<?= htmlspecialchars($keyword); ?>"
                >

                <?php if ($pesanValidasi !== ''): ?>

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

    </div>


    <!-- =================================================
         CARD TABEL
    ================================================== -->

    <div class="reservation-table-card">
        <div class="table-title">
            <h2>Data Pembayaran</h2>
        </div>

        <!-- =================================================
             TABEL
        ================================================== -->

        <div class="table-responsive">

            <table class="reservation-table payment-table">

                <thead>

                    <tr>

                        <th>
                            No
                        </th>

                        <th>
                            Kode Reservasi
                        </th>

                        <th>
                            Nama Pemesan
                        </th>

                        <th>
                            Metode Pembayaran
                        </th>

                        <th>
                            Tanggal Bayar
                        </th>

                        <th>
                            Bukti Pembayaran
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                <?php

                $no = 1;

                if (mysqli_num_rows($query) > 0):

                    while (
                        $row =
                        mysqli_fetch_assoc($query)
                    ):

                ?>

                    <tr>


                        <!-- NO -->

                        <td>
                            <?= $no++; ?>
                        </td>


                        <!-- KODE RESERVASI -->

                        <td>
                            <a href="fo_index.php?page=detailReservasi&id=<?= (int)$row['id_reservasi']; ?>"
                                class="kode-reservasi">
                                <?= htmlspecialchars($row['kode_reservasi']); ?>
                            </a>
                        </td>


                        <!-- NAMA PEMESAN -->

                        <td>

                            <?= htmlspecialchars(
                                $row['nama_pemesan']
                            ); ?>

                        </td>


                        <!-- METODE PEMBAYARAN -->

                        <td>

                            <?= htmlspecialchars(
                                $row['metode_byr'] ?? '-'
                            ); ?>

                        </td>


                        <!-- TANGGAL BAYAR -->

                        <td>

                            <?php

                            if (
                                !empty(
                                    $row['tgl_bayar']
                                )
                            ) {

                                echo date(
                                    'd-m-Y',
                                    strtotime(
                                        $row['tgl_bayar']
                                    )
                                );

                            } else {

                                echo '-';

                            }

                            ?>

                        </td>

                        <!-- BUKTI PEMBAYARAN -->
                        <td>
                            <?php if (!empty($row['bukti_bayar'])): ?>
                                <a
                                    href="/ProyekTI1/pengunjungHotel/uploads_bukti/<?= rawurlencode(basename($row['bukti_bayar'])); ?>"
                                    target="_blank"
                                    class="btn-detail"
                                >
                                    Lihat Bukti
                                </a>
                            <?php else: ?>
                                <span>-</span>
                            <?php endif; ?>
                        </td>

                        <?php
                            $statusRaw   = trim($row['status_bayar'] ?? '');
                            $statusBayar = strtolower($statusRaw);

                            if ($statusBayar === 'lunas') {
                                $classStatus = 'status-valid';
                            } elseif ($statusBayar === 'ditolak') {
                                $classStatus = 'status-cancel';
                            } elseif ($statusBayar === 'menunggu verifikasi') {
                                $classStatus = 'status-verifikasi';
                            } else {
                                $classStatus = 'status-belum';   // Belum Dibayar
                            }
                        ?>

                        <!-- STATUS -->
                        <td>
                            <span class="status <?= $classStatus; ?>">
                                <?= htmlspecialchars($statusRaw !== '' ? $statusRaw : '-'); ?>
                            </span>
                        </td>

                        <!-- AKSI -->
                        <td>
                            <?php if ($statusBayar === 'lunas'): ?>

                                <span class="status status-valid">Sudah Dikonfirmasi</span>

                            <?php elseif ($statusBayar === 'ditolak'): ?>

                                <span class="status status-cancel">Ditolak</span>       

                            <?php else: ?>

                                <div class="aksi-pembayaran">
                                    <button type="button" class="btn-aksi-konfirmasi"
                                        onclick="bukaModalKonfirmasi(<?= (int)$row['id_pembayaran']; ?>)">
                                        Konfirmasi
                                    </button>

                                    <?php if (!empty($row['bukti_bayar'])): ?>
                                        <button type="button" class="btn-aksi-tolak"
                                            onclick="bukaModalTolak(<?= (int)$row['id_pembayaran']; ?>)">
                                            Tolak
                                        </button>
                                    <?php endif; ?>
                                </div>

                            <?php endif; ?>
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

                            <?php if ($keyword !== ''): ?>

                                Data pembayaran dengan kode reservasi
                                <strong>
                                    <?= htmlspecialchars($keyword); ?>
                                </strong>
                                tidak ditemukan.

                            <?php else: ?>

                                Belum ada data pembayaran.

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

            <div id="modalKonfirmasiPembayaran" class="modal-konfirmasi">
                <div class="modal-konfirmasi-box">
                    <div class="modal-konfirmasi-icon">!</div>

                    <h3>Konfirmasi Pembayaran</h3>
                    <p>Apakah Anda yakin ingin mengonfirmasi pembayaran ini?</p>

                    <form action="fo_index.php" method="GET">
                        <input type="hidden" name="page" value="konfirmasiPembayaran">
                        <input type="hidden" name="id" id="idPembayaranKonfirmasi">

                        <div class="modal-konfirmasi-actions">
                            <button type="button" onclick="tutupModalKonfirmasi()">
                                Batal
                            </button>

                            <button type="submit">
                                Ya, Konfirmasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- MODAL TOLAK PEMBAYARAN -->
            <div id="modalTolakPembayaran" class="modal-konfirmasi">

                <div class="modal-konfirmasi-box">

                    <div class="modal-konfirmasi-icon">!</div>

                    <h3>Tolak Pembayaran</h3>

                    <p>
                        Apakah Anda yakin ingin menolak bukti pembayaran ini?
                        Pengunjung dapat mengunggah ulang bukti pembayaran.
                    </p>

                    <form action="fo_index.php" method="GET">

                        <input
                            type="hidden"
                            name="page"
                            value="tolakPembayaran"
                        >

                        <input
                            type="hidden"
                            name="id"
                            id="idPembayaranTolak"
                        >

                        <div class="modal-konfirmasi-actions">

                            <button
                                type="button"
                                onclick="tutupModalTolak()"
                            >
                                Batal
                            </button>

                            <button type="submit">
                                Ya, Tolak
                            </button>

                        </div>

                    </form>

                </div>

            </div>

            <script>
                function bukaModalKonfirmasi(id) {
                    document.getElementById('idPembayaranKonfirmasi').value = id;
                    document.getElementById('modalKonfirmasiPembayaran').style.display = 'flex';
                }

                function tutupModalKonfirmasi() {
                    document.getElementById('modalKonfirmasiPembayaran').style.display = 'none';
                }

                function bukaModalTolak(id) {
                    document.getElementById('idPembayaranTolak').value = id;
                    document.getElementById('modalTolakPembayaran').style.display = 'flex';
                }

                function tutupModalTolak() {
                    document.getElementById('modalTolakPembayaran').style.display = 'none';
                }
            </script>

        </div>

    </div>

</div>