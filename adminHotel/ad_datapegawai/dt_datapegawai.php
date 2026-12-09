<?php

require_once __DIR__ . '/../../config/koneksi.php';


/* =====================================================
   AMBIL DATA PEGAWAI
===================================================== */

$query_pegawai = mysqli_query(
    $koneksi,

    "SELECT *
     FROM tabel_dtpegawai
     ORDER BY id_pegawai DESC"
);


if (!$query_pegawai) {

    die(
        "Query gagal: " .
        mysqli_error($koneksi)
    );

}

?>


<!-- =====================================================
     HALAMAN DATA PEGAWAI
===================================================== -->

<div class="admin-promosi">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="admin-promosi-header">

        <div>

            <span class="admin-promosi-label">
                KELOLA DATA PEGAWAI
            </span>

            <h1>
                Data Pegawai Bangka Bay Resort
            </h1>

            <p>
                Kelola data pegawai yang bekerja
                di Bangka Bay Resort.
            </p>

        </div>

    </div>


    <!-- =================================================
         CARD DATA PEGAWAI
    ================================================== -->

    <div class="admin-promosi-card">


        <!-- HEADER CARD -->

        <div class="admin-promosi-card-header">

            <div>

                <span>
                    DAFTAR PEGAWAI
                </span>

                <h2>
                    Data Pegawai
                </h2>

            </div>


            <!-- TOMBOL TAMBAH -->

            <button
                type="button"
                class="admin-promosi-add"
                id="btnTambahPegawai"
            >
                + Tambah Pegawai
            </button>

        </div>


        <!-- =================================================
             WRAPPER TABEL
             BAGIAN INI YANG AKAN SCROLL
        ================================================== -->

        <div class="admin-table-wrap">


            <table class="admin-promosi-table">


                <!-- HEADER TABEL -->

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Nama</th>

                        <th>Email</th>

                        <th>Alamat</th>

                        <th>Posisi</th>

                        <th>No. HP</th>

                        <th>Aksi</th>

                    </tr>

                </thead>


                <!-- ISI TABEL -->

                <tbody>

                <?php if (mysqli_num_rows($query_pegawai) > 0): ?>

                    <?php

                    $no = 1;

                    while (
                        $pegawai =
                        mysqli_fetch_assoc($query_pegawai)
                    ):

                    ?>

                        <tr>


                            <!-- NO -->

                            <td>
                                <?= $no++; ?>
                            </td>


                            <!-- NAMA -->

                            <td>

                                <strong>

                                    <?= htmlspecialchars(
                                        $pegawai['nama']
                                    ); ?>

                                </strong>

                            </td>


                            <!-- EMAIL -->

                            <td>

                                <?= htmlspecialchars(
                                    $pegawai['email']
                                ); ?>

                            </td>


                            <!-- ALAMAT -->

                            <td>

                                <?= htmlspecialchars(
                                    $pegawai['alamat']
                                ); ?>

                            </td>


                            <!-- POSISI -->

                            <td>

                                <?= htmlspecialchars(
                                    $pegawai['posisi']
                                ); ?>

                            </td>


                            <!-- NO HP -->

                            <td>

                                <?= htmlspecialchars(
                                    $pegawai['nohp']
                                ); ?>

                            </td>


                            <!-- AKSI -->

                            <td>

                                <div class="promo-action">


                                    <!-- EDIT -->

                                    <a
                                        href="#"
                                        class="promo-edit btn-edit-pegawai"

                                        data-id="<?= (int)$pegawai['id_pegawai']; ?>"

                                        data-nama="<?= htmlspecialchars(
                                            $pegawai['nama'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>"

                                        data-email="<?= htmlspecialchars(
                                            $pegawai['email'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>"

                                        data-alamat="<?= htmlspecialchars(
                                            $pegawai['alamat'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>"

                                        data-posisi="<?= htmlspecialchars(
                                            $pegawai['posisi'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>"

                                        data-nohp="<?= htmlspecialchars(
                                            $pegawai['nohp'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>"
                                    >
                                        Edit
                                    </a>


                                    <!-- HAPUS -->

                                    <a
                                        href="#"
                                        class="promo-delete btn-hapus-pegawai"

                                        data-id="<?= (int)$pegawai['id_pegawai']; ?>"

                                        data-nama="<?= htmlspecialchars(
                                            $pegawai['nama'],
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
                            colspan="7"
                            class="promo-empty"
                        >
                            Belum ada data pegawai.
                        </td>

                    </tr>


                <?php endif; ?>

                </tbody>


            </table>


        </div>

    </div>

</div>


<!-- =====================================================
     POPUP TAMBAH PEGAWAI
===================================================== -->

<div
    class="promo-modal"
    id="pegawaiModal"
>


    <div class="promo-modal-box">


        <!-- HEADER -->

        <div class="promo-modal-header">

            <div>

                <span>
                    KELOLA DATA PEGAWAI
                </span>

                <h2>
                    Tambah Pegawai
                </h2>

            </div>


            <button
                type="button"
                class="promo-modal-close"
                id="btnTutupPegawai"
            >
                &times;
            </button>

        </div>


        <!-- FORM -->

        <form
            action="ad_datapegawai/tambah_datapegawai.php"
            method="POST"
            class="admin-promosi-form"
        >


            <!-- NAMA -->

            <div class="admin-form-group">

                <label>
                    Nama Pegawai
                </label>

                <input
                    type="text"
                    name="nama"
                    maxlength="100"
                    required
                    placeholder="Masukkan nama pegawai"
                >

            </div>


            <!-- EMAIL -->

            <div class="admin-form-group">

                <label>
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    maxlength="100"
                    required
                    placeholder="Contoh: pegawai@gmail.com"
                >

            </div>


            <!-- ALAMAT -->

            <div class="admin-form-group">

                <label>
                    Alamat
                </label>

                <textarea
                    name="alamat"
                    rows="3"
                    maxlength="100"
                    required
                    placeholder="Masukkan alamat pegawai"
                ></textarea>

            </div>


            <!-- POSISI -->

            <div class="admin-form-group">

                <label>
                    Posisi
                </label>

                <input
                    type="text"
                    name="posisi"
                    maxlength="50"
                    required
                    placeholder="Contoh: Front Office"
                >

            </div>


            <!-- NO HP -->

            <div class="admin-form-group">

                <label>
                    No. HP
                </label>

                <input
                    type="text"
                    name="nohp"
                    maxlength="20"
                    required
                    placeholder="Contoh: 081234567890"
                >

            </div>


            <!-- ACTION -->

            <div class="promo-modal-action">

                <button
                    type="button"
                    class="admin-promosi-cancel"
                    id="btnBatalPegawai"
                >
                    Batal
                </button>


                <button
                    type="submit"
                    name="simpan"
                    class="admin-promosi-submit"
                >
                    Simpan Pegawai
                </button>

            </div>


        </form>


    </div>

</div>


<!-- =====================================================
     POPUP EDIT PEGAWAI
===================================================== -->

<div
    class="promo-modal"
    id="editPegawaiModal"
>


    <div class="promo-modal-box">


        <!-- HEADER -->

        <div class="promo-modal-header">

            <div>

                <span>
                    KELOLA DATA PEGAWAI
                </span>

                <h2>
                    Edit Data Pegawai
                </h2>

            </div>


            <button
                type="button"
                class="promo-modal-close"
                id="btnTutupEditPegawai"
            >
                &times;
            </button>

        </div>


        <!-- FORM -->

        <form
            action="ad_datapegawai/edit_datapegawai.php"
            method="POST"
            class="admin-promosi-form"
        >


            <!-- ID -->

            <input
                type="hidden"
                name="id_pegawai"
                id="edit_id_pegawai"
            >


            <!-- NAMA -->

            <div class="admin-form-group">

                <label>
                    Nama Pegawai
                </label>

                <input
                    type="text"
                    name="nama"
                    id="edit_nama_pegawai"
                    maxlength="100"
                    required
                >

            </div>


            <!-- EMAIL -->

            <div class="admin-form-group">

                <label>
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    id="edit_email_pegawai"
                    maxlength="100"
                    required
                >

            </div>


            <!-- ALAMAT -->

            <div class="admin-form-group">

                <label>
                    Alamat
                </label>

                <textarea
                    name="alamat"
                    id="edit_alamat_pegawai"
                    rows="3"
                    maxlength="100"
                    required
                ></textarea>

            </div>


            <!-- POSISI -->

            <div class="admin-form-group">

                <label>
                    Posisi
                </label>

                <input
                    type="text"
                    name="posisi"
                    id="edit_posisi_pegawai"
                    maxlength="50"
                    required
                >

            </div>


            <!-- NO HP -->

            <div class="admin-form-group">

                <label>
                    No. HP
                </label>

                <input
                    type="text"
                    name="nohp"
                    id="edit_nohp_pegawai"
                    maxlength="20"
                    required
                >

            </div>


            <!-- ACTION -->

            <div class="promo-modal-action">

                <button
                    type="button"
                    class="admin-promosi-cancel"
                    id="btnBatalEditPegawai"
                >
                    Batal
                </button>


                <button
                    type="submit"
                    name="edit_pegawai"
                    class="admin-promosi-submit"
                >
                    Update Pegawai
                </button>

            </div>


        </form>


    </div>

</div>


<!-- =====================================================
     POPUP HAPUS PEGAWAI
===================================================== -->

<div
    class="promo-modal"
    id="hapusPegawaiModal"
>


    <div class="promo-modal-box promo-delete-box">


        <!-- HEADER -->

        <div class="promo-modal-header">

            <div>

                <span>
                    KONFIRMASI
                </span>

                <h2>
                    Hapus Pegawai
                </h2>

            </div>


            <button
                type="button"
                class="promo-modal-close"
                id="btnTutupHapusPegawai"
            >
                &times;
            </button>

        </div>


        <!-- CONTENT -->

        <div class="promo-delete-content">

            <p>
                Apakah kamu yakin ingin menghapus pegawai:
            </p>


            <strong id="hapus_nama_pegawai"></strong>


            <p class="promo-delete-warning">
                Data yang sudah dihapus tidak dapat dikembalikan.
            </p>

        </div>


        <!-- FORM HAPUS -->

        <form
            action="ad_datapegawai/hapus_datapegawai.php"
            method="POST"
        >


            <input
                type="hidden"
                name="id_pegawai"
                id="hapus_id_pegawai"
            >


            <div class="promo-modal-action">


                <button
                    type="button"
                    class="admin-promosi-cancel"
                    id="btnBatalHapusPegawai"
                >
                    Batal
                </button>


                <button
                    type="submit"
                    name="hapus_pegawai"
                    class="admin-promosi-delete-confirm"
                >
                    Hapus Pegawai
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
   TAMBAH PEGAWAI
===================================================== */

const pegawaiModal =
    document.getElementById('pegawaiModal');


const btnTambahPegawai =
    document.getElementById('btnTambahPegawai');


const btnTutupPegawai =
    document.getElementById('btnTutupPegawai');


const btnBatalPegawai =
    document.getElementById('btnBatalPegawai');


if (btnTambahPegawai) {

    btnTambahPegawai.addEventListener(
        'click',
        function () {

            pegawaiModal.classList.add('show');

        }
    );

}


if (btnTutupPegawai) {

    btnTutupPegawai.addEventListener(
        'click',
        function () {

            pegawaiModal.classList.remove('show');

        }
    );

}


if (btnBatalPegawai) {

    btnBatalPegawai.addEventListener(
        'click',
        function () {

            pegawaiModal.classList.remove('show');

        }
    );

}


/* =====================================================
   EDIT PEGAWAI
===================================================== */

const editPegawaiModal =
    document.getElementById(
        'editPegawaiModal'
    );


const tombolEditPegawai =
    document.querySelectorAll(
        '.btn-edit-pegawai'
    );


tombolEditPegawai.forEach(
    function (tombol) {

        tombol.addEventListener(
            'click',
            function (event) {

                event.preventDefault();


                const id =
                    this.dataset.id;

                const nama =
                    this.dataset.nama;

                const email =
                    this.dataset.email;

                const alamat =
                    this.dataset.alamat;

                const posisi =
                    this.dataset.posisi;

                const nohp =
                    this.dataset.nohp;


                document.getElementById(
                    'edit_id_pegawai'
                ).value = id;


                document.getElementById(
                    'edit_nama_pegawai'
                ).value = nama;


                document.getElementById(
                    'edit_email_pegawai'
                ).value = email;


                document.getElementById(
                    'edit_alamat_pegawai'
                ).value = alamat;


                document.getElementById(
                    'edit_posisi_pegawai'
                ).value = posisi;


                document.getElementById(
                    'edit_nohp_pegawai'
                ).value = nohp;


                editPegawaiModal.classList.add(
                    'show'
                );

            }
        );

    }
);


/* TUTUP EDIT */

const btnTutupEditPegawai =
    document.getElementById(
        'btnTutupEditPegawai'
    );


const btnBatalEditPegawai =
    document.getElementById(
        'btnBatalEditPegawai'
    );


if (btnTutupEditPegawai) {

    btnTutupEditPegawai.addEventListener(
        'click',
        function () {

            editPegawaiModal.classList.remove(
                'show'
            );

        }
    );

}


if (btnBatalEditPegawai) {

    btnBatalEditPegawai.addEventListener(
        'click',
        function () {

            editPegawaiModal.classList.remove(
                'show'
            );

        }
    );

}


/* =====================================================
   HAPUS PEGAWAI
===================================================== */

const hapusPegawaiModal =
    document.getElementById(
        'hapusPegawaiModal'
    );


const tombolHapusPegawai =
    document.querySelectorAll(
        '.btn-hapus-pegawai'
    );


tombolHapusPegawai.forEach(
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
                    'hapus_id_pegawai'
                ).value = id;


                document.getElementById(
                    'hapus_nama_pegawai'
                ).textContent = nama;


                hapusPegawaiModal.classList.add(
                    'show'
                );

            }
        );

    }
);


/* TUTUP HAPUS */

const btnTutupHapusPegawai =
    document.getElementById(
        'btnTutupHapusPegawai'
    );


const btnBatalHapusPegawai =
    document.getElementById(
        'btnBatalHapusPegawai'
    );


if (btnTutupHapusPegawai) {

    btnTutupHapusPegawai.addEventListener(
        'click',
        function () {

            hapusPegawaiModal.classList.remove(
                'show'
            );

        }
    );

}


if (btnBatalHapusPegawai) {

    btnBatalHapusPegawai.addEventListener(
        'click',
        function () {

            hapusPegawaiModal.classList.remove(
                'show'
            );

        }
    );

}


/* =====================================================
   KLIK DI LUAR MODAL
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