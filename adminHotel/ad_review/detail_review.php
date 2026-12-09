<?php

require_once __DIR__ . '/../../config/koneksi.php';


/* =====================================================
   CEK ID ULASAN
===================================================== */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    echo popupSiap() . "<script>
        popupAlert('Data ulasan tidak ditemukan.', -1);
    </script>";

    exit;
}


$id_ulasan = (int) $_GET['id'];


/* =====================================================
   AMBIL DATA ULASAN + DATA USER
===================================================== */

$query = mysqli_query(
    $koneksi,

    "SELECT
        u.id_ulasan,
        u.id_user,
        u.rating,
        u.komentar,
        u.tgl_ulasan,

        usr.username,
        usr.email,
        usr.no_hp,
        usr.foto

     FROM tabel_ulasan u

     LEFT JOIN tabel_user usr
        ON u.id_user = usr.id_user

     WHERE u.id_ulasan = $id_ulasan

     LIMIT 1"
);


if (!$query) {

    die(
        "Query gagal: " .
        mysqli_error($koneksi)
    );

}


$ulasan = mysqli_fetch_assoc($query);


if (!$ulasan) {

    echo popupSiap() . "<script>
        popupAlert('Data ulasan tidak ditemukan.', -1);
    </script>";

    exit;
}


$rating = (int) $ulasan['rating'];

?>



<!-- =====================================================
     DETAIL ULASAN
===================================================== -->

<div class="admin-promosi review-detail-page">

    <div class="admin-promosi-card review-detail-card">

        <div class="review-detail-heading">
            <div>
                <span>INFORMASI ULASAN</span>
                <h2>Detail Ulasan</h2>
            </div>

            <span class="review-id">
                ID #<?= (int) $ulasan['id_ulasan']; ?>
            </span>
        </div>

        <!-- DATA PENGUNJUNG -->
        <div class="review-user">

            <div class="review-avatar">
                <?php if (!empty($ulasan['foto'])): ?>
                    <img
                        src="/ProyekTI1/Gambar/profile/<?= rawurlencode(basename($ulasan['foto'])); ?>"
                        alt="Foto pengunjung"
                        onerror="this.style.display='none';"
                    >
                <?php else: ?>
                    <span>
                        <?= strtoupper(substr($ulasan['username'] ?? 'P', 0, 1)); ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="review-user-info">
                <span class="detail-label">NAMA PENGUNJUNG</span>
                <strong><?= htmlspecialchars($ulasan['username'] ?? 'Pengunjung'); ?></strong>
                <small>Pengunjung Bangka Bay Resort</small>
            </div>

        </div>

        <div class="review-info-grid">

            <div class="review-info-item">
                <span class="detail-label">EMAIL</span>
                <strong><?= htmlspecialchars($ulasan['email'] ?? '-'); ?></strong>
            </div>

            <div class="review-info-item">
                <span class="detail-label">NOMOR HP</span>
                <strong><?= htmlspecialchars($ulasan['no_hp'] ?? '-'); ?></strong>
            </div>

            <div class="review-info-item">
                <span class="detail-label">TANGGAL ULASAN</span>
                <strong>
                    <?= !empty($ulasan['tgl_ulasan'])
                        ? date('d-m-Y', strtotime($ulasan['tgl_ulasan']))
                        : '-'; ?>
                </strong>
            </div>

        </div>

        <!-- RATING -->
        <div class="review-rating-box">
            <div>
                <span class="detail-label">RATING PENGUNJUNG</span>

                <div class="review-stars">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span><?= $i <= $rating ? '★' : '☆'; ?></span>
                    <?php endfor; ?>
                </div>
            </div>

            <strong class="review-rating-number">
                <?= $rating; ?><small>/5</small>
            </strong>
        </div>

        <!-- KOMENTAR -->
        <div class="review-comment-box">
            <span class="detail-label">ISI ULASAN</span>

            <p><?= htmlspecialchars($ulasan['komentar'] ?? '-'); ?></p>
        </div>

        <!-- ACTION -->
        <div class="review-detail-actions">

            <a href="ad_index.php?page=dt_review" class="review-btn-back">
                Kembali
            </a>

            <form
                action="hapus_review.php"
                method="POST"
                onsubmit="return popupKonfirmasi(this, 'Apakah kamu yakin ingin menghapus ulasan ini?');"
            >
                <input
                    type="hidden"
                    name="id_ulasan"
                    value="<?= (int) $ulasan['id_ulasan']; ?>"
                >

                <button
                    type="submit"
                    name="hapus_ulasan"
                    class="review-btn-delete"
                >
                    Hapus Ulasan
                </button>
            </form>

        </div>

    </div>

</div>

<style>