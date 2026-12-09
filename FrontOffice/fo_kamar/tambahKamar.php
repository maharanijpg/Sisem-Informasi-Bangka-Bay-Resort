<?php

include "../config/koneksi.php";


// =====================================================
// AMBIL TIPE KAMAR DARI DATABASE
// =====================================================

$sqlTipe = "
    SELECT
        id_tipekamar,
        nama_tipe
    FROM tabel_tipekamar
    ORDER BY nama_tipe ASC
";

$queryTipe = mysqli_query($koneksi, $sqlTipe);

if (!$queryTipe) {
    die(
        "Gagal mengambil data tipe kamar: " .
        mysqli_error($koneksi)
    );
}

?>


<!-- =====================================================
     HALAMAN TAMBAH KAMAR
===================================================== -->

<div class="tambah-kamar-page">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="tambah-kamar-header">

        <div>

            <h1>
                Tambah Kamar
            </h1>

            <p>
                Tambahkan jumlah kamar berdasarkan tipe kamar.
            </p>

        </div>

    </div>


    <!-- =================================================
         CARD FORM
    ================================================== -->

    <div class="tambah-kamar-card">


        <!-- HEADER CARD -->

        <div class="tambah-kamar-card-header">

            <div>

                <h2>
                    Data Kamar
                </h2>

                <p>
                    Masukkan tipe dan jumlah kamar yang ingin ditambahkan.
                </p>

            </div>

        </div>


        <!-- =================================================
             FORM
        ================================================== -->

        <form
            action="fo_kamar/simpanKamar.php"
            method="POST"
            class="tambah-kamar-form"
        >


            <!-- =================================================
                 TIPE KAMAR
            ================================================== -->

            <div class="tambah-kamar-form-group">

                <label for="id_tipekamar">
                    Tipe Kamar
                </label>

                <select
                    name="id_tipekamar"
                    id="id_tipekamar"
                    required
                >

                    <option value="">
                        -- Pilih Tipe Kamar --
                    </option>


                    <?php while ($row = mysqli_fetch_assoc($queryTipe)): ?>

                        <option
                            value="<?= (int) $row['id_tipekamar']; ?>"
                        >
                            <?= htmlspecialchars(
                                $row['nama_tipe']
                            ); ?>
                        </option>

                    <?php endwhile; ?>

                </select>

            </div>


            <!-- =================================================
                 JUMLAH KAMAR
            ================================================== -->

            <div class="tambah-kamar-form-group">

                <label for="jumlah_kamar">
                    Jumlah Kamar
                </label>

                <input
                    type="number"
                    name="jumlah_kamar"
                    id="jumlah_kamar"
                    min="1"
                    max="200"
                    placeholder="Masukkan jumlah kamar"
                    required
                >

                <small>
                    Nomor kamar dan kode kamar akan dibuat secara otomatis oleh sistem.
                </small>

            </div>


            <!-- =================================================
                 TOMBOL
            ================================================== -->

            <div class="tambah-kamar-form-actions">

                <a
                    href="fo_index.php?page=dtKamar"
                    class="tambah-kamar-btn-batal"
                >
                    Batal
                </a>


                <button
                    type="submit"
                    class="tambah-kamar-btn-simpan"
                >
                    Simpan Kamar
                </button>

            </div>


        </form>

    </div>

</div>


<!-- =====================================================
     CSS KHUSUS TAMBAH KAMAR
===================================================== -->

<style>

.tambah-kamar-page {
    width: 100%;
    box-sizing: border-box;
}


/* =====================================================
   HEADER
===================================================== */

.tambah-kamar-header {
    background: #eadfdf;
    border-radius: 12px;
    padding: 18px 26px;
    margin-bottom: 20px;
    box-sizing: border-box;
}

.tambah-kamar-header h1 {
    margin: 0;
    color: #3d2b18;
    font-size: 26px;
}

.tambah-kamar-header p {
    margin: 5px 0 0;
    color: #777;
    font-size: 14px;
}


