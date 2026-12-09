
<?php
// Nomor WhatsApp resort
$waNomor  = '6282371020797';
$waTampil = '+62 823-7102-0797';
$waPesan  = 'Halo Bangka Bay Resort, saya ingin bertanya mengenai reservasi.';
$waLink   = 'https://wa.me/' . $waNomor . '?text=' . rawurlencode($waPesan);

$alamat   = 'Jalan Pantai Rambak No.27, Jelitik, Sungai Liat, Kabupaten Bangka, Kepulauan Bangka Belitung';
$petaUrl  = 'https://www.google.com/maps?q=' . rawurlencode('Pantai Rambak Sungai Liat') . '&output=embed';
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

<section id="contact" class="kontak-page">
    <div class="kontak-container">

        <div class="kontak-heading">
            

            <h2 class="kontak-judul">
                Let's make your stay
                <span>memorable.</span>
            </h2>

            <p class="kontak-deskripsi">
                Kami siap membantu untuk merencanakan pengalaman menginap
                yang nyaman dan menyenangkan di Bangka Bay Resort.
            </p>
        </div>

        <div class="kontak-grid">

            <!-- INFORMASI KONTAK -->
            <div class="kontak-info">

                <div class="kontak-card">
                    <div class="kontak-card-icon">
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    </div>

                    <div class="kontak-card-content">
                        <span class="kontak-card-label">VISIT OUR RESORT</span>
                        <h3>Find Us Here</h3>
                        <p><?= htmlspecialchars($alamat) ?></p>
                    </div>
                </div>

                <div class="kontak-card kontak-card-wa">
                    <div class="kontak-card-icon">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    </div>

                    <div class="kontak-card-content">
                        <span class="kontak-card-label">HAVE A QUESTION?</span>
                        <h3>Talk to Us</h3>
                        <p><?= htmlspecialchars($waTampil) ?></p>

                        <a class="kontak-wa-button"
                           href="<?= htmlspecialchars($waLink, ENT_QUOTES) ?>"
                           target="_blank"
                           rel="noopener noreferrer">
                            Chat via WhatsApp
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>
                </div>

            </div>

            <!-- GOOGLE MAPS -->
            <div class="kontak-map-wrapper">

                <div class="kontak-map-heading">
                    <div>
                        <span>OUR LOCATION</span>
                        <h3>Explore Our Location</h3>
                    </div>

                    <i class="fa-solid fa-location-crosshairs"></i>
                </div>

                <div class="kontak-peta">
                    <iframe
                        title="Lokasi Bangka Bay Resort"
                        src="<?= htmlspecialchars($petaUrl, ENT_QUOTES) ?>"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <div class="kontak-map-footer">
                    <span>
                        <i class="fa-solid fa-map-pin"></i>
                        Rambak Beach, Bangka
                    </span>
                    <span class="kontak-map-status">
                        <span></span> Find Us
                    </span>
                </div>

            </div>

        </div>
    </div>
</section>
