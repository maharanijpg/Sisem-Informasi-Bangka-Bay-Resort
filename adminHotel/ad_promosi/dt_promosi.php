<?php

include "../config/koneksi.php";

/* =====================================================
   PROSES EDIT PROMOSI
===================================================== */

if (isset($_POST['edit_promosi'])) {

    $id = mysqli_real_escape_string(
        $koneksi,
        $_POST['id_promosi'] ?? ''
    );

    $nama_promosi = mysqli_real_escape_string(
        $koneksi,
        trim($_POST['nama_promosi'] ?? '')
    );

    $deskripsi = mysqli_real_escape_string(
        $koneksi,
        trim($_POST['deskripsi'] ?? '')
    );

    $diskon = (float) ($_POST['diskon'] ?? 0);

    $status = mysqli_real_escape_string(
        $koneksi,
        $_POST['status'] ?? 'Aktif'
    );

    if (
        empty($id) ||
        empty($nama_promosi) ||
        empty($deskripsi)
    ) {

        echo popupSiap() . "<script>
            popupAlert('Semua data promosi wajib diisi!', 'ad_index.php?page=dt_promosi');
        </script>";

        exit;
    }

    if ($diskon < 0 || $diskon > 100) {

        echo popupSiap() . "<script>
            popupAlert('Diskon harus antara 0 sampai 100!', 'ad_index.php?page=dt_promosi');
        </script>";

        exit;
    }

    /* Ambil data lama */

    $get_lama = mysqli_query(
        $koneksi,
        "SELECT foto
         FROM tabel_promosi
         WHERE id_promosi = '$id'"
    );

    $data_lama = mysqli_fetch_assoc($get_lama);

    if (!$data_lama) {

        echo popupSiap() . "<script>
            popupAlert('Data promosi tidak ditemukan!', 'ad_index.php?page=dt_promosi');
        </script>";

        exit;
    }

    $foto_baru = $data_lama['foto'];

    $folder_foto = "../Gambar/promosi/";


    /* =================================================
       UPLOAD FOTO BARU
    ================================================= */

    if (
        isset($_FILES['foto']) &&
        $_FILES['foto']['error'] === UPLOAD_ERR_OK
    ) {

        $nama_file = $_FILES['foto']['name'];
        $tmp_file  = $_FILES['foto']['tmp_name'];
        $ukuran    = $_FILES['foto']['size'];

        $ekstensi = strtolower(
            pathinfo(
                $nama_file,
                PATHINFO_EXTENSION
            )
        );

        $allowed = [
            'jpg',
            'jpeg',
            'png',
            'webp'
        ];

        if (!in_array($ekstensi, $allowed)) {

            echo popupSiap() . "<script>
                popupAlert('Format foto harus JPG, JPEG, PNG, atau WEBP!', 'ad_index.php?page=dt_promosi');
            </script>";

            exit;
        }

        if ($ukuran > 10 * 1024 * 1024) {

            echo popupSiap() . "<script>
                popupAlert('Ukuran foto maksimal 2 MB!', 'ad_index.php?page=dt_promosi');
            </script>";

            exit;
        }

        if (!is_dir($folder_foto)) {
            mkdir($folder_foto, 0777, true);
        }

        $nama_foto =
            "PROMO_" .
            uniqid() .
            "_" .
            time() .
            "." .
            $ekstensi;

        if (
            move_uploaded_file(
                $tmp_file,
                $folder_foto . $nama_foto
            )
        ) {

            /* Hapus foto lama */

            if (
                !empty($data_lama['foto']) &&
                file_exists(
                    $folder_foto . $data_lama['foto']
                )
            ) {

                unlink(
                    $folder_foto . $data_lama['foto']
                );
            }

            $foto_baru = $nama_foto;

        } else {

            echo popupSiap() . "<script>
                popupAlert('Foto gagal diupload!', 'ad_index.php?page=dt_promosi');
            </script>";

            exit;
        }
    }


    /* =================================================
       UPDATE DATABASE
    ================================================= */

    $foto_aman = mysqli_real_escape_string(
        $koneksi,
        $foto_baru
    );

    $query_edit = mysqli_query(
        $koneksi,

        "UPDATE tabel_promosi SET

            nama_promosi = '$nama_promosi',

            deskripsi = '$deskripsi',

            diskon = '$diskon',

            foto = '$foto_aman',

            status = '$status'

        WHERE id_promosi = '$id'"
    );


    if ($query_edit) {

        echo popupSiap() . "<script>

            popupAlert('Promosi berhasil diubah!', 'ad_index.php?page=dt_promosi');

        </script>";

        exit;

    } else {

        echo popupSiap() . "<script>

            popupAlert('Gagal mengubah promosi: " .
            addslashes(mysqli_error($koneksi)) .
            "', 'ad_index.php?page=dt_promosi');

        </script>";

        exit;
    }
}


/* =====================================================
   PROSES HAPUS PROMOSI
===================================================== */

if (isset($_POST['hapus_promosi'])) {

    $id = mysqli_real_escape_string(
        $koneksi,
        $_POST['id_promosi'] ?? ''
    );

    if (empty($id)) {

        echo popupSiap() . "<script>
            popupAlert('ID promosi tidak ditemukan!', 'ad_index.php?page=dt_promosi');
        </script>";

        exit;
    }


    /* Ambil foto */

    $get_foto = mysqli_query(
        $koneksi,

        "SELECT foto
         FROM tabel_promosi
         WHERE id_promosi = '$id'"
    );

    $data_foto = mysqli_fetch_assoc($get_foto);

    $folder_foto = "../Gambar/promosi/";


    /* Hapus file foto */

    if (
        $data_foto &&
        !empty($data_foto['foto']) &&
        file_exists(
            $folder_foto . $data_foto['foto']
        )
    ) {

        unlink(
            $folder_foto . $data_foto['foto']
        );
    }


    /* Hapus data */

    $query_hapus = mysqli_query(
        $koneksi,

        "DELETE FROM tabel_promosi
         WHERE id_promosi = '$id'"
    );


    if ($query_hapus) {

        echo popupSiap() . "<script>

            popupAlert('Promosi berhasil dihapus!', 'ad_index.php?page=dt_promosi');

        </script>";

        exit;

    } else {

        echo popupSiap() . "<script>

            popupAlert('Gagal menghapus promosi: " .
            addslashes(mysqli_error($koneksi)) .
            "', 'ad_index.php?page=dt_promosi');

        </script>";

        exit;
    }
}


/* =====================================================
   AMBIL DATA PROMOSI
===================================================== */

$query_promosi = mysqli_query(
    $koneksi,

    "SELECT *
     FROM tabel_promosi
     ORDER BY id_promosi DESC"
);

if (!$query_promosi) {

    die(
        "Query gagal: " .
        mysqli_error($koneksi)
    );
}

?>


<!-- =====================================================
     HALAMAN PROMOSI
===================================================== -->

<div class="admin-promosi">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="admin-promosi-header">

        <div>

            <span class="admin-promosi-label">
                KELOLA PROMOSI
            </span>

            <h1>
                Promosi Bangka Bay Resort
            </h1>

            <p>
                Kelola informasi promo dan penawaran
                yang tersedia di Bangka Bay Resort.
            </p>

        </div>

    </div>


    <!-- =================================================
         CARD DATA PROMOSI
    ================================================== -->

    <div class="admin-promosi-card">


        <!-- HEADER CARD -->

        <div class="admin-promosi-card-header">

            <div>

                <span>
                    DAFTAR PROMOSI
                </span>

                <h2>
                    Promosi Aktif & Tersedia
                </h2>

            </div>


            <!-- TOMBOL TAMBAH -->

            <button
                type="button"
                class="admin-promosi-add"
                id="btnTambahPromosi"
            >
                + Tambah Promosi
            </button>

        </div>


        <!-- =================================================
             TABEL PROMOSI
        ================================================== -->

        <div class="admin-promosi-table-wrap">

            <table class="admin-promosi-table">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Foto</th>

                        <th>Nama Promosi</th>

                        <th>Deskripsi</th>

                        <th>Diskon</th>

                        <th>Status</th>

                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>

                <?php if (mysqli_num_rows($query_promosi) > 0): ?>

                    <?php
                    $no = 1;

                    while (
                        $promo =
                        mysqli_fetch_assoc($query_promosi)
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
                                        !empty($promo['foto'])
                                    ): ?>

                                        <img
                                            src="/ProyekTI1/Gambar/promosi/<?= htmlspecialchars($promo['foto']); ?>"
                                            alt="<?= htmlspecialchars($promo['nama_promosi']); ?>"
                                        >

                                    <?php else: ?>

                                        <div class="promo-no-image">
                                            BBR
                                        </div>

                                    <?php endif; ?>

                                </div>

                            </td>


                            <!-- NAMA -->

                            <td>

                                <strong>
                                    <?= htmlspecialchars(
                                        $promo['nama_promosi']
                                    ); ?>
                                </strong>

                            </td>


                            <!-- DESKRIPSI -->

                            <td>

                                <div class="promo-description">

                                    <?= htmlspecialchars(
                                        $promo['deskripsi']
                                    ); ?>

                                </div>

                            </td>


                            <!-- DISKON -->

                            <td>

                                <strong class="promo-discount">

                                    <?= rtrim(
                                        rtrim(
                                            number_format(
                                                $promo['diskon'],
                                                2,
                                                ',',
                                                '.'
                                            ),
                                            '0'
                                        ),
                                        ','
                                    ); ?>%

                                </strong>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <?php if (
                                    strtolower(
                                        trim($promo['status'])
                                    ) === 'aktif'
                                ): ?>

                                    <span
                                        class="admin-status aktif"
                                    >
                                        Aktif
                                    </span>

                                <?php else: ?>

                                    <span
                                        class="admin-status nonaktif"
                                    >
                                        Tidak Aktif
                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- AKSI -->

                                <td>

                                    <div class="promo-action">

                                        <!-- EDIT -->
                                        <a
                                            href="#"
                                            class="promo-edit btn-edit-promosi"
                                            data-id="<?= (int)$promo['id_promosi']; ?>"
                                            data-nama="<?= htmlspecialchars($promo['nama_promosi'], ENT_QUOTES, 'UTF-8'); ?>"
                                            data-deskripsi="<?= htmlspecialchars($promo['deskripsi'], ENT_QUOTES, 'UTF-8'); ?>"
                                            data-diskon="<?= htmlspecialchars($promo['diskon'], ENT_QUOTES, 'UTF-8'); ?>"
                                            data-status="<?= htmlspecialchars($promo['status'], ENT_QUOTES, 'UTF-8'); ?>"
                                        >
                                            Edit
                                        </a>


                                        <!-- HAPUS -->
                                        <a
                                            href="#"
                                            class="promo-delete btn-hapus-promosi"
                                            data-id="<?= (int)$promo['id_promosi']; ?>"
                                            data-nama="<?= htmlspecialchars($promo['nama_promosi'], ENT_QUOTES, 'UTF-8'); ?>"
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
                            colspan="7"
                            class="admin-promosi-empty"
                        >
                            Belum ada data promosi.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- =====================================================
     POPUP TAMBAH PROMOSI
===================================================== -->

<div
    class="promo-modal"
    id="promoModal"
>

    <div class="promo-modal-box">

        <div class="promo-modal-header">

            <div>

                <span>
                    KELOLA PROMOSI
                </span>

                <h2>
                    Tambah Promosi
                </h2>

            </div>

            <button
                type="button"
                class="promo-modal-close"
                id="btnTutupPromosi"
            >
                &times;
            </button>

        </div>


        <form
            action="ad_promosi/tambah_promosi.php"
            method="POST"
            enctype="multipart/form-data"
            class="admin-promosi-form"
        >

            <div class="admin-form-group">

                <label>
                    Nama Promosi
                </label>

                <input
                    type="text"
                    name="nama_promosi"
                    required
                    placeholder="Masukkan nama promosi"
                >

            </div>


            <div class="admin-form-group">

                <label>
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    rows="4"
                    required
                    placeholder="Masukkan deskripsi promosi"
                ></textarea>

            </div>


            <div class="admin-form-row">

                <div class="admin-form-group">

                    <label>
                        Diskon (%)
                    </label>

                    <input
                        type="number"
                        name="diskon"
                        min="0"
                        max="100"
                        step="0.01"
                        required
                        placeholder="Contoh: 20"
                    >

                </div>


                <div class="admin-form-group">

                    <label>
                        Status
                    </label>

                    <select
                        name="status"
                    >

                        <option value="Aktif">
                            Aktif
                        </option>

                        <option value="Tidak Aktif">
                            Tidak Aktif
                        </option>

                    </select>

                </div>

            </div>


            <div class="admin-form-group">

                <label>
                    Foto Promosi
                </label>

                <input
                    type="file"
                    name="foto"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small>
                    JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                </small>

            </div>


            <div class="promo-modal-action">

                <button
                    type="button"
                    class="admin-promosi-cancel"
                    id="btnBatalPromosi"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    name="simpan"
                    class="admin-promosi-submit"
                >
                    Simpan Promosi
                </button>

            </div>

        </form>

    </div>

</div>


<!-- =====================================================
     POPUP EDIT PROMOSI
===================================================== -->

<div
    class="promo-modal"
    id="editPromoModal"
>

    <div class="promo-modal-box">

        <div class="promo-modal-header">

            <div>

                <span>
                    KELOLA PROMOSI
                </span>

                <h2>
                    Edit Promosi
                </h2>

            </div>

            <button
                type="button"
                class="promo-modal-close"
                id="btnTutupEditPromosi"
            >
                &times;
            </button>

        </div>


        <form
            method="POST"
            enctype="multipart/form-data"
            class="admin-promosi-form"
        >

            <input
                type="hidden"
                name="id_promosi"
                id="edit_id_promosi"
            >


            <div class="admin-form-group">

                <label>
                    Nama Promosi
                </label>

                <input
                    type="text"
                    name="nama_promosi"
                    id="edit_nama_promosi"
                    required
                >

            </div>


            <div class="admin-form-group">

                <label>
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    id="edit_deskripsi"
                    rows="4"
                    required
                ></textarea>

            </div>


            <div class="admin-form-row">

                <div class="admin-form-group">

                    <label>
                        Diskon (%)
                    </label>

                    <input
                        type="number"
                        name="diskon"
                        id="edit_diskon"
                        min="0"
                        max="100"
                        step="0.01"
                        required
                    >

                </div>


                <div class="admin-form-group">

                    <label>
                        Status
                    </label>

                    <select
                        name="status"
                        id="edit_status"
                    >

                        <option value="Aktif">
                            Aktif
                        </option>

                        <option value="Tidak Aktif">
                            Tidak Aktif
                        </option>

                    </select>

                </div>

            </div>


            <div class="admin-form-group">

                <label>
                    Ganti Foto
                </label>

                <input
                    type="file"
                    name="foto"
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
                    id="btnBatalEditPromosi"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    name="edit_promosi"
                    class="admin-promosi-submit"
                >
                    Update Promosi
                </button>

            </div>

        </form>

    </div>

</div>


<!-- =====================================================
     POPUP HAPUS PROMOSI
===================================================== -->

<div
    class="promo-modal"
    id="hapusPromoModal"
>

    <div class="promo-modal-box promo-delete-box">

        <div class="promo-modal-header">

            <div>

                <span>
                    KONFIRMASI
                </span>

                <h2>
                    Hapus Promosi
                </h2>

            </div>

            <button
                type="button"
                class="promo-modal-close"
                id="btnTutupHapusPromosi"
            >
                &times;
            </button>

        </div>


        <div class="promo-delete-content">

            <p>
                Apakah kamu yakin ingin menghapus promosi:
            </p>

            <strong
                id="hapus_nama_promosi"
            ></strong>

            <p class="promo-delete-warning">
                Data yang sudah dihapus tidak dapat dikembalikan.
            </p>

        </div>


        <form method="POST">

            <input
                type="hidden"
                name="id_promosi"
                id="hapus_id_promosi"
            >


            <div class="promo-modal-action">

                <button
                    type="button"
                    class="admin-promosi-cancel"
                    id="btnBatalHapusPromosi"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    name="hapus_promosi"
                    class="admin-promosi-delete-confirm"
                >
                    Hapus Promosi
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
   TAMBAH PROMOSI
===================================================== */

const promoModal = document.getElementById('promoModal');

const btnTambahPromosi =
    document.getElementById('btnTambahPromosi');

const btnTutupPromosi =
    document.getElementById('btnTutupPromosi');

const btnBatalPromosi =
    document.getElementById('btnBatalPromosi');


if (btnTambahPromosi) {
    btnTambahPromosi.addEventListener('click', function () {
        promoModal.classList.add('show');
    });
}


if (btnTutupPromosi) {
    btnTutupPromosi.addEventListener('click', function () {
        promoModal.classList.remove('show');
    });
}


if (btnBatalPromosi) {
    btnBatalPromosi.addEventListener('click', function () {
        promoModal.classList.remove('show');
    });
}


/* =====================================================
   EDIT PROMOSI
===================================================== */

const editPromoModal =
    document.getElementById('editPromoModal');


const tombolEdit =
    document.querySelectorAll('.btn-edit-promosi');


tombolEdit.forEach(function (tombol) {

    tombol.addEventListener('click', function (event) {

        event.preventDefault();

        const id =
            this.dataset.id;

        const nama =
            this.dataset.nama;

        const deskripsi =
            this.dataset.deskripsi;

        const diskon =
            this.dataset.diskon;

        const status =
            this.dataset.status;


        document.getElementById(
            'edit_id_promosi'
        ).value = id;


        document.getElementById(
            'edit_nama_promosi'
        ).value = nama;


        document.getElementById(
            'edit_deskripsi'
        ).value = deskripsi;


        document.getElementById(
            'edit_diskon'
        ).value = diskon;


        document.getElementById(
            'edit_status'
        ).value = status;


        editPromoModal.classList.add('show');

    });

});


const btnTutupEditPromosi =
    document.getElementById(
        'btnTutupEditPromosi'
    );


const btnBatalEditPromosi =
    document.getElementById(
        'btnBatalEditPromosi'
    );


if (btnTutupEditPromosi) {

    btnTutupEditPromosi.addEventListener(
        'click',
        function () {

            editPromoModal.classList.remove('show');

        }
    );

}


if (btnBatalEditPromosi) {

    btnBatalEditPromosi.addEventListener(
        'click',
        function () {

            editPromoModal.classList.remove('show');

        }
    );

}


/* =====================================================
   HAPUS PROMOSI
===================================================== */

const hapusPromoModal =
    document.getElementById(
        'hapusPromoModal'
    );


const tombolHapus =
    document.querySelectorAll(
        '.btn-hapus-promosi'
    );


tombolHapus.forEach(function (tombol) {

    tombol.addEventListener('click', function (event) {

        event.preventDefault();

        const id =
            this.dataset.id;

        const nama =
            this.dataset.nama;


        document.getElementById(
            'hapus_id_promosi'
        ).value = id;


        document.getElementById(
            'hapus_nama_promosi'
        ).textContent = nama;


        hapusPromoModal.classList.add('show');

    });

});


const btnTutupHapusPromosi =
    document.getElementById(
        'btnTutupHapusPromosi'
    );


const btnBatalHapusPromosi =
    document.getElementById(
        'btnBatalHapusPromosi'
    );


if (btnTutupHapusPromosi) {

    btnTutupHapusPromosi.addEventListener(
        'click',
        function () {

            hapusPromoModal.classList.remove('show');

        }
    );

}


if (btnBatalHapusPromosi) {

    btnBatalHapusPromosi.addEventListener(
        'click',
        function () {

            hapusPromoModal.classList.remove('show');

        }
    );

}


/* =====================================================
   KLIK DI LUAR POPUP
===================================================== */

document.querySelectorAll('.promo-modal').forEach(
    function (modal) {

        modal.addEventListener(
            'click',
            function (event) {

                if (event.target === modal) {

                    modal.classList.remove('show');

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

        if (event.key === 'Escape') {

            document
                .querySelectorAll('.promo-modal.show')
                .forEach(function (modal) {

                    modal.classList.remove('show');

                });

        }

    }
);

</script>