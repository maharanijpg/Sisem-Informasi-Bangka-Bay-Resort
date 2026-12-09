<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "db_bangkabayresort";
$koneksi = mysqli_connect($db_host,$db_user,$db_pass,$db_name);

if(mysqli_connect_error()){
    echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();
} 

/* =========================================================
   POPUP (pengganti alert/confirm)
========================================================= */
if (!function_exists('popupSiap')) {

    function popupSiap()
    {
        static $sudah = false;   // hanya dicetak sekali per halaman

        if ($sudah) {
            return '';
        }

        $sudah = true;

        return <<<'HTML'
<style>
.bbr-popup{display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);align-items:center;justify-content:center;padding:20px;box-sizing:border-box;z-index:2147483000;font-family:'Segoe UI',Arial,sans-serif}
.bbr-popup.is-open{display:flex}
.bbr-popup__box{width:420px;max-width:100%;background:#fff;border-radius:16px;padding:30px;box-sizing:border-box;text-align:center;box-shadow:0 10px 35px rgba(0,0,0,.25)}
.bbr-popup__ikon{width:56px;height:56px;margin:0 auto 14px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:700}
.bbr-popup__ikon--sukses{background:#e8f5e9;color:#2e7d32}
.bbr-popup__ikon--gagal{background:#fdecea;color:#c62828}
.bbr-popup__ikon--peringatan,.bbr-popup__ikon--tanya{background:#fff4dc;color:#c99b55}
.bbr-popup__judul{margin:0 0 12px;color:#333;font-size:22px;font-weight:700}
.bbr-popup__pesan{margin:0 0 25px;color:#555;font-size:15px;line-height:1.6;white-space:pre-line;word-break:break-word}
.bbr-popup__aksi{display:flex;justify-content:center;gap:10px}
.bbr-popup__aksi button{min-width:90px;padding:10px 20px;border:none;border-radius:8px;cursor:pointer;font-size:14px;font-family:inherit}
.bbr-popup__ya{background:#c99b55;color:#fff}
.bbr-popup__tidak{background:#eee;color:#333}
</style>
<script>
(function () {
    if (window.popupAlert) { return; }

    var antrean = [], sibuk = false, kotak = null;
    var JUDUL = { sukses: "Berhasil", gagal: "Gagal", peringatan: "Perhatian" };
    var IKON  = { sukses: "\u2713", gagal: "\u2715", peringatan: "!", tanya: "?" };

    function siap(fn) {
        if (document.body) { fn(); } else { document.addEventListener("DOMContentLoaded", fn); }
    }

    function tebakTipe(t) {
        t = String(t).toLowerCase();
        if (/berhasil|sukses/.test(t)) { return "sukses"; }
        if (/gagal|salah|error|ditolak|tidak (valid|dapat|bisa|ditemukan|sesuai|cocok|tersedia)|sudah digunakan|sudah terdaftar|terlalu/.test(t)) { return "gagal"; }
        return "peringatan";
    }

    function buat() {
        if (kotak) { return kotak; }
        kotak = document.createElement("div");
        kotak.className = "bbr-popup";
        kotak.innerHTML =
            '<div class="bbr-popup__box" role="dialog" aria-modal="true">' +
            '<div class="bbr-popup__ikon"></div><h2 class="bbr-popup__judul"></h2>' +
            '<p class="bbr-popup__pesan"></p><div class="bbr-popup__aksi"></div></div>';
        document.body.appendChild(kotak);
        return kotak;
    }

    function tombol(teks, kelas, fn) {
        var b = document.createElement("button");
        b.type = "button"; b.className = kelas; b.textContent = teks; b.onclick = fn;
        return b;
    }

    function tampil(item) {
        sibuk = true;
        siap(function () {
            var o = buat();
            var aksi = o.querySelector(".bbr-popup__aksi");

            o.querySelector(".bbr-popup__ikon").className = "bbr-popup__ikon bbr-popup__ikon--" + item.tipe;
            o.querySelector(".bbr-popup__ikon").textContent = IKON[item.tipe];
            o.querySelector(".bbr-popup__judul").textContent = item.judul;
            o.querySelector(".bbr-popup__pesan").textContent = item.pesan;
            aksi.innerHTML = "";

            function tutup(hasil) {
                o.classList.remove("is-open");
                document.removeEventListener("keydown", esc);
                sibuk = false;
                item.selesai(hasil);
                if (antrean.length) { tampil(antrean.shift()); }
            }
            function esc(e) { if (e.key === "Escape") { tutup(false); } }

            if (item.tanya) {
                aksi.appendChild(tombol("Ya", "bbr-popup__ya", function () { tutup(true); }));
                aksi.appendChild(tombol("Tidak", "bbr-popup__tidak", function () { tutup(false); }));
            } else {
                aksi.appendChild(tombol("OK", "bbr-popup__ya", function () { tutup(true); }));
            }

            document.addEventListener("keydown", esc);
            o.classList.add("is-open");
            aksi.querySelector("button").focus();
        });
    }

    function antri(item) { if (sibuk) { antrean.push(item); } else { tampil(item); } }

    /* popupAlert(pesan, tujuan)  tujuan: "url" | -1 (kembali) | fungsi | kosong */
    window.popupAlert = function (pesan, tujuan, tipe) {
        return new Promise(function (selesai) {
            var jenis = tipe || tebakTipe(pesan);
            antri({
                tanya: false, tipe: jenis, judul: JUDUL[jenis], pesan: String(pesan),
                selesai: function () {
                    if (typeof tujuan === "function") { tujuan(); }
                    else if (tujuan === -1) { window.history.back(); }
                    else if (typeof tujuan === "string" && tujuan !== "") { window.location.href = tujuan; }
                    selesai();
                }
            });
        });
    };

    /* popupTanya(pesan, fungsiYa) */
    window.popupTanya = function (pesan, fungsiYa) {
        antri({
            tanya: true, tipe: "tanya", judul: "Konfirmasi", pesan: String(pesan),
            selesai: function (ya) { if (ya && typeof fungsiYa === "function") { fungsiYa(); } }
        });
    };

    /* onclick="return popupKonfirmasi(this, 'Yakin?')"  /  onsubmit pada <form> */
    window.popupKonfirmasi = function (el, pesan) {
        if (el && el.__setuju) { el.__setuju = false; return true; }
        window.popupTanya(pesan, function () {
            if (!el) { return; }
            el.__setuju = true;
            if (el.tagName === "FORM") { el.requestSubmit ? el.requestSubmit() : el.submit(); }
            else { el.click(); }
        });
        return false;
    };
})();
</script>
HTML;
    }
}
?>