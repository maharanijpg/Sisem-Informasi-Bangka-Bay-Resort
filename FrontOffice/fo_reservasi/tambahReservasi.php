<?php

include "../config/koneksi.php";

$modal_judul = '';
$modal_pesan = '';
$modal_tampil = false;


// =====================================================
// SIMPAN RESERVASI
// =====================================================

if (isset($_POST['simpan_reservasi'])) {

    $nama = mysqli_real_escape_string(
        $koneksi,
        trim($_POST['nama'])
    );

    $no_hp = mysqli_real_escape_string(
        $koneksi,
        trim($_POST['no_hp'])
    );

    // Email sudah dihapus dari form
    $email = '';

    $id_tipe = (int) $_POST['id_tipekamar'];
    $jumlah  = (int) $_POST['jumlah_kamar'];

    $paket_kamar = $_POST['paket_kamar'] ?? '';

    $dewasa = (int) $_POST['jml_dewasa'];
    $anak   = (int) $_POST['jml_anak'];

    $check_in  = $_POST['check_in'];
    $check_out = $_POST['check_out'];


    // =================================================
    // VALIDASI NOMOR TELEPON
    // =================================================

    if (!preg_match('/^(08|628)[0-9]+$/', $no_hp)) {

        $modal_judul = 'Nomor Telepon Tidak Valid';

        $modal_pesan =
            'Nomor telepon tidak valid! Silakan masukkan nomor yang benar, contoh: 081234567890.';

        $modal_tampil = true;

    }

    elseif (!in_array($paket_kamar, ['NBF', 'BF'])) {

    $modal_judul = 'Paket Kamar Tidak Valid';
    $modal_pesan = 'Silakan pilih paket kamar!';
    $modal_tampil = true;

}


    // =================================================
    // VALIDASI JUMLAH KAMAR
    // =================================================

    elseif ($jumlah < 1) {

        $modal_judul = 'Jumlah Kamar Tidak Valid';

        $modal_pesan =
            'Jumlah kamar minimal 1!';

        $modal_tampil = true;

    }


    // =================================================
    // VALIDASI JUMLAH DEWASA
    // =================================================

    elseif ($dewasa < 1) {

        $modal_judul = 'Jumlah Dewasa Tidak Valid';

        $modal_pesan =
            'Jumlah dewasa minimal 1!';

        $modal_tampil = true;

    }


    // =================================================
    // VALIDASI CHECK-OUT
    // =================================================

    elseif ($check_out <= $check_in) {

        $modal_judul = 'Tanggal Check-Out Tidak Valid';

        $modal_pesan =
            'Tanggal check-out harus setelah check-in!';

        $modal_tampil = true;

    }


    // =================================================
    // PROSES RESERVASI
    // =================================================

    else {

        // AMBIL HARGA TIPE KAMAR

        $query_harga = mysqli_query(
            $koneksi,
            "SELECT harga_non_breakfast, harga_breakfast
            FROM tabel_tipekamar
            WHERE id_tipekamar = $id_tipe"
        );

        $data_harga = mysqli_fetch_assoc($query_harga);

        if (!$data_harga) {
            throw new Exception("Tipe kamar tidak ditemukan!");
        }

        // TENTUKAN HARGA PAKET

        if ($paket_kamar == 'NBF') {
            $harga = (int) $data_harga['harga_non_breakfast'];
        } else {
            $harga = (int) $data_harga['harga_breakfast'];
        }

        // HITUNG LAMA MENGINAP

        $tgl1 = new DateTime($check_in);
        $tgl2 = new DateTime($check_out);

        $lama_menginap = $tgl1->diff($tgl2)->days;

        // HITUNG TOTAL HARGA

        $total_harga = $harga * $jumlah * $lama_menginap;

        mysqli_begin_transaction($koneksi);

        try {

            // =================================================
            // CARI KAMAR YANG TERSEDIA
            // =================================================

            $query_kamar = mysqli_query(
                $koneksi,

                "SELECT dk.id_detail

                 FROM tabel_detailkamar dk

                 WHERE dk.id_tipekamar = $id_tipe

                 AND dk.status_kamar = 'Tersedia'

                 AND dk.id_detail NOT IN (

                     SELECT dr.id_detail

                     FROM tabel_detailreservasi dr

                     INNER JOIN tabel_reservasi r
                        ON dr.id_reservasi = r.id_reservasi

                     WHERE r.check_in < '$check_out'

                     AND r.check_out > '$check_in'

                     AND r.status_pemesanan != 'Dibatalkan'
                 )

                 LIMIT $jumlah"
            );


            if (!$query_kamar) {

                throw new Exception(
                    "Gagal mencari kamar: " .
                    mysqli_error($koneksi)
                );

            }


            // =================================================
            // CEK JUMLAH KAMAR
            // =================================================

            if (mysqli_num_rows($query_kamar) < $jumlah) {

                throw new Exception(
                    "Kamar yang tersedia tidak mencukupi!"
                );

            }


            // =================================================
            // KODE RESERVASI
            // =================================================

            $kode_reservasi =
                'RSV-' .
                date('Ymd') .
                '-' .
                strtoupper(substr(uniqid(), -5));


            // =================================================
            // TANGGAL RESERVASI
            // =================================================

            $tanggal_reservasi = date('Y-m-d');


            // =================================================
            // DATA PEMBAYARAN
            // =================================================

            $metode_byr = 'Cash';

            $status_bayar = 'Belum Dibayar';

            $status_pemesanan = 'Dikonfirmasi';

            $status_checkin = 'Belum Check In';


            // =================================================
            // SIMPAN RESERVASI
            // =================================================

            $query_reservasi = mysqli_query(
                $koneksi,

                "INSERT INTO tabel_reservasi
                (
                    nama_pemesan,
                    no_hp,
                    email,
                    tanggal_reservasi,
                    kode_reservasi,
                    jml_dewasa,
                    jml_anak,
                    check_in,
                    check_out,
                    metode_byr,
                    status_bayar,
                    status_pemesanan,
                    paket_kamar,
                    total_harga,
                    status_checkin
                )

                VALUES
                (
                    '$nama',
                    '$no_hp',
                    '$email',
                    '$tanggal_reservasi',
                    '$kode_reservasi',
                    '$dewasa',
                    '$anak',
                    '$check_in',
                    '$check_out',
                    '$metode_byr',
                    '$status_bayar',
                    '$status_pemesanan',
                    '$paket_kamar',
                    '$total_harga',
                    '$status_checkin'
                )"
            );


            if (!$query_reservasi) {

                throw new Exception(
                    "Gagal menyimpan reservasi: " .
                    mysqli_error($koneksi)
                );

            }


            // =================================================
            // AMBIL ID RESERVASI
            // =================================================

            $id_reservasi = mysqli_insert_id($koneksi);


            // =================================================
            // SIMPAN DETAIL KAMAR
            // =================================================

            while ($kamar = mysqli_fetch_assoc($query_kamar)) {

                $id_detail = (int) $kamar['id_detail'];

                $query_detail = mysqli_query(
                    $koneksi,

                    "INSERT INTO tabel_detailreservasi
                    (
                        id_reservasi,
                        id_detail
                    )

                    VALUES
                    (
                        $id_reservasi,
                        $id_detail
                    )"
                );


                if (!$query_detail) {

                    throw new Exception(
                        "Gagal menyimpan detail kamar: " .
                        mysqli_error($koneksi)
                    );

                }

            }


            // =================================================
            // BUAT DATA PEMBAYARAN OTOMATIS
            // =================================================

            $tgl_bayar = date('Y-m-d');


            $query_pembayaran = mysqli_query(
                $koneksi,

                "INSERT INTO tabel_pembayaran
                (
                    id_reservasi,
                    tgl_bayar,
                    metode_byr,
                    bukti_bayar,
                    status_bayar
                )

                VALUES
                (
                    $id_reservasi,
                    '$tgl_bayar',
                    '$metode_byr',
                    NULL,
                    'Menunggu Konfirmasi'
                )"
            );


            if (!$query_pembayaran) {

                throw new Exception(
                    "Gagal membuat data pembayaran: " .
                    mysqli_error($koneksi)
                );

            }


            // =================================================
            // COMMIT
            // =================================================

            mysqli_commit($koneksi);


            // =================================================
            // MODAL BERHASIL
            // =================================================

            $modal_judul = 'Reservasi Berhasil';

            $modal_pesan =
                "Reservasi berhasil dibuat!\nKode Reservasi: $kode_reservasi";

            $modal_tampil = true;


        } catch (Exception $e) {

            mysqli_rollback($koneksi);

            $modal_judul = 'Reservasi Gagal';

            $modal_pesan =
                'Gagal membuat reservasi: ' .
                $e->getMessage();

            $modal_tampil = true;

        }

    }

}


