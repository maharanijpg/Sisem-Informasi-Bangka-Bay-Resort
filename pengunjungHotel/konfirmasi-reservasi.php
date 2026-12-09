<?php

$nama = $_POST['nama'] ?? '';
$telepon = $_POST['telepon'] ?? '';
$tanggal_pengajuan = $_POST['tanggal_pengajuan'] ?? '';
$tipe_kamar = $_POST['tipe_kamar'] ?? '';
$jumlah_kamar = $_POST['jumlah_kamar'] ?? '';
$dewasa = $_POST['dewasa'] ?? '';
$anak = $_POST['anak'] ?? '';
$check_in = $_POST['check_in'] ?? '';
$check_out = $_POST['check_out'] ?? '';
$pembayaran = $_POST['pembayaran'] ?? '';


// ================================
// HARGA KAMAR
// ================================

$harga_kamar = 0;

switch ($tipe_kamar) {

    case "Standar":
        $harga_kamar = 150000;
        break;

    case "Family":
        $harga_kamar = 300000;
        break;

    case "Delux":
        $harga_kamar = 450000;
        break;

    case "Sweet":
        $harga_kamar = 500000;
        break;

    case "VIP":
        $harga_kamar = 1000000;
        break;
}


// ================================
// TOTAL PESANAN
// ================================

