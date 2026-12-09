<?php
session_start();
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/smtp.php';   // berisi fungsi kirimEmail()

// Alamat halaman login yang ditulis di dalam email.
// Ganti bila website sudah online, mis. 'https://namadomain.com/login.php'
const URL_LOGIN = 'http://localhost/ProyekTI1/login.php';

// Batas permintaan agar kotak masuk pengunjung tidak dibanjiri email
const BATAS_PERMINTAAN = 3;    // maksimal 3 permintaan ...
const JENDELA_MENIT    = 5;   // ... dalam 5 menit


/* ---------------------------------------------------------
   Pop up (popupAlert) lalu pindah halaman / kembali ke form
   --------------------------------------------------------- */
function popup($pesan, $tujuan = null)
{
    $aksi = $tujuan ? json_encode($tujuan) : '-1';

    echo popupSiap();
    echo '<script>popupAlert(' . json_encode($pesan) . ', ' . $aksi . ');</script>';
    exit;
}

/* ---------------------------------------------------------
   Cek apakah email ini sudah terlalu sering meminta password.
   Riwayat permintaan dicatat di tabel password_resets.
   Bila tabel bermasalah, pembatasan dilewati (tidak memblokir).
   --------------------------------------------------------- */
function terlaluSering($koneksi, array $daftarIdUser)
{
    try {
        $in = implode(',', array_map('intval', $daftarIdUser));

        $q = mysqli_query(
            $koneksi,
            "SELECT COUNT(*) AS jml
             FROM password_resets
             WHERE user_id IN ($in)
             AND created_at > (NOW() - INTERVAL " . JENDELA_MENIT . " MINUTE)"
        );

        if (!$q) {
            return false;
        }

        $baris = mysqli_fetch_assoc($q);

        return (int) $baris['jml'] >= BATAS_PERMINTAAN;

    } catch (Throwable $e) {
        return false;
    }
}

function catatPermintaan($koneksi, $idUser)
{
    try {
        // Hapus catatan yang sudah lebih dari sehari
        mysqli_query(
            $koneksi,
            "DELETE FROM password_resets WHERE created_at < (NOW() - INTERVAL 1 DAY)"
        );

        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO password_resets (user_id, token_hash, expires_at)
             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL " . JENDELA_MENIT . " MINUTE))"
        );

        if (!$stmt) {
            return;
        }

        $penanda = hash('sha256', random_bytes(32));

        mysqli_stmt_bind_param($stmt, "is", $idUser, $penanda);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

    } catch (Throwable $e) {
    }
}

function h($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}


/* =========================================================
   PROSES FORM
   ========================================================= */
if (isset($_POST['kirim'])) {

    $email = trim($_POST['email'] ?? '');

    if ($email === '') {
        popup('Email tidak boleh kosong!');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        popup('Format email tidak valid!');
    }

    $stmt = mysqli_prepare(
    $koneksi,
        "SELECT id_user, username, password, role
        FROM tabel_user
        WHERE email = ?
        AND role IN ('admin', 'frontoffice', 'pengunjung')
        LIMIT 1"
    );
    
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);

    $akun = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $akun[] = $baris;
    }
    mysqli_stmt_close($stmt);

    // Email tidak cocok / belum terdaftar
    if (count($akun) === 0) {
        popup('Email salah atau belum terdaftar.');
    }

    // Pembatasan jumlah permintaan
    $daftarId = array_column($akun, 'id_user');

    if (terlaluSering($koneksi, $daftarId)) {
        popup(
            'Terlalu banyak permintaan. Silakan coba lagi dalam ' .
            JENDELA_MENIT . ' menit.'
        );
    }

    catatPermintaan($koneksi, (int) $akun[0]['id_user']);

    // ----- Susun isi email -----
    $barisAkun = '';

    foreach ($akun as $a) {
        $barisAkun .= '
            <table style="width:100%;border-collapse:collapse;margin:0 0 14px;">
                <tr>
                    <td style="padding:8px 12px;background:#f6efe6;color:#7a6a5e;width:110px;">Username</td>
                    <td style="padding:8px 12px;background:#f6efe6;font-weight:bold;">' . h($a['username']) . '</td>
                </tr>
                <tr>
                    <td style="padding:8px 12px;background:#fbf7f1;color:#7a6a5e;">Password</td>
                    <td style="padding:8px 12px;background:#fbf7f1;font-family:Consolas,monospace;font-size:16px;font-weight:bold;letter-spacing:1px;">' . h($a['password']) . '</td>
                </tr>
            </table>';
    }

    $subjek = 'Password Akun Bangka Bay Resort';

    $isi = '
        <div style="font-family:Arial,Helvetica,sans-serif;max-width:520px;margin:0 auto;border:1px solid #eadfd0;border-radius:12px;overflow:hidden;">

            <div style="background:#4b2c13;color:#ffffff;padding:20px 24px;">
                <h2 style="margin:0;font-weight:600;">Bangka Bay Resort</h2>
            </div>

            <div style="padding:24px;color:#333333;line-height:1.6;">

                <p style="margin-top:0;">Halo, <strong>' . h($akun[0]['username']) . '</strong>,</p>

                <p>
                    Kami menerima permintaan lupa password untuk akun Anda.
                    Berikut data login akun Anda:
                </p>

                ' . $barisAkun . '

                <p>
                    Silakan login kembali melalui tautan berikut:<br>
                    <a href="' . h(URL_LOGIN) . '" style="color:#b8860b;">' . h(URL_LOGIN) . '</a>
                </p>

                <p style="color:#888888;font-size:13px;margin-bottom:0;">
                    Jika Anda tidak merasa meminta password, abaikan email ini.
                    Jangan membagikan password Anda kepada siapa pun.
                </p>

            </div>
        </div>';

    // ----- Kirim -----
    $terkirim = kirimEmail($email, $akun[0]['username'], $subjek, $isi);

    if ($terkirim) {
        popup(
            'Password telah dikirim ke email Anda. ' .
            'Silakan cek kotak masuk (atau folder Spam), lalu login kembali.',
            'login.php'
        );
    }

    popup(
        'Email gagal dikirim. Pastikan koneksi internet aktif ' .
        'dan pengaturan SMTP sudah benar, lalu coba lagi.'
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lupa Password - Bangka Bay Resort</title>

    <link rel="stylesheet" href="css/style_pengunjung.css">
</head>

<body class="login-page lupa-page">

    <div class="login-bg-lines"></div>

    <div class="content-user">
        <div class="card-user">

            <form method="post">
                <fieldset>

                    <legend>LUPA PASSWORD</legend>

                    <p class="lupa-info">
                        Masukkan email yang Anda gunakan saat register.
                        Jika sesuai, password akun Anda akan kami kirim
                        ke email tersebut.
                    </p>

                    <p>EMAIL</p>
                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan email Anda"
                        autocomplete="email"
                        autofocus
                        required
                    >

                    <input
                        type="submit"
                        name="kirim"
                        value="KIRIM PASSWORD"
                    >

                    <p class="login-link">
                        Sudah ingat password?
                        <a href="login.php">Kembali ke Login</a>
                    </p>

                </fieldset>
            </form>

        </div>
    </div>

</body>
</html>