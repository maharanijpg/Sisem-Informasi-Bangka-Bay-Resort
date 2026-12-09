<?php

require_once __DIR__ . '/../../config/koneksi.php';


/* =====================================================
   AMBIL DATA ULASAN + USER
===================================================== */

$query_ulasan = mysqli_query(
    $koneksi,

    "SELECT
        u.id_ulasan,
        u.id_user,
        u.rating,
        u.komentar,
        u.tgl_ulasan,
        usr.username,
        usr.email

     FROM tabel_ulasan u

     LEFT JOIN tabel_user usr
        ON u.id_user = usr.id_user

     ORDER BY u.id_ulasan DESC"
);


if (!$query_ulasan) {

    die(
        "Query gagal: " .
        mysqli_error($koneksi)
    );

}

?>


<!-- =====================================================
     HALAMAN KELOLA ULASAN
===================================================== -->

<div class="admin-promosi">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="admin-promosi-header">

        <div>

            <span class="admin-promosi-label">
                KELOLA ULASAN
            </span>

            <h1>
                Ulasan Pengunjung
            </h1>

            <p>
                Kelola ulasan dan komentar yang diberikan
                oleh pengunjung Bangka Bay Resort.
            </p>

        </div>

    </div>


    <!-- =================================================
         CARD DATA ULASAN
    ================================================== -->

    <div class="admin-promosi-card">


        <!-- HEADER CARD -->

        <div class="admin-promosi-card-header">

            <div>

                <span>
                    DAFTAR ULASAN
                </span>

                <h2>
                    Ulasan Pengunjung
                </h2>

            </div>

        </div>


        <!-- =================================================
             WRAPPER TABEL
        ================================================== -->

        <div class="admin-table-wrap">

            <table class="admin-promosi-table">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Pengunjung</th>

                        <th>Rating</th>

                        <th>Ulasan</th>

                        <th>Tanggal</th>

                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>

                <?php if (mysqli_num_rows($query_ulasan) > 0): ?>

                    <?php

                    $no = 1;

                    while (
                        $ulasan =
                        mysqli_fetch_assoc($query_ulasan)
                    ):

                    ?>

                        <tr>


                            <!-- =================================
                                 NO
                            ================================== -->

                            <td>
                                <?= $no++; ?>
                            </td>


                            <!-- =================================
                                 PENGUNJUNG
                            ================================== -->

                            <td>

                                <strong>

                                    <?= htmlspecialchars(
                                        $ulasan['username']
                                        ?? 'Pengunjung'
                                    ); ?>

                                </strong>

                                <?php if (!empty($ulasan['email'])): ?>

                                    <small
                                        style="
                                            display:block;
                                            margin-top:4px;
                                            color:#9a8b80;
                                            font-size:10px;
                                        "
                                    >
                                        <?= htmlspecialchars(
                                            $ulasan['email']
                                        ); ?>
                                    </small>

                                <?php endif; ?>

                            </td>


                            <!-- =================================
                                 RATING
                            ================================== -->

                            <td>

                                <span
                                    style="
                                        color:#d99a00;
                                        font-size:14px;
                                        letter-spacing:2px;
                                        white-space:nowrap;
                                    "
                                >

                                    <?php

                                    $rating =
                                        (int) $ulasan['rating'];

                                    for (
                                        $i = 1;
                                        $i <= 5;
                                        $i++
                                    ) {

                                        echo $i <= $rating
                                            ? '★'
                                            : '☆';

                                    }

                                    ?>

                                </span>

                            </td>


                            <!-- =================================
                                 ULASAN
                            ================================== -->

                            <td>

                                <div
                                    class="promo-description"
                                    title="<?= htmlspecialchars(
                                        $ulasan['komentar']
                                    ); ?>"
                                >

                                    <?= htmlspecialchars(
                                        $ulasan['komentar']
                                    ); ?>

                                </div>

                            </td>


                            <!-- =================================
                                 TANGGAL
                            ================================== -->

                            <td>

                                <?= date(
                                    'd-m-Y',
                                    strtotime(
                                        $ulasan['tgl_ulasan']
                                    )
                                ); ?>

                            </td>


                            <!-- =================================
                                 AKSI
                            ================================== -->

                            <td>

                                <div class="promo-action">


                                    <!-- DETAIL -->

                                    <a
                                        href="ad_index.php?page=detail_review&id=<?= (int)$ulasan['id_ulasan']; ?>"
                                        class="promo-edit"
                                    >
                                        Detail
                                    </a>


                                    <!-- HAPUS -->

                                    <form
                                        action="ad_review/hapus_review.php"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="
                                            return popupKonfirmasi(this, 
                                                'Apakah kamu yakin ingin menghapus ulasan ini?'
                                            );
                                        "
                                    >

                                        <input
                                            type="hidden"
                                            name="id_ulasan"
                                            value="<?= (int)$ulasan['id_ulasan']; ?>"
                                        >

                                        <button
                                            type="submit"
                                            name="hapus_ulasan"
                                            class="promo-delete"
                                            style="
                                                border:none;
                                                cursor:pointer;
                                            "
                                        >
                                            Hapus
                                        </button>

                                    </form>


                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>


                <?php else: ?>

                    <tr>

                        <td
                            colspan="6"
                            class="promo-empty"
                        >
                            Belum ada ulasan dari pengunjung.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>