<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/smtp.php';


// =====================================================
// FUNGSI KIRIM KARTU RESERVASI
// =====================================================

function kirimKartuReservasi($idReservasi)
{
    global $koneksi;


    // =================================================
    // AMBIL DATA RESERVASI
    // =================================================

    $sqlReservasi = "
        SELECT
            r.id_reservasi,
            r.nama_pemesan,
            r.email,
            r.kode_reservasi,
            r.jml_dewasa,
            r.jml_anak,
            r.check_in,
            r.check_out,
            r.metode_byr,
            r.status_bayar,
            r.status_pemesanan

        FROM tabel_reservasi r

        WHERE r.id_reservasi = ?
    ";


    $stmt = mysqli_prepare(
        $koneksi,
        $sqlReservasi
    );


    if (!$stmt) {
        return false;
    }


    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $idReservasi
    );


    mysqli_stmt_execute($stmt);


    $result = mysqli_stmt_get_result($stmt);

    $reservasi = mysqli_fetch_assoc($result);


    mysqli_stmt_close($stmt);


    if (!$reservasi) {
        return false;
    }


    // =================================================
    // CEK EMAIL
    // =================================================

    if (
        empty($reservasi['email'])
    ) {
        return false;
    }


    // =================================================
    // AMBIL DETAIL KAMAR
    // =================================================

    $sqlKamar = "
        SELECT
            dk.kode_kamar,
            dk.nomor_kamar,
            tk.nama_tipe,
            tk.harga_kamar

        FROM tabel_detailreservasi dr

        INNER JOIN tabel_detailkamar dk
            ON dr.id_detail = dk.id_detail

        INNER JOIN tabel_tipekamar tk
            ON dk.id_tipekamar = tk.id_tipekamar

        WHERE dr.id_reservasi = ?

        ORDER BY dk.nomor_kamar ASC
    ";


    $stmtKamar = mysqli_prepare(
        $koneksi,
        $sqlKamar
    );


    if (!$stmtKamar) {
        return false;
    }


    mysqli_stmt_bind_param(
        $stmtKamar,
        "i",
        $idReservasi
    );


    mysqli_stmt_execute($stmtKamar);


    $resultKamar =
        mysqli_stmt_get_result(
            $stmtKamar
        );


    $daftarKamar = [];


    while (
        $row =
        mysqli_fetch_assoc($resultKamar)
    ) {

        $daftarKamar[] = $row;
    }


    mysqli_stmt_close($stmtKamar);


    // =================================================
    // HITUNG LAMA MENGINAP
    // =================================================

    $checkIn =
        new DateTime(
            $reservasi['check_in']
        );

    $checkOut =
        new DateTime(
            $reservasi['check_out']
        );


    $lamaMenginap =
        $checkIn->diff($checkOut)->days;


    // =================================================
    // HITUNG TOTAL
    // =================================================

    $total = 0;


    foreach (
        $daftarKamar as $kamar
    ) {

        $total +=
            (float) $kamar['harga_kamar']
            * $lamaMenginap;
    }


    $totalRupiah =
        'Rp ' .
        number_format(
            $total,
            0,
            ',',
            '.'
        );


    // =================================================
    // FORMAT TANGGAL
    // =================================================

    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];


    function tanggalKartu($tanggal, $bulan)
    {
        $timestamp =
            strtotime($tanggal);

        return date('d', $timestamp)
            . ' '
            . $bulan[
                (int) date(
                    'm',
                    $timestamp
                )
            ]
            . ' '
            . date(
                'Y',
                $timestamp
            );
    }


    // =================================================
    // DETAIL KAMAR
    // =================================================

    $htmlKamar = '';


    foreach (
        $daftarKamar as $kamar
    ) {

        $harga =
            number_format(
                $kamar['harga_kamar'],
                0,
                ',',
                '.'
            );


        $htmlKamar .= "

            <tr>

                <td style='padding:10px;border-bottom:1px solid #eee;'>
                    {$kamar['nama_tipe']}
                </td>

                <td style='padding:10px;border-bottom:1px solid #eee;'>
                    Kamar {$kamar['nomor_kamar']}
                </td>

                <td style='padding:10px;border-bottom:1px solid #eee;'>
                    Rp {$harga}
                </td>

            </tr>

        ";
    }


    // =================================================
    // INFORMASI PEMBAYARAN
    // =================================================

    if (
        strtolower(
            $reservasi['metode_byr']
        ) === 'cash'
    ) {

        $informasiPembayaran = "

            <div style='
                background:#fff3cd;
                padding:15px;
                border-radius:8px;
                margin-top:20px;
            '>

                <strong>
                    Pembayaran Cash
                </strong>

                <p>
                    Harap melakukan pembayaran sebesar
                    <strong>
                        {$totalRupiah}
                    </strong>
                    secara langsung di Bangka Bay Resort
                    saat melakukan check-in.
                </p>

            </div>

        ";

    } else {

        $informasiPembayaran = "

            <div style='
                background:#dff4e5;
                padding:15px;
                border-radius:8px;
                margin-top:20px;
            '>

                <strong>
                    Pembayaran {$reservasi['metode_byr']}
                </strong>

                <p>
                    Status pembayaran:
                    <strong>
                        {$reservasi['status_bayar']}
                    </strong>
                </p>

            </div>

        ";
    }


    // =================================================
    // ISI EMAIL
    // =================================================

    $isiEmail = "

        <div style='
            font-family:Arial,sans-serif;
            max-width:700px;
            margin:auto;
            color:#333;
        '>

            <div style='
                background:#c99b55;
                color:white;
                padding:25px;
                text-align:center;
            '>

                <h2>
                    BANGKA BAY RESORT
                </h2>

                <p>
                    Kartu Reservasi
                </p>

            </div>


            <div style='padding:25px;'>

                <p>
                    Halo
                    <strong>
                        {$reservasi['nama_pemesan']}
                    </strong>,
                </p>


                <p>
                    Reservasi Anda telah
                    <strong>dikonfirmasi</strong>.
                    Berikut adalah kartu reservasi Anda.
                </p>


                <div style='
                    text-align:center;
                    padding:15px;
                    background:#f7f7f7;
                    margin:20px 0;
                '>

                    <small>
                        Kode Reservasi
                    </small>

                    <h2>
                        {$reservasi['kode_reservasi']}
                    </h2>

                </div>


                <h3>
                    Detail Menginap
                </h3>


                <table style='
                    width:100%;
                    border-collapse:collapse;
                '>

                    <tr>

                        <td style='padding:8px;'>
                            Check-In
                        </td>

                        <td style='padding:8px;'>
                            " .
                            tanggalKartu(
                                $reservasi['check_in'],
                                $bulan
                            )
                            . "
                        </td>

                    </tr>


                    <tr>

                        <td style='padding:8px;'>
                            Check-Out
                        </td>

                        <td style='padding:8px;'>
                            " .
                            tanggalKartu(
                                $reservasi['check_out'],
                                $bulan
                            )
                            . "
                        </td>

                    </tr>


                    <tr>

                        <td style='padding:8px;'>
                            Lama Menginap
                        </td>

                        <td style='padding:8px;'>
                            {$lamaMenginap} malam
                        </td>

                    </tr>


                    <tr>

                        <td style='padding:8px;'>
                            Jumlah Tamu
                        </td>

                        <td style='padding:8px;'>
                            {$reservasi['jml_dewasa']}
                            Dewasa,
                            {$reservasi['jml_anak']}
                            Anak
                        </td>

                    </tr>

                </table>


                <h3 style='margin-top:25px;'>
                    Detail Kamar
                </h3>


                <table style='
                    width:100%;
                    border-collapse:collapse;
                '>

                    <thead>

                        <tr style='background:#f5f5f5;'>

                            <th style='padding:10px;text-align:left;'>
                                Tipe Kamar
                            </th>

                            <th style='padding:10px;text-align:left;'>
                                Nomor
                            </th>

                            <th style='padding:10px;text-align:left;'>
                                Harga / Malam
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        {$htmlKamar}

                    </tbody>

                </table>


                <div style='
                    margin-top:20px;
                    padding:15px;
                    background:#f8f8f8;
                    text-align:right;
                '>

                    <strong>
                        Total:
                        {$totalRupiah}
                    </strong>

                </div>


                {$informasiPembayaran}


                <p style='margin-top:25px;'>

                    Silakan simpan email ini sebagai
                    bukti reservasi dan tunjukkan
                    kode reservasi saat melakukan
                    check-in.

                </p>

            </div>


            <div style='
                background:#fafafa;
                padding:15px;
                text-align:center;
                font-size:12px;
                color:#777;
            '>

                Bangka Bay Resort<br>
                Terima kasih telah memilih kami.

            </div>

        </div>

    ";


    // =================================================
    // KIRIM EMAIL MENGGUNAKAN SMTP
    // =================================================

    return kirimEmail(
        $reservasi['email'],
        $reservasi['nama_pemesan'],
        'Kartu Reservasi - ' .
        $reservasi['kode_reservasi'],
        $isiEmail
    );
}