<?php

require_once __DIR__ . '/../../config/koneksi.php';


/* =====================================================
   AMBIL DATA TIPE KAMAR
===================================================== */

$query_kamar = mysqli_query(
    $koneksi,

    "SELECT *
     FROM tabel_tipekamar
     ORDER BY id_tipekamar DESC"
);


if (!$query_kamar) {

    die(
        "Query gagal: " .
        mysqli_error($koneksi)
    );
}

?>


<!-- =====================================================
     HALAMAN INFORMASI KAMAR
===================================================== -->

<div class="admin-promosi">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="admin-promosi-header">

        <div>

            <span class="admin-promosi-label">
                KELOLA INFORMASI KAMAR
            </span>

            <h1>
                Informasi Kamar Bangka Bay Resort
            </h1>

            <p>
                Kelola informasi tipe kamar dan fasilitas
                yang tersedia di Bangka Bay Resort.
            </p>

        </div>

    </div>


    <!-- =================================================
         CARD DATA KAMAR
    ================================================== -->

    <div class="admin-promosi-card">


        <!-- HEADER CARD -->

        <div class="admin-promosi-card-header">

            <div>

                <span>
                    DAFTAR TIPE KAMAR
                </span>

                <h2>
                    Informasi Kamar Tersedia
                </h2>

            </div>


            <!-- TOMBOL TAMBAH -->

            <button
                type="button"
                class="admin-promosi-add"
                id="btnTambahKamar"
            >
                + Tambah Tipe Kamar
            </button>

        </div>


        <!-- =================================================
             TABEL KAMAR
             BAGIAN INI YANG AKAN SCROLL
        ================================================== -->

        <div
            class="admin-promosi-table-wrap admin-kamar-table-wrap"
        >

            <table class="admin-promosi-table admin-kamar-table">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Foto</th>

                        <th>Nama Tipe</th>

                        <th>Deskripsi</th>

                        <th>Harga Tanpa Breakfast</th>
                        <th>Harga Include Breakfast</th>
                        <th>Kapasitas</th>

                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>

                <?php if (mysqli_num_rows($query_kamar) > 0): ?>

                    <?php

                    $no = 1;

                    while (
                        $kamar =
                        mysqli_fetch_assoc($query_kamar)
                    ):

                    ?>

                        <tr>


                            <!-- NO -->

                            <td>
                                <?= $no++; ?>
                            </td>


                            <!-- FOTO -->

                            <td>

                                <div class="promo-table-image">

                                    <?php if (
                                        !empty($kamar['foto_kamar'])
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

                                        <div class="promo-no-image">
                                            BBR
                                        </div>

                                    <?php endif; ?>

                                </div>

                            </td>


                            <!-- NAMA TIPE -->

                            <td>

                                <strong>
                                    <?= htmlspecialchars(
                                        $kamar['nama_tipe']
                                    ); ?>
                                </strong>

                            </td>


                            <!-- DESKRIPSI -->

                            <td>

                                <div class="promo-description">

                                    <?= htmlspecialchars(
                                        $kamar['deskripsi']
                                    ); ?>

                                </div>

                            </td>


                            <!-- HARGA -->

                            <!-- HARGA TANPA BREAKFAST -->
                            <td>
                                <strong class="promo-discount">
                                    Rp <?= number_format($kamar['harga_non_breakfast'], 0, ',', '.'); ?>
                                </strong>
                            </td>

                            <!-- HARGA INCLUDE BREAKFAST -->
                            <td>
                                <strong class="promo-discount">
                                    Rp <?= number_format($kamar['harga_breakfast'], 0, ',', '.'); ?>
                                </strong>
                            </td>


                            <!-- KAPASITAS -->

                            <td>

                                <?= htmlspecialchars(
                                    $kamar['kapasitas']
                                ); ?>

                            </td>


                            <!-- AKSI -->

                            <td>

                                <div class="promo-action">


                                    <!-- EDIT -->

                                    <a
                                        href="#"
                                        class="promo-edit btn-edit-kamar"

                                        data-id="<?= (int)$kamar['id_tipekamar']; ?>"

                                        data-nama="<?= htmlspecialchars(
                                            $kamar['nama_tipe'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>"

                                        data-deskripsi="<?= htmlspecialchars(
                                            $kamar['deskripsi'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>"

                                        data-harga-non-breakfast="<?= htmlspecialchars(
                                            $kamar['harga_non_breakfast'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>"

                                        data-harga-breakfast="<?= htmlspecialchars(
                                            $kamar['harga_breakfast'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>"

                                        data-kapasitas="<?= htmlspecialchars(
                                            $kamar['kapasitas'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>"

                                        data-foto="<?= htmlspecialchars($kamar['foto_kamar'], ENT_QUOTES, 'UTF-8'); ?>"
                                    >
                                        Edit
                                    </a>


                                    <!-- HAPUS -->

                                    <a
                                        href="#"
                                        class="promo-delete btn-hapus-kamar"

                                        data-id="<?= (int)$kamar['id_tipekamar']; ?>"

                                        data-nama="<?= htmlspecialchars(
                                            $kamar['nama_tipe'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>"
                                    >
                                        Hapus
                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td
                            colspan="8"
                            class="admin-promosi-empty"
                        >
                            Belum ada data tipe kamar.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- =====================================================
     POPUP TAMBAH KAMAR
===================================================== -->

<div
    class="promo-modal"
    id="kamarModal"
>

    <div class="promo-modal-box">

        <div class="promo-modal-header">

            <div>

                <span>
                    KELOLA INFORMASI KAMAR
                </span>

                <h2>
                    Tambah Tipe Kamar
                </h2>

            </div>

            <button
                type="button"
                class="promo-modal-close"
                id="btnTutupKamar"
            >
                &times;
            </button>

        </div>


        <form
            action="ad_informasikamar/tambah_infromasikamar.php"
            method="POST"
            enctype="multipart/form-data"
            class="admin-promosi-form"
        >


            <!-- NAMA TIPE -->

            <div class="admin-form-group">

                <label>
                    Nama Tipe Kamar
                </label>

                <input
                    type="text"
                    name="nama_tipe"
                    required
                    maxlength="50"
                    placeholder="Contoh: Deluxe Room"
                >

            </div>


            <!-- DESKRIPSI -->

            <div class="admin-form-group">

                <label>
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    rows="4"
                    required
                    maxlength="10000"
                    placeholder="Masukkan deskripsi kamar"
                ></textarea>

            </div>


            <!-- HARGA & KAPASITAS -->

            <div class="admin-form-row">

                <div class="admin-form-group">
                <label>Harga Tanpa Breakfast</label>
                <input
                    type="number"
                    name="harga_non_breakfast"
                    min="0"
                    required
                >
            </div>

            <div class="admin-form-group">
                <label>Harga Include Breakfast</label>
                <input
                    type="number"
                    name="harga_breakfast"
                    min="0"
                    required
                >
            </div>


                <div class="admin-form-group">

                    <label>
                        Kapasitas
                    </label>

                    <input
                        type="text"
                        name="kapasitas"
                        maxlength="50"
                        required
                        placeholder="Contoh: 2 Orang"
                    >

                </div>

            </div>


            <!-- FOTO -->

            <div class="admin-form-group">

                <label>
                    Foto Kamar
                </label>

                <input
                    type="file"
                    name="foto_kamar"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small>
                    JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                </small>

            </div>


            <!-- ACTION -->

            <div class="promo-modal-action">

                <button
                    type="button"
                    class="admin-promosi-cancel"
                    id="btnBatalKamar"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    name="simpan"
                    class="admin-promosi-submit"
                >
                    Simpan Tipe Kamar
                </button>

            </div>

        </form>

    </div>

</div>


<!-- =====================================================
     POPUP EDIT KAMAR
===================================================== -->

<div class="promo-modal" id="editKamarModal">

    <div class="promo-modal-box">

        <div class="promo-modal-header">
            <div>
                <span>KELOLA INFORMASI KAMAR</span>
                <h2>Edit Tipe Kamar</h2>
            </div>

            <button
                type="button"
                class="promo-modal-close"
                id="btnTutupEditKamar"
            >
                &times;
            </button>
        </div>

        <form
            action="ad_informasikamar/edit_informasikamar.php"
            method="POST"
            enctype="multipart/form-data"
            class="admin-promosi-form"
        >

            <input
                type="hidden"
                name="id_tipekamar"
                id="edit_id_tipekamar"
            >

            <div class="admin-form-group">
                <label>Nama Tipe Kamar</label>
                <input
                    type="text"
                    name="nama_tipe"
                    id="edit_nama_tipe"
                    maxlength="50"
                    required
                >
            </div>

            <div class="admin-form-group">
                <label>Deskripsi</label>
                <textarea
                    name="deskripsi"
                    id="edit_deskripsi_kamar"
                    rows="4"
                    maxlength="10000"
                    required
                ></textarea>
            </div>

            <div class="admin-form-row">
                <div class="admin-form-group">
                    <label>Harga Tanpa Breakfast / Malam</label>
                    <input
                        type="number"
                        name="harga_non_breakfast"
                        id="edit_harga_non_breakfast"
                        min="0"
                        step="1000"
                        required
                    >
                </div>

                <div class="admin-form-group">
                    <label>Harga Include Breakfast / Malam</label>
                    <input
                        type="number"
                        name="harga_breakfast"
                        id="edit_harga_breakfast"
                        min="0"
                        step="1000"
                        required
                    >
                </div>
            </div>

            <div class="admin-form-group">
                <label>Kapasitas</label>
                <input
                    type="text"
                    name="kapasitas"
                    id="edit_kapasitas"
                    maxlength="50"
                    required
                >
            </div>

            <!-- FOTO KAMAR -->
            <div class="admin-form-group">

                <label>Ganti Foto Kamar</label>

                <input
                    type="file"
                    name="foto_kamar"
                    id="edit_foto_kamar"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small>
                    Kosongkan jika tidak ingin mengganti foto.
                </small>

            </div>

            <div class="promo-modal-action">
                <button
                    type="button"
                    class="admin-promosi-cancel"
                    id="btnBatalEditKamar"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    name="simpan"
                    class="admin-promosi-submit"
                >
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>




<!-- =====================================================
     POPUP HAPUS KAMAR
===================================================== -->

<div
    class="promo-modal"
    id="hapusKamarModal"
>

    <div class="promo-modal-box promo-delete-box">

        <div class="promo-modal-header">

            <div>

                <span>
                    KONFIRMASI
                </span>

                <h2>
                    Hapus Tipe Kamar
                </h2>

            </div>

            <button
                type="button"
                class="promo-modal-close"
                id="btnTutupHapusKamar"
            >
                &times;
            </button>

        </div>


        <div class="promo-delete-content">

            <p>
                Apakah kamu yakin ingin menghapus tipe kamar:
            </p>

            <strong
                id="hapus_nama_tipe"
            ></strong>

            <p class="promo-delete-warning">
                Data yang sudah dihapus tidak dapat dikembalikan.
            </p>

        </div>


        <form
            action="ad_informasikamar/hapus_informasikamar.php"
            method="POST"
        >

            <input
                type="hidden"
                name="id_tipekamar"
                id="hapus_id_tipekamar"
            >


            <div class="promo-modal-action">

                <button
                    type="button"
                    class="admin-promosi-cancel"
                    id="btnBatalHapusKamar"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    name="hapus_kamar"
                    class="admin-promosi-delete-confirm"
                >
                    Hapus Tipe Kamar
                </button>

            </div>

        </form>

    </div>

</div>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

/* =====================================================
   TAMBAH KAMAR
===================================================== */

const kamarModal =
    document.getElementById('kamarModal');

const btnTambahKamar =
    document.getElementById('btnTambahKamar');

const btnTutupKamar =
    document.getElementById('btnTutupKamar');

const btnBatalKamar =
    document.getElementById('btnBatalKamar');


if (btnTambahKamar) {

    btnTambahKamar.addEventListener(
        'click',
        function () {

            kamarModal.classList.add('show');

        }
    );

}


if (btnTutupKamar) {

    btnTutupKamar.addEventListener(
        'click',
        function () {

            kamarModal.classList.remove('show');

        }
    );

}


if (btnBatalKamar) {

    btnBatalKamar.addEventListener(
        'click',
        function () {

            kamarModal.classList.remove('show');

        }
    );

}


/* =====================================================
   EDIT KAMAR
===================================================== */

const editKamarModal =
    document.getElementById('editKamarModal');

const tombolEditKamar =
    document.querySelectorAll('.btn-edit-kamar');

tombolEditKamar.forEach(
    function (tombol) {

        tombol.addEventListener(
            'click',
            function (event) {

                event.preventDefault();

                const id =
                    this.dataset.id;

                const nama =
                    this.dataset.nama;

                const deskripsi =
                    this.dataset.deskripsi;

                const hargaNonBreakfast =
                    this.dataset.hargaNonBreakfast;

                const hargaBreakfast =
                    this.dataset.hargaBreakfast;

                const kapasitas =
                    this.dataset.kapasitas;


                // ID KAMAR
                document.getElementById(
                    'edit_id_tipekamar'
                ).value = id;


                // NAMA TIPE
                document.getElementById(
                    'edit_nama_tipe'
                ).value = nama;


                // DESKRIPSI
                document.getElementById(
                    'edit_deskripsi_kamar'
                ).value = deskripsi;


                // HARGA TANPA BREAKFAST
                document.getElementById(
                    'edit_harga_non_breakfast'
                ).value = hargaNonBreakfast;


                // HARGA INCLUDE BREAKFAST
                document.getElementById(
                    'edit_harga_breakfast'
                ).value = hargaBreakfast;


                // KAPASITAS
                document.getElementById(
                    'edit_kapasitas'
                ).value = kapasitas;


                // TAMPILKAN MODAL
                editKamarModal.classList.add(
                    'show'
                );

            }
        );

    }
);


const btnTutupEditKamar =
    document.getElementById(
        'btnTutupEditKamar'
    );


const btnBatalEditKamar =
    document.getElementById(
        'btnBatalEditKamar'
    );


if (btnTutupEditKamar) {

    btnTutupEditKamar.addEventListener(
        'click',
        function () {

            editKamarModal.classList.remove(
                'show'
            );

        }
    );

}


if (btnBatalEditKamar) {

    btnBatalEditKamar.addEventListener(
        'click',
        function () {

            editKamarModal.classList.remove(
                'show'
            );

        }
    );

}


/* =====================================================
   HAPUS KAMAR
===================================================== */

const hapusKamarModal =
    document.getElementById(
        'hapusKamarModal'
    );


const tombolHapusKamar =
    document.querySelectorAll(
        '.btn-hapus-kamar'
    );


tombolHapusKamar.forEach(
    function (tombol) {

        tombol.addEventListener(
            'click',
            function (event) {

                event.preventDefault();


                const id =
                    this.dataset.id;

                const nama =
                    this.dataset.nama;


                document.getElementById(
                    'hapus_id_tipekamar'
                ).value = id;


                document.getElementById(
                    'hapus_nama_tipe'
                ).textContent = nama;


                hapusKamarModal.classList.add(
                    'show'
                );

            }
        );

    }
);


const btnTutupHapusKamar =
    document.getElementById(
        'btnTutupHapusKamar'
    );


const btnBatalHapusKamar =
    document.getElementById(
        'btnBatalHapusKamar'
    );


if (btnTutupHapusKamar) {

    btnTutupHapusKamar.addEventListener(
        'click',
        function () {

            hapusKamarModal.classList.remove(
                'show'
            );

        }
    );

}


if (btnBatalHapusKamar) {

    btnBatalHapusKamar.addEventListener(
        'click',
        function () {

            hapusKamarModal.classList.remove(
                'show'
            );

        }
    );

}


/* =====================================================
   KLIK DI LUAR POPUP
===================================================== */

document.querySelectorAll(
    '.promo-modal'
).forEach(
    function (modal) {

        modal.addEventListener(
            'click',
            function (event) {

                if (
                    event.target === modal
                ) {

                    modal.classList.remove(
                        'show'
                    );

                }

            }
        );

    }
);


/* =====================================================
   ESCAPE
===================================================== */

document.addEventListener(
    'keydown',
    function (event) {

        if (
            event.key === 'Escape'
        ) {

            document
                .querySelectorAll(
                    '.promo-modal.show'
                )
                .forEach(
                    function (modal) {

                        modal.classList.remove(
                            'show'
                        );

                    }
                );

        }

    }
);

</script>
