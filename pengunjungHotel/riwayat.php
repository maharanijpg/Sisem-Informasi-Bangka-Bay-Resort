<?php
require_once __DIR__ . '/../config/koneksi.php';


$query = mysqli_query(
    $koneksi,
    "
    SELECT
        r.id_reservasi,
        r.id_user,
        r.nama_pemesan,
        r.no_hp,
        r.email,
        r.tanggal_reservasi,
        CASE
            WHEN r.kode_reservasi IS NOT NULL
            AND TRIM(r.kode_reservasi) <> ''
            THEN r.kode_reservasi
            ELSE CONCAT('BBR-', LPAD(r.id_reservasi, 6, '0'))
        END AS kode_reservasi,
        r.jml_dewasa,
        r.jml_anak,
        r.check_in,
        r.check_out,
        r.metode_byr,
        r.status_bayar,
        r.status_pemesanan,
        r.status_checkin,

        tk.nama_tipe AS tipe_kamar,

        r.jumlah_kamar AS jumlah_kamar,

        GROUP_CONCAT(
            DISTINCT dk.nomor_kamar
            ORDER BY dk.nomor_kamar
            SEPARATOR ', '
        ) AS nomor_kamar,

        rf.status_refund,
        rf.tanggal_batal,
        rf.total_refund

    FROM tabel_reservasi r

    LEFT JOIN tabel_tipekamar tk
        ON r.id_tipekamar = tk.id_tipekamar

    LEFT JOIN tabel_detailreservasi dr
        ON r.id_reservasi = dr.id_reservasi

    LEFT JOIN tabel_detailkamar dk
        ON dr.id_detail = dk.id_detail

    LEFT JOIN tabel_refund rf
        ON r.id_reservasi = rf.id_reservasi

    GROUP BY
        r.id_reservasi

    ORDER BY
        r.id_reservasi DESC
    "
);

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #542d14;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 25px 0 50px;
        }

        h1 {
            text-align: center;
            color: white;
            font-family: Georgia, serif;
            font-weight: normal;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        .history-box {
            background: white;
            border-radius: 18px;
            padding: 32px 25px;
            min-height: 400px;
        }

        .order-card {
            background: #c5dce4;
            padding: 18px 20px;
            margin-bottom: 20px;
            cursor: pointer;
            transition: 0.2s;
            border-radius: 10px;
        }

        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .order-content {
            display: grid;
            grid-template-columns: 1fr 180px;
            gap: 20px;
        }

        .room-name {
            color: #f4a900;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .info {
            color: #333;
            font-size: 14px;
            line-height: 1.7;
        }

        .status {
            font-weight: bold;
        }

        .total {
            text-align: left;
            font-weight: bold;
            color: #333;
        }

        .total-price {
            margin-top: 5px;
            color: #91601f;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 100px 20px;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            z-index: 10;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            padding: 30px;
            overflow-y: auto;
        }

        .modal-content {
            background: white;
            width: 90%;
            max-width: 600px;
            margin: 30px auto;
            border-radius: 18px;
            padding: 30px;
            position: relative;
        }

        .close {
            position: absolute;
            right: 22px;
            top: 15px;
            font-size: 28px;
            cursor: pointer;
            color: #777;
        }

        .modal-title {
            text-align: center;
            color: #91601f;
            font-family: Georgia, serif;
            margin-bottom: 25px;
        }

        .detail-row {
            display: flex;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .detail-label {
            width: 45%;
            font-weight: bold;
            color: #444;
        }

        .detail-value {
            width: 55%;
            color: #666;
        }

        .action-area {
            margin-top: 25px;
            text-align: right;
        }

        .refund-button {
            background: #e57373;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .refund-button:hover {
            background: #d85c5c;
        }

        .cancel-button {
            background: #999;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .cancel-button:hover {
            background: #777;
        }

        @media (max-width: 650px) {
            .order-content {
                grid-template-columns: 1fr;
            }
            .total {
                text-align: left;
            }
            .detail-row {
                display: block;
            }
            .detail-label, .detail-value {
                width: 100%;
            }
            .detail-value {
                margin-top: 3px;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Riwayat Pesanan</h1>

    <div class="history-box">
        <?php if (mysqli_num_rows($query) > 0) : ?>
            <?php while ($data = mysqli_fetch_assoc($query)) : ?>
                <?php
                // Bersihkan dan petakan data dengan aman
                $idReservasi      = (int) $data['id_reservasi'];
                $kodeReservasi    = $data['kode_reservasi'];
                $namaPemesan      = $data['nama_pemesan'];
                $noHp             = $data['no_hp'];
                $tipeKamar        = $data['tipe_kamar'] ?: 'Belum ditentukan';
                $jumlahKamar      = (int) $data['jumlah_kamar'];
                
                // Ambil nomor kamar dari hasil query utama, jika kosong tampilkan 'Belum ditentukan'
                $nomorKamar       = (!empty($data['nomor_kamar'])) ? $data['nomor_kamar'] : 'Belum ditentukan';

                $jmlDewasa        = (int) $data['jml_dewasa'];
                $jmlAnak          = (int) $data['jml_anak'];
                $tanggalReservasi = $data['tanggal_reservasi'];
                $checkIn          = $data['check_in'];
                $checkOut         = $data['check_out'];
                $metodeBayar      = $data['metode_byr'];
                $statusBayar      = $data['status_bayar'];
                $statusPemesanan  = $data['status_pemesanan'];
                $statusCheckin    = $data['status_checkin'];
                
                $statusRefund     = $data['status_refund'] ?? '';
                $tanggalBatal     = $data['tanggal_batal'] ?? '';
                $totalRefund      = $data['total_refund'] ?? 0;
                ?>

                <!-- CARD RESERVASI -->
                <div
                    class="order-card"
                    onclick="lihatDetail(
                        <?= htmlspecialchars($idReservasi, ENT_QUOTES) ?>,
                        '<?= htmlspecialchars($kodeReservasi, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($namaPemesan, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($noHp, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($tipeKamar, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($jumlahKamar, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($nomorKamar, ENT_QUOTES, 'UTF-8') ?>',
                        '<?= htmlspecialchars($jmlDewasa, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($jmlAnak, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($tanggalReservasi, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($checkIn, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($checkOut, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($metodeBayar, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($statusBayar, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($statusPemesanan, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($statusCheckin, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($statusRefund, ENT_QUOTES) ?>',
                        '<?= htmlspecialchars($tanggalBatal, ENT_QUOTES) ?>',
                        '<?= $totalRefund ?>'
                    )"
                >
                    <div class="order-content">
                        <div class="info">
                            <div class="room-name">
                                Pesanan Kamar <?= htmlspecialchars($tipeKamar) ?>
                            </div>
                            <div>
                                Nomor Kamar : <strong><?= htmlspecialchars($nomorKamar) ?></strong>
                            </div>
                            <div>
                                Jumlah Kamar : <?= htmlspecialchars($jumlahKamar) ?>
                            </div>
                            <div>
                                Check-In : <?= date('d/m/Y', strtotime($checkIn)) ?>
                            </div>
                            <div>
                                Check-Out : <?= date('d/m/Y', strtotime($checkOut)) ?>
                            </div>
                            <div class="status">
                                Status : 
                                <?php
                                    $statusTampil = $statusPemesanan;
                                    if (strtolower(trim($statusBayar ?? '')) === 'ditolak') {
                                        $statusTampil = 'Pembayaran Ditolak';
                                    } elseif (strtolower(trim($statusCheckin ?? '')) === 'sudah check in') {
                                        $statusTampil = 'Check In';
                                    } elseif (strtolower(trim($statusCheckin ?? '')) === 'sudah check out') {
                                        $statusTampil = 'Check Out';
                                    }
                                    echo htmlspecialchars($statusTampil ?? '-', ENT_QUOTES, 'UTF-8');
                                ?>
                            </div>
                        </div>

                        <div class="total">
                            <div>
                                <strong>Kode Reservasi:</strong>
                                <?= htmlspecialchars($kodeReservasi ?? '-', ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            <div class="total-price">
                                <?= htmlspecialchars($kodeReservasi) ?>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>
        <?php else : ?>
            <div class="empty">
                Belum ada riwayat pesanan.
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- MODAL DETAIL -->
<div id="detailModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="tutupDetail()">&times;</span>
        <h2 class="modal-title">Detail Pesanan</h2>

        <div class="detail-row">
            <div class="detail-label">Kode Reservasi</div>
            <div class="detail-value" id="kode"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Nomor Kamar</div>
            <div class="detail-value" id="nomorKamar"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Nama Pemesan</div>
            <div class="detail-value" id="nama"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Nomor Telepon/WA</div>
            <div class="detail-value" id="telepon"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Tipe Kamar</div>
            <div class="detail-value" id="tipe"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Jumlah Kamar</div>
            <div class="detail-value" id="jumlah"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Jumlah Tamu</div>
            <div class="detail-value" id="tamu"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Tanggal Reservasi</div>
            <div class="detail-value" id="tanggalReservasi"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Check-In</div>
            <div class="detail-value" id="checkin"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Check-Out</div>
            <div class="detail-value" id="checkout"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Metode Pembayaran</div>
            <div class="detail-value" id="pembayaran"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Status Pembayaran</div>
            <div class="detail-value" id="statusPembayaran"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Status Pemesanan</div>
            <div class="detail-value" id="statusPemesanan"></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Status Check-In</div>
            <div class="detail-value" id="statusCheckin"></div>
        </div>

        <div id="actionButton" class="action-area"></div>
    </div>
</div>

<!-- MODAL UPLOAD ULANG BUKTI -->
<div id="modalUploadUlang" class="modal">
    <div class="modal-content">
        <span class="close" onclick="tutupUploadUlang()">&times;</span>
        <h2 class="modal-title">Unggah Ulang Bukti Pembayaran</h2>
        <form id="formUploadUlang" enctype="multipart/form-data">
            <input type="hidden" name="id_reservasi" id="uploadIdReservasi">
            <label>Pilih Bukti Pembayaran Baru</label>
            <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.webp" required>
            <p style="font-size: 13px; margin-top: 10px;">Format JPG, PNG, atau WebP. Maksimal 5 MB.</p>
            <div class="action-area">
                <button type="submit" class="refund-button" style="background: #d89a00;">
                    Kirim Bukti Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

<?php echo popupSiap(); ?>
<script>
function lihatDetail(
    idReservasi, kode, nama, telepon, tipe, jumlah, nomorKamar, dewasa, anak, 
    tanggalReservasi, checkin, checkout, pembayaran, statusPembayaran, 
    statusPemesanan, statusCheckin, statusRefund, tanggalBatal, totalRefund
) {
    document.getElementById("kode").innerText = kode;
    document.getElementById("nama").innerText = nama;
    document.getElementById("telepon").innerText = telepon;
    document.getElementById("tipe").innerText = tipe;
    document.getElementById("jumlah").innerText = jumlah + " kamar";
    document.getElementById("nomorKamar").innerText = nomorKamar;
    document.getElementById("tamu").innerText = "Dewasa " + dewasa + ", Anak-anak " + anak;
    document.getElementById("tanggalReservasi").innerText = tanggalReservasi;
    document.getElementById("checkin").innerText = checkin;
    document.getElementById("checkout").innerText = checkout;
    document.getElementById("pembayaran").innerText = pembayaran;
    document.getElementById("statusPembayaran").innerText = statusPembayaran;
    document.getElementById("statusPemesanan").innerText = statusPemesanan;
    document.getElementById("statusCheckin").innerText = statusCheckin;

    let action = "";

    if (statusPembayaran.toLowerCase().trim() === 'ditolak' && ['transfer', 'qris'].includes(pembayaran.toLowerCase().trim())) {
        action += `
            <button type="button" class="refund-button" style="background: #d89a00;" onclick="event.stopPropagation(); bukaUploadUlang(${idReservasi});">
                Unggah Ulang Bukti Pembayaran
            </button>
        `;
    }

    document.getElementById("actionButton").innerHTML = action;
    document.getElementById("detailModal").style.display = "block";
}

function tutupDetail() {
    document.getElementById("detailModal").style.display = "none";
}

window.onclick = function(event) {
    let modal = document.getElementById("detailModal");
    if (event.target === modal) {
        modal.style.display = "none";
    }
};

function bukaUploadUlang(id) {
    document.getElementById('uploadIdReservasi').value = id;
    document.getElementById('modalUploadUlang').style.display = 'block';
}

function tutupUploadUlang() {
    document.getElementById('modalUploadUlang').style.display = 'none';
}

document.getElementById('formUploadUlang').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('upload_ulang_bukti.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        popupAlert(data.pesan, function () {
            if (data.berhasil) {
                window.location.reload();
            }
        });
    })
    .catch(error => {
        popupAlert('Terjadi kesalahan saat mengunggah bukti pembayaran.');
        console.error(error);
    });
});
</script>

</body>
</html>