// =====================================================
// AMBIL TIPE KAMAR
// =====================================================

$qTipe = mysqli_query(
    $koneksi,
    "SELECT
        id_tipekamar,
        nama_tipe,
        harga_non_breakfast,
        harga_breakfast
     FROM tabel_tipekamar
     ORDER BY id_tipekamar"
);

?>


<!-- =====================================================
     HALAMAN TAMBAH RESERVASI
===================================================== -->

<div class="reservasi-container">


    <div class="reservasi-header">

        <h1 class="reservasi-title">
            Tambah Reservasi Manual
        </h1>


        <a
            href="fo_index.php?page=dtReservasi"
            class="btn-kembali"
        >
            KEMBALI
        </a>

    </div>


    <!-- =================================================
         FORM RESERVASI
    ================================================== -->

    <form
        method="post"
        class="form-reservasi"
        id="formReservasi"
    >


        <!-- DATA PENGUNJUNG -->

        <div class="form-column">

            <h3 class="form-section-title">
                Data Pengunjung
            </h3>


            <label>
                Nama Lengkap
            </label>

            <input
                type="text"
                name="nama"
                placeholder="Masukkan nama lengkap"
                required
            >


            <label>
                Nomor Telepon / WA
            </label>

            <input
                type="text"
                name="no_hp"
                id="no_hp"
                placeholder="Masukkan nomor telepon"
                inputmode="numeric"
                required
            >

        </div>


        <!-- DETAIL RESERVASI -->

        <div class="form-column">

            <h3 class="form-section-title">
                Detail Reservasi
            </h3>


            <label>
                Tipe Kamar
            </label>

            <select
                name="id_tipekamar"
                required
            >

                <option value="">
                    -- Pilih Tipe Kamar --
                </option>

                <?php while (
                    $t = mysqli_fetch_assoc($qTipe)
                ): ?>

                    <option value="<?= $t['id_tipekamar']; ?>">

                        <?= htmlspecialchars($t['nama_tipe']); ?>

                        - NBF: Rp <?= number_format($t['harga_non_breakfast'], 0, ',', '.'); ?>

                        | BF: Rp <?= number_format($t['harga_breakfast'], 0, ',', '.'); ?>

                    </option>

                <?php endwhile; ?>

            </select>

            <label>
                Paket Kamar
            </label>

            <select name="paket_kamar" required>

                <option value="">
                    -- Pilih Paket Kamar --
                </option>

                <option value="NBF">
                    Room Only (NBF)
                </option>

                <option value="BF">
                    Room + Breakfast (BF)
                </option>

            </select>


            <label>
                Jumlah Kamar
            </label>

            <input
                type="number"
                name="jumlah_kamar"
                min="1"
                value="1"
                required
            >


            <label>
                Jumlah Dewasa
            </label>

            <input
                type="number"
                name="jml_dewasa"
                min="1"
                value="2"
                required
            >


            <label>
                Jumlah Anak
            </label>

            <input
                type="number"
                name="jml_anak"
                min="0"
                value="0"
                required
            >

        </div>


        <!-- DETAIL MENGINAP -->

        <div class="form-column">

            <h3 class="form-section-title">
                Detail Menginap
            </h3>


            <label>
                Check-In
            </label>

            <input
                type="date"
                name="check_in"
                id="check_in"
                min="<?= date('Y-m-d'); ?>"
                required
            >


            <label>
                Check-Out
            </label>

            <input
                type="date"
                name="check_out"
                id="check_out"
                min="<?= date('Y-m-d'); ?>"
                required
            >


            <label>
                Metode Pembayaran
            </label>

            <input
                type="text"
                value="Cash"
                readonly
            >


            <button
                type="submit"
                name="simpan_reservasi"
                class="btn-konfirmasi"
            >
                SIMPAN RESERVASI
            </button>

        </div>

    </form>

