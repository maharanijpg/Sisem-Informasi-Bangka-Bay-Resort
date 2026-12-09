
<?php

// =====================================================
// KONFIRMASI PEMBAYARAN
// =====================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/koneksi.php';


// =====================================================
// CEK ID PEMBAYARAN
// =====================================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    echo popupSiap() . "<script>
        popupAlert('ID pembayaran tidak valid.', '/ProyekTI1/FrontOffice/fo_index.php?page=pembayaran');
    </script>";

    exit;
}

$idPembayaran = (int) $_GET['id'];


// =====================================================
// MULAI TRANSACTION
// =====================================================

mysqli_begin_transaction($koneksi);

try {

    // =================================================
    // 1. AMBIL DATA PEMBAYARAN DAN RESERVASI
    // =================================================

    $sql = "
        SELECT
            p.id_pembayaran,
            p.id_reservasi,
            p.status_bayar,

            r.kode_reservasi,
            r.nama_pemesan,
            r.id_tipekamar,
            r.jumlah_kamar,
            r.check_in,
            r.check_out,
            r.status_pemesanan

        FROM tabel_pembayaran p

        INNER JOIN tabel_reservasi r
            ON p.id_reservasi = r.id_reservasi

        WHERE p.id_pembayaran = ?

        FOR UPDATE
    ";

    $stmt = mysqli_prepare($koneksi, $sql);

    if (!$stmt) {
        throw new Exception("Gagal mengambil data pembayaran.");
    }

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $idPembayaran
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal menjalankan query pembayaran.");
    }

    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);


    // =================================================
    // 2. VALIDASI DATA
    // =================================================

    if (!$data) {
        throw new Exception("Data pembayaran tidak ditemukan.");
    }

    if ($data['status_bayar'] === 'Lunas') {
        throw new Exception("Pembayaran ini sudah dikonfirmasi.");
    }

    if ($data['status_bayar'] === 'Ditolak') {
        throw new Exception("Pembayaran yang sudah ditolak tidak dapat dikonfirmasi.");
    }

    if (empty($data['id_tipekamar'])) {
        throw new Exception("Tipe kamar pada reservasi tidak ditemukan.");
    }

    $idReservasi = (int) $data['id_reservasi'];
    $idTipe = (int) $data['id_tipekamar'];
    $jumlahKamar = (int) $data['jumlah_kamar'];

    $checkIn = $data['check_in'];
    $checkOut = $data['check_out'];

    if ($jumlahKamar <= 0) {
        throw new Exception("Jumlah kamar tidak valid.");
    }

    if ($checkIn >= $checkOut) {
        throw new Exception("Tanggal check-in dan check-out tidak valid.");
    }


    // =================================================
    // 3. CEK ALOKASI RESERVASI SEBELUMNYA
    // =================================================

    $sqlCek = "
        SELECT COUNT(*) AS total
        FROM tabel_detailreservasi
        WHERE id_reservasi = ?
    ";

    $stmtCek = mysqli_prepare($koneksi, $sqlCek);

    if (!$stmtCek) {
        throw new Exception("Gagal memeriksa alokasi kamar.");
    }

    mysqli_stmt_bind_param(
        $stmtCek,
        "i",
        $idReservasi
    );

    mysqli_stmt_execute($stmtCek);

    $resultCek = mysqli_stmt_get_result($stmtCek);
    $dataCek = mysqli_fetch_assoc($resultCek);

    mysqli_stmt_close($stmtCek);

    if ((int) $dataCek['total'] > 0) {
        throw new Exception("Reservasi ini sudah memiliki alokasi kamar. Periksa data sebelum mengonfirmasi ulang.");
    }


    // =================================================
    // 4. CARI KAMAR YANG TERSEDIA
    // =================================================
    // Kamar dipilih berdasarkan:
    // - Tipe kamar yang dipesan.
    // - Tidak memiliki reservasi lain dengan tanggal
    //   menginap yang bertabrakan.
    // - Pembayaran reservasi lain bukan Ditolak.
    //
    // Status Terisi tetap diperhitungkan melalui
    // tanggal reservasi yang sudah terhubung.
    // =================================================

    
$sqlKamar = "
    SELECT
        dk.id_detail,
        dk.nomor_kamar,
        dk.status_kamar

    FROM tabel_detailkamar dk

    WHERE dk.id_tipekamar = ?

    AND dk.status_kamar IN ('Tersedia', 'Dipesan', 'Terisi')

    AND NOT EXISTS (
        SELECT 1
        FROM tabel_detailreservasi dr

        INNER JOIN tabel_reservasi r
            ON dr.id_reservasi = r.id_reservasi

        WHERE dr.id_detail = dk.id_detail
          AND r.status_bayar <> 'Ditolak'
          AND r.check_in < ?
          AND r.check_out > ?
    )

    ORDER BY dk.nomor_kamar ASC
    LIMIT ?

    FOR UPDATE