$total_pesanan = $harga_kamar * (int)$jumlah_kamar;

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Konfirmasi Pesanan</title>

    <style>

        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #e5dcdc;
        }

        .container {
            width: 95%;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #91601f;
            font-family: Georgia, serif;
            font-weight: normal;
            letter-spacing: 2px;
            margin-bottom: 25px;
        }

        .box {
            background: white;
            border-radius: 18px;
            padding: 30px 50px;
        }

        .title {
            text-align: center;
            color: #f4a900;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .data {
            width: 75%;
            margin: auto;
        }

        .row {
            display: flex;
            margin-bottom: 13px;
            font-size: 14px;
        }

        .label {
            width: 45%;
            font-weight: bold;
            color: #444;
        }

        .value {
            width: 55%;
            color: #666;
        }

        .total-row {
            display: flex;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 15px;
        }

        .total-label {
            width: 45%;
            font-weight: bold;
            color: #444;
        }

        .total-value {
            width: 55%;
            font-weight: bold;
            color: #91601f;
        }

        .payment-info {
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            background: #fff1d6;
            color: #d47f00;
            font-size: 13px;
            line-height: 1.6;
        }

        .upload-area {
            margin-top: 20px;
        }

        .upload-area label {
            font-size: 13px;
            font-weight: bold;
        }

        input[type="file"] {
            margin-top: 8px;
        }

        .button-area {
            text-align: right;
            margin-top: 25px;
        }

        button {
            background: #ffbd4c;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 13px 35px;
            font-weight: bold;
            letter-spacing: 2px;
            cursor: pointer;
        }

        button:hover {
            background: #efa92f;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Konfirmasi Pesanan</h1>

    <div class="box">

        <div class="title">
            Ringkasan Pesanan
        </div>

        <div class="data">

            <div class="row">
                <div class="label">Nama Lengkap</div>
                <div class="value">
                    <?= htmlspecialchars($nama) ?>
                </div>
            </div>

            <div class="row">
                <div class="label">Nomor Telpon/WA</div>
                <div class="value">
                    <?= htmlspecialchars($telepon) ?>
                </div>
            </div>

            <div class="row">
                <div class="label">Tanggal Pengajuan</div>
                <div class="value">
                    <?= htmlspecialchars($tanggal_pengajuan) ?>
                </div>
            </div>

            <div class="row">
                <div class="label">Tipe Kamar</div>
                <div class="value">
                    <?= htmlspecialchars($tipe_kamar) ?>
                </div>
            </div>

            <div class="row">
                <div class="label">Harga Kamar</div>
                <div class="value">
                    Rp <?= number_format($harga_kamar, 0, ',', '.') ?>
                </div>
            </div>

            <div class="row">
                <div class="label">Jumlah Kamar</div>
                <div class="value">
                    <?= htmlspecialchars($jumlah_kamar) ?> kamar
                </div>
            </div>

            <div class="row">
                <div class="label">Jumlah Tamu</div>
                <div class="value">
                    Dewasa <?= htmlspecialchars($dewasa) ?>,
                    Anak-anak <?= htmlspecialchars($anak) ?>
                </div>
            </div>

            <div class="row">
                <div class="label">Check-In</div>
                <div class="value">
                    <?= htmlspecialchars($check_in) ?>
                </div>
            </div>

            <div class="row">
                <div class="label">Check-Out</div>
                <div class="value">
                    <?= htmlspecialchars($check_out) ?>
                </div>
            </div>

            <div class="row">
                <div class="label">Metode Pembayaran</div>
                <div class="value">
                    <?= htmlspecialchars($pembayaran) ?>
                </div>
            </div>


            <!-- TOTAL PESANAN -->

            <div class="total-row">

                <div class="total-label">
                    Total Pesanan
                </div>

                <div class="total-value">
                    Rp <?= number_format($total_pesanan, 0, ',', '.') ?>
                </div>

            </div>


            <?php if ($pembayaran == "Transfer") : ?>

                <div class="payment-info">

                    Silakan melakukan pembayaran melalui rekening
                    BRI <b>92802842848848398</b> dan upload bukti
                    pembayaran untuk proses verifikasi oleh
                    Front Office.

                </div>


                <form action="proses_reservasi.php"
                      method="POST"
                      enctype="multipart/form-data">

                    <input type="hidden"
                           name="nama"
                           value="<?= htmlspecialchars($nama) ?>">

                    <input type="hidden"
                           name="telepon"
                           value="<?= htmlspecialchars($telepon) ?>">

                    <input type="hidden"
                           name="tanggal_pengajuan"
                           value="<?= htmlspecialchars($tanggal_pengajuan) ?>">

                    <input type="hidden"
                           name="tipe_kamar"
                           value="<?= htmlspecialchars($tipe_kamar) ?>">

                    <input type="hidden"
                           name="jumlah_kamar"
                           value="<?= htmlspecialchars($jumlah_kamar) ?>">

                    <input type="hidden"
                           name="dewasa"
                           value="<?= htmlspecialchars($dewasa) ?>">

                    <input type="hidden"
                           name="anak"
                           value="<?= htmlspecialchars($anak) ?>">

                    <input type="hidden"
                           name="check_in"
                           value="<?= htmlspecialchars($check_in) ?>">

                    <input type="hidden"
                           name="check_out"
                           value="<?= htmlspecialchars($check_out) ?>">

                    <input type="hidden"
                           name="pembayaran"
                           value="<?= htmlspecialchars($pembayaran) ?>">

                    <input type="hidden"
                           name="harga_kamar"
                           value="<?= $harga_kamar ?>">

                    <input type="hidden"
                           name="total_pesanan"
                           value="<?= $total_pesanan ?>">


                    <div class="upload-area">

                        <label>
                            Upload Bukti Pembayaran
                        </label>

                        <br>

                        <input type="file"
                               name="bukti_pembayaran"
                               accept="image/*"
                               required>

                    </div>


                    <div class="button-area">

                        <button type="submit">
                            KIRIM
                        </button>

                    </div>

                </form>


            <?php else : ?>

                <div class="payment-info">

                    Pembayaran dilakukan secara langsung saat
                    check-in. Reservasi akan diproses setelah
                    dikonfirmasi oleh Front Office.

                </div>


                <form action="proses_reservasi.php"
                      method="POST">

                    <input type="hidden"
                           name="nama"
                           value="<?= htmlspecialchars($nama) ?>">

                    <input type="hidden"
                           name="telepon"
                           value="<?= htmlspecialchars($telepon) ?>">

                    <input type="hidden"
                           name="tanggal_pengajuan"
                           value="<?= htmlspecialchars($tanggal_pengajuan) ?>">

                    <input type="hidden"
                           name="tipe_kamar"
                           value="<?= htmlspecialchars($tipe_kamar) ?>">

                    <input type="hidden"
                           name="jumlah_kamar"
                           value="<?= htmlspecialchars($jumlah_kamar) ?>">

                    <input type="hidden"
                           name="dewasa"
                           value="<?= htmlspecialchars($dewasa) ?>">

                    <input type="hidden"
                           name="anak"
                           value="<?= htmlspecialchars($anak) ?>">

                    <input type="hidden"
                           name="check_in"
                           value="<?= htmlspecialchars($check_in) ?>">

                    <input type="hidden"
                           name="check_out"
                           value="<?= htmlspecialchars($check_out) ?>">

                    <input type="hidden"
                           name="pembayaran"
                           value="<?= htmlspecialchars($pembayaran) ?>">

                    <input type="hidden"
                           name="harga_kamar"
                           value="<?= $harga_kamar ?>">

                    <input type="hidden"
                           name="total_pesanan"
                           value="<?= $total_pesanan ?>">


                    <div class="button-area">

                        <button type="submit">
                            KIRIM
                        </button>

                    </div>

                </form>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>