</div>



<!-- =====================================================
     MODAL PESAN
===================================================== -->

<div
    id="reservasiModal"
    class="reservasi-modal"
>

    <div class="reservasi-modal-box">

        <h2 id="reservasiModalJudul">
            Perhatian
        </h2>

        <p id="reservasiModalPesan"></p>

        <button
            type="button"
            class="reservasi-modal-ok"
            onclick="tutupReservasiModal()"
        >
            OK
        </button>

    </div>

</div>



<!-- =====================================================
     CSS MODAL
===================================================== -->

<style>

.reservasi-modal {

    display: none;

    position: fixed;

    inset: 0;

    background: rgba(0, 0, 0, 0.55);

    align-items: center;

    justify-content: center;

    padding: 20px;

    z-index: 99999;

}


.reservasi-modal-box {

    width: 420px;

    max-width: 100%;

    background: white;

    padding: 30px;

    border-radius: 16px;

    text-align: center;

    box-shadow:
        0 10px 35px
        rgba(0, 0, 0, 0.25);

}


.reservasi-modal-box h2 {

    margin: 0 0 15px;

    color: #333;

}


.reservasi-modal-box p {

    margin: 0 0 25px;

    color: #555;

    line-height: 1.6;

    white-space: pre-line;

}


.reservasi-modal-ok {

    min-width: 100px;

    padding: 11px 25px;

    border: none;

    border-radius: 8px;

    background: #c99b55;

    color: white;

    cursor: pointer;

}