";


    $stmtKamar = mysqli_prepare($koneksi, $sqlKamar);

    if (!$stmtKamar) {
    throw new Exception(
        "Gagal memeriksa ketersediaan kamar: "
        . mysqli_error($koneksi)
    );
}

    mysqli_stmt_bind_param(
        $stmtKamar,
        "issi",
        $idTipe,
        $checkOut,
        $checkIn,
        $jumlahKamar
    );

    if (!mysqli_stmt_execute($stmtKamar)) {
        throw new Exception("Gagal mencari kamar yang tersedia.");
    }

    $resultKamar = mysqli_stmt_get_result($stmtKamar);

    $daftarKamar = [];

    while ($row = mysqli_fetch_assoc($resultKamar)) {
        $daftarKamar[] = $row;
    }

    mysqli_stmt_close($stmtKamar);


    // =================================================
    // 5. PASTIKAN JUMLAH KAMAR MENCUKUPI
    // =================================================

    if (count($daftarKamar) < $jumlahKamar) {

        throw new Exception(
            "Kamar tidak mencukupi. Jumlah kamar yang diminta: "
            . $jumlahKamar
            . ", sedangkan kamar yang tersedia: "
            . count($daftarKamar)
            . "."
        );
    }


    // =================================================
    // 6. ALOKASIKAN KAMAR KE RESERVASI
    // =================================================

    foreach ($daftarKamar as $kamar) {

        $idDetail = (int) $kamar['id_detail'];

        // ---------------------------------------------
        // SIMPAN DETAIL RESERVASI
        // ---------------------------------------------

        $sqlDetail = "
            INSERT INTO tabel_detailreservasi
            (
                id_reservasi,
                id_detail
            )
            VALUES (?, ?)
        ";

        $stmtDetail = mysqli_prepare(
            $koneksi,
            $sqlDetail
        );

        if (!$stmtDetail) {
            throw new Exception("Gagal menyiapkan alokasi kamar.");
        }

        mysqli_stmt_bind_param(
            $stmtDetail,
            "ii",
            $idReservasi,
            $idDetail
        );

        if (!mysqli_stmt_execute($stmtDetail)) {
            throw new Exception("Gagal menyimpan alokasi kamar.");
        }

        mysqli_stmt_close($stmtDetail);


        // ---------------------------------------------
        // UPDATE STATUS KAMAR
        // ---------------------------------------------
        // Jika kamar sedang Terisi karena reservasi
        // sebelumnya, statusnya tetap Terisi.
        // Jika tidak, status berubah menjadi Dipesan.
        // ---------------------------------------------

        $sqlUpdateKamar = "
    UPDATE tabel_detailkamar
    SET status_kamar = 'Dipesan'
    WHERE id_detail = ?
";

        $stmtUpdateKamar = mysqli_prepare(
            $koneksi,
            $sqlUpdateKamar
        );

        if (!$stmtUpdateKamar) {
            throw new Exception("Gagal menyiapkan perubahan status kamar.");
        }

        mysqli_stmt_bind_param(
            $stmtUpdateKamar,
            "i",
            $idDetail
        );

        if (!mysqli_stmt_execute($stmtUpdateKamar)) {
            throw new Exception("Gagal memperbarui status kamar.");
        }

        mysqli_stmt_close($stmtUpdateKamar);
    }


    // =================================================
    // 7. UPDATE STATUS PEMBAYARAN
    // =================================================

    $sqlPembayaran = "
        UPDATE tabel_pembayaran

        SET
            status_bayar = 'Lunas',
            tgl_bayar = CURDATE()

        WHERE id_pembayaran = ?
    ";

    $stmtPembayaran = mysqli_prepare(
        $koneksi,
        $sqlPembayaran
    );

    if (!$stmtPembayaran) {
        throw new Exception("Gagal menyiapkan update pembayaran.");
    }

    mysqli_stmt_bind_param(
        $stmtPembayaran,
        "i",
        $idPembayaran
    );

    if (!mysqli_stmt_execute($stmtPembayaran)) {
        throw new Exception("Gagal memperbarui status pembayaran.");
    }

    mysqli_stmt_close($stmtPembayaran);


    // =================================================
    // 8. UPDATE STATUS RESERVASI
    // =================================================

    $sqlReservasi = "
        UPDATE tabel_reservasi

        SET
            status_bayar = 'Lunas',
            status_pemesanan = 'Dikonfirmasi',
            status_checkin = 'Belum Check In'

        WHERE id_reservasi = ?
    ";

    $stmtReservasi = mysqli_prepare(
        $koneksi,
        $sqlReservasi
    );

    if (!$stmtReservasi) {
        throw new Exception("Gagal menyiapkan update reservasi.");
    }

    mysqli_stmt_bind_param(
        $stmtReservasi,
        "i",
        $idReservasi
    );

    if (!mysqli_stmt_execute($stmtReservasi)) {
        throw new Exception("Gagal memperbarui status reservasi.");
    }

    mysqli_stmt_close($stmtReservasi);


    // =================================================
    // 9. SIMPAN SEMUA PERUBAHAN
    // =================================================

    mysqli_commit($koneksi);


    // =================================================
    // 10. NOTIFIKASI BERHASIL
    // =================================================

    echo popupSiap() . "<script>
        popupAlert(
            'Pembayaran berhasil dikonfirmasi. '
            + 'Sebanyak {$jumlahKamar} kamar berhasil dialokasikan.',
            '/ProyekTI1/FrontOffice/fo_index.php?page=pembayaran'
        );
    </script>";

    exit;


} catch (Exception $e) {

    // =================================================
    // BATALKAN SEMUA PERUBAHAN JIKA GAGAL
    // =================================================

    mysqli_rollback($koneksi);

    $pesanError = json_encode(
        'Gagal mengonfirmasi pembayaran: ' . $e->getMessage()
    );

    echo popupSiap() . "<script>
        popupAlert(
            {$pesanError},
            '/ProyekTI1/FrontOffice/fo_index.php?page=pembayaran'
        );
    </script>";

    exit;
}

?>