/* =====================================================
   CARD
===================================================== */

.tambah-kamar-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 28px;
    box-sizing: border-box;

    box-shadow:
        0 4px 15px rgba(0, 0, 0, 0.08);

    border: 1px solid #eee;

    max-width: 100%;
}


/* =====================================================
   HEADER CARD
===================================================== */

.tambah-kamar-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    gap: 20px;

    padding-bottom: 20px;

    border-bottom: 1px solid #eeeeee;

    margin-bottom: 25px;
}

.tambah-kamar-card-header h2 {
    margin: 0;

    font-size: 22px;

    color: #3d2b18;
}

.tambah-kamar-card-header p {
    margin: 6px 0 0;

    font-size: 14px;

    color: #777;
}


/* =====================================================
   TOMBOL KEMBALI
===================================================== */

.tambah-kamar-btn-kembali {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    padding: 10px 18px;

    background: #f4f4f4;

    color: #444;

    text-decoration: none;

    border-radius: 8px;

    font-size: 14px;

    font-weight: 500;

    transition: 0.2s;
}

.tambah-kamar-btn-kembali:hover {
    background: #e8e8e8;
}


/* =====================================================
   FORM
===================================================== */

.tambah-kamar-form {
    width: 100%;
}


/* =====================================================
   FORM GROUP
===================================================== */

.tambah-kamar-form-group {
    margin-bottom: 22px;
}

.tambah-kamar-form-group label {
    display: block;

    margin-bottom: 8px;

    color: #3d2b18;

    font-size: 15px;

    font-weight: 600;
}


/* =====================================================
   INPUT & SELECT
===================================================== */

.tambah-kamar-form-group select,
.tambah-kamar-form-group input {
    width: 100%;

    height: 44px;

    padding: 0 13px;

    box-sizing: border-box;

    border: 1px solid #d8d8d8;

    border-radius: 8px;

    background: #ffffff;

    color: #333;

    font-size: 14px;

    outline: none;
}

.tambah-kamar-form-group select:focus,
.tambah-kamar-form-group input:focus {
    border-color: #d89b00;

    box-shadow:
        0 0 0 2px rgba(216, 155, 0, 0.12);
}


/* =====================================================
   KETERANGAN
===================================================== */

.tambah-kamar-form-group small {
    display: block;

    margin-top: 7px;

    color: #888;

    font-size: 13px;

    line-height: 1.5;
}


/* =====================================================
   ACTION
===================================================== */

.tambah-kamar-form-actions {
    display: flex;

    justify-content: flex-end;

    align-items: center;

    gap: 10px;

    padding-top: 10px;

    border-top: 1px solid #eeeeee;

    margin-top: 10px;
}


/* =====================================================
   BATAL
===================================================== */

.tambah-kamar-btn-batal {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    height: 42px;

    padding: 0 20px;

    box-sizing: border-box;

    border-radius: 8px;

    background: #eeeeee;

    color: #444;

    text-decoration: none;

    font-size: 14px;

    font-weight: 500;
}

.tambah-kamar-btn-batal:hover {
    background: #dddddd;
}


/* =====================================================
   SIMPAN
===================================================== */

.tambah-kamar-btn-simpan {
    height: 42px;

    padding: 0 22px;

    border: none;

    border-radius: 8px;

    background: #d89b00;

    color: #ffffff;

    font-size: 14px;

    font-weight: 600;

    cursor: pointer;

    transition: 0.2s;
}

.tambah-kamar-btn-simpan:hover {
    background: #c58e00;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 600px) {

    .tambah-kamar-card {
        padding: 20px;
    }

    .tambah-kamar-card-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .tambah-kamar-btn-kembali {
        width: 100%;
    }

    .tambah-kamar-form-actions {
        flex-direction: column-reverse;
    }

    .tambah-kamar-btn-batal,
    .tambah-kamar-btn-simpan {
        width: 100%;
    }

}

</style>