.reservasi-modal-ok:hover {

    background: #b58945;

}

</style>



<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

const form = document.getElementById('formReservasi');

const noHp = document.getElementById('no_hp');

const checkIn = document.getElementById('check_in');

const checkOut = document.getElementById('check_out');

const hariIni = '<?= date('Y-m-d'); ?>';


// =====================================================
// CHECK-IN
// =====================================================

checkIn.min = hariIni;


// =====================================================
// CHECK-OUT MENGIKUTI CHECK-IN
// =====================================================

checkIn.addEventListener('change', function () {

    if (!this.value) {

        checkOut.min = hariIni;

        return;

    }

    const tanggal = new Date(
        this.value + 'T00:00:00'
    );

    tanggal.setDate(
        tanggal.getDate() + 1
    );

    const tahun = tanggal.getFullYear();

    const bulan = String(
        tanggal.getMonth() + 1
    ).padStart(2, '0');

    const hari = String(
        tanggal.getDate()
    ).padStart(2, '0');

    const minimum =
        tahun + '-' +
        bulan + '-' +
        hari;

    checkOut.min = minimum;

    if (
        checkOut.value &&
        checkOut.value < minimum
    ) {

        checkOut.value = '';

    }

});


// =====================================================
// VALIDASI SEBELUM SUBMIT
// =====================================================

form.addEventListener('submit', function (event) {

    const nomor = noHp.value.trim();

    if (
        !/^(08|628)[0-9]+$/.test(nomor)
    ) {

        event.preventDefault();

        bukaReservasiModal(
            'Nomor Telepon Tidak Valid',
            'Nomor telepon tidak valid! Silakan masukkan nomor yang benar, contoh: 081234567890.'
        );

        noHp.focus();

        return;

    }


    if (
        checkIn.value < hariIni
    ) {

        event.preventDefault();

        return;

    }


    if (
        !checkOut.value ||
        checkOut.value <= checkIn.value
    ) {

        event.preventDefault();

        bukaReservasiModal(
            'Tanggal Check-Out Tidak Valid',
            'Tanggal check-out harus setelah check-in!'
        );

        checkOut.focus();

        return;

    }

});


// =====================================================
// BUKA MODAL
// =====================================================

function bukaReservasiModal(judul, pesan) {

    document.getElementById(
        'reservasiModalJudul'
    ).textContent = judul;

    document.getElementById(
        'reservasiModalPesan'
    ).textContent = pesan;

    document.getElementById(
        'reservasiModal'
    ).style.display = 'flex';

}


// =====================================================
// TUTUP MODAL
// =====================================================

function tutupReservasiModal() {

    document.getElementById(
        'reservasiModal'
    ).style.display = 'none';

}

</script>


<?php if ($modal_tampil): ?>

<script>

bukaReservasiModal(
    <?= json_encode($modal_judul); ?>,
    <?= json_encode($modal_pesan); ?>
);

</script>

<?php endif; ?>