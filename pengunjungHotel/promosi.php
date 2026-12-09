
<?php

// =====================================================
// KONEKSI DATABASE
// =====================================================

require_once __DIR__ . '/../config/koneksi.php';


// =====================================================
// AMBIL PROMOSI AKTIF
// =====================================================

$query = mysqli_query(
    $koneksi,
    "SELECT *
     FROM tabel_promosi
     WHERE status = 'aktif'
     ORDER BY id_promosi DESC"
);

?>

<section id="promosi" class="promosi-section">

    <div class="promosi-container">

        <!-- HEADER SECTION -->
        <div class="section-header">

            <span class="section-eyebrow">
                SPECIAL OFFERS
            </span>

            <h3 class="section-title">
                Enjoy The Vacation
            </h3>

            <p class="promosi-subtitle">
                Temukan penawaran spesial dan nikmati pengalaman
                menginap yang lebih istimewa di Bangka Bay Resort.
            </p>

        </div>


        <?php if ($query && mysqli_num_rows($query) > 0) : ?>

            <!-- DAFTAR PROMOSI -->
            <div class="promosi-list">

                <?php
                $nomor = 0;

                while ($promo = mysqli_fetch_assoc($query)) :
                    $nomor++;
                ?>

                    <!-- PROMO CARD -->
                    <div class="promo-card">

                        <!-- FOTO PROMO -->
                        <div class="promo-image">

                            <?php if (!empty($promo['foto'])) : ?>
                                <img
                                    src="/ProyekTI1/Gambar/promosi/<?php echo rawurlencode($promo['foto']); ?>"
                                    alt="<?php echo htmlspecialchars($promo['nama_promosi']); ?>"
                                >
                            <?php else : ?>
                                <img
                                    src="/ProyekTI1/Gambar/bghome.jpg"
                                    alt="<?php echo htmlspecialchars($promo['nama_promosi']); ?>"
                                >
                            <?php endif; ?>

                            <span class="promo-number">
                                PENAWARAN <?php echo str_pad($nomor, 2, '0', STR_PAD_LEFT); ?>
                            </span>

                        </div>


                        <!-- INFORMASI PROMO -->
                        <div class="promo-info">

                            <div class="promo-info-content">

                                <span class="promo-label">
                                    EXCLUSIVE OFFER
                                </span>

                                <h2>
                                    <?php
                                    echo htmlspecialchars(
                                        $promo['nama_promosi']
                                    );
                                    ?>
                                </h2>

                                <p>
                                    <?php
                                    echo htmlspecialchars(
                                        $promo['deskripsi']
                                    );
                                    ?>
                                </p>

                            </div>


                            <!-- DISKON -->
                            <div class="promo-discount">

                                <span>
                                    DISKON
                                </span>

                                <strong>
                                    <?php
                                    echo number_format(
                                        $promo['diskon'],
                                        0,
                                        ',',
                                        '.'
                                    );
                                    ?>%
                                </strong>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php else : ?>

            <!-- DATA PROMO KOSONG -->
            <div class="promo-empty">

                <p>
                    Belum ada promosi yang tersedia saat ini.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
