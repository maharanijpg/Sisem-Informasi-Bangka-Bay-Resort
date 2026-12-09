<?php
require_once __DIR__ . '/../config/koneksi.php';

$query_kamar = mysqli_query(
    $koneksi,
    "SELECT * FROM tabel_tipekamar ORDER BY id_tipekamar ASC"
);
?>

<section id="rooms" class="rooms-section">
    <div class="container">

        <div class="section-header">
            <h3 class="section-title">
                Pilih Kamar Impian Anda
            </h3>
        </div>

        <?php if (mysqli_num_rows($query_kamar) > 0) : ?>

            <div class="rooms-grid">

                <?php while ($kamar = mysqli_fetch_assoc($query_kamar)) : ?>

                    <div
                        class="room-card room-card-click"
                        data-id="<?= (int)$kamar['id_tipekamar']; ?>"
                        data-nama="<?= htmlspecialchars($kamar['nama_tipe'], ENT_QUOTES, 'UTF-8'); ?>"
                        data-deskripsi="<?= htmlspecialchars($kamar['deskripsi'], ENT_QUOTES, 'UTF-8'); ?>"
                        data-kapasitas="<?= htmlspecialchars($kamar['kapasitas'], ENT_QUOTES, 'UTF-8'); ?>"
                        data-foto="/ProyekTI1/Gambar/kamar/<?= htmlspecialchars($kamar['foto_kamar'], ENT_QUOTES, 'UTF-8'); ?>"
                        data-harga-nbf="<?= (float)$kamar['harga_non_breakfast']; ?>"
                        data-harga-bf="<?= (float)$kamar['harga_breakfast']; ?>"
                    >

                        <!-- FOTO -->
                        <div class="room-card__img-wrap">

                            <img
                                src="/ProyekTI1/Gambar/kamar/<?= htmlspecialchars($kamar['foto_kamar']); ?>"
                                alt="<?= htmlspecialchars($kamar['nama_tipe']); ?>"
                                class="room-card__img"
                            >

                            <span class="room-card__badge">
                                <?= htmlspecialchars($kamar['nama_tipe']); ?>
                            </span>

                        </div>

                        <!-- DATA KAMAR -->
                        <div class="room-card__body">

                            <h4 class="room-card__title">
                                <?= htmlspecialchars($kamar['nama_tipe']); ?>
                            </h4>

                            <p class="room-card__desc">
                                <?= htmlspecialchars($kamar['deskripsi']); ?>
                            </p>

                            <div class="room-card__meta">
                                <span class="room-card__meta-item">
                                    👤
                                    <?= htmlspecialchars($kamar['kapasitas']); ?>
                                    Tamu
                                </span>
                            </div>

                            <div class="room-card__actions">
                                <button type="button" class="btn-room-book">
                                    Lihat Detail Kamar
                                </button>
                            </div>

                        </div>
                    </div>

                <?php endwhile; ?>

            </div>

        <?php else : ?>

            <div class="room-empty">
                <p>Belum ada data tipe kamar yang tersedia saat ini.</p>
            </div>

        <?php endif; ?>

    </div>
</section>


<!-- POPUP DETAIL KAMAR -->

<div class="room-detail-modal" id="roomDetailModal">

    <div class="room-detail-box">

        <button
            type="button"
            class="room-detail-close"
            id="closeRoomDetail"
        >
            &times;
        </button>

        <img
            src=""
            alt="Foto Kamar"
            id="detailFoto"
            class="room-detail-img"
        >

        <div class="room-detail-content">

            <h3 id="detailNama"></h3>

            <p id="detailDeskripsi"></p>

            <div class="room-detail-capacity">
                👤 <span id="detailKapasitas"></span> Tamu
            </div>

            <h4>Pilih Paket Kamar</h4>

            <div class="room-package-list">

                <label class="room-package-option">
                    <input
                        type="radio"
                        name="paket_kamar"
                        value="NBF"
                    >

                    <span class="room-package-info">
                        <strong>Room Only (NBF)</strong>
                        <span id="hargaNBF"></span>
                        <small>Tanpa breakfast / malam</small>
                    </span>
                </label>

                <label class="room-package-option">
                    <input
                        type="radio"
                        name="paket_kamar"
                        value="BF"
                    >

                    <span class="room-package-info">
                        <strong>Room + Breakfast (BF)</strong>
                        <span id="hargaBF"></span>
                        <small>Termasuk breakfast / malam</small>
                    </span>
                </label>

            </div>

            <form action="/ProyekTI1/Reservasi.php" method="GET" id="formPesanKamar">

                <input type="hidden" name="id_tipekamar" id="pesanIdKamar">
                <input type="hidden" name="paket" id="pesanPaket">
                <input type="hidden" name="harga" id="pesanHarga">

                <button
                    type="submit"
                    class="btn-room-book room-detail-book"
                    id="btnPesanKamar"
                    disabled
                >
                    Pesan Sekarang
                </button>

            </form>

        </div>

    </div>

</div>

<script>
    const roomCards = document.querySelectorAll('.room-card-click');
const roomModal = document.getElementById('roomDetailModal');
const closeRoomDetail = document.getElementById('closeRoomDetail');

const pilihanPaket = document.querySelectorAll('input[name="paket_kamar"]');
const btnPesanKamar = document.getElementById('btnPesanKamar');

roomCards.forEach(function(card) {

    card.addEventListener('click', function() {

        document.getElementById('detailNama').textContent =
            this.dataset.nama;

        document.getElementById('detailDeskripsi').textContent =
            this.dataset.deskripsi;

        document.getElementById('detailKapasitas').textContent =
            this.dataset.kapasitas;

        document.getElementById('detailFoto').src =
            this.dataset.foto;

        document.getElementById('hargaNBF').textContent =
            'Rp ' + Number(this.dataset.hargaNbf).toLocaleString('id-ID');

        document.getElementById('hargaBF').textContent =
            'Rp ' + Number(this.dataset.hargaBf).toLocaleString('id-ID');

        document.getElementById('pesanIdKamar').value =
            this.dataset.id;

        // Reset pilihan paket setiap popup dibuka
        pilihanPaket.forEach(function(pilihan) {
            pilihan.checked = false;
        });

        document.getElementById('pesanPaket').value = '';
        document.getElementById('pesanHarga').value = '';

        btnPesanKamar.disabled = true;

        // Tampilkan popup
        roomModal.classList.add('show');

    });

});


// Ketika pengunjung memilih paket
pilihanPaket.forEach(function(pilihan) {

    pilihan.addEventListener('change', function() {

        const cardAktif = document.querySelector('.room-card-click[data-id="' +
            document.getElementById('pesanIdKamar').value + '"]');

        if (!cardAktif) return;

        const harga = this.value === 'BF'
            ? cardAktif.dataset.hargaBf
            : cardAktif.dataset.hargaNbf;

        document.getElementById('pesanPaket').value = this.value;
        document.getElementById('pesanHarga').value = harga;

        btnPesanKamar.disabled = false;

    });

});


// Tutup popup
closeRoomDetail.addEventListener('click', function() {
    roomModal.classList.remove('show');
});


// Klik area luar popup
roomModal.addEventListener('click', function(event) {
    if (event.target === roomModal) {
        roomModal.classList.remove('show');
    }
});


// Tombol Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        roomModal.classList.remove('show');
    }
});

</script>