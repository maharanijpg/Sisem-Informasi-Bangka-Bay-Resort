<section id="beranda" class="hero">
    <div class="hero-background"></div>
    <div class="hero-overlay"></div>

    <div class="hero__content">
        <span class="hero__eyebrow">Welcome to Bangka Bay Resort</span>

        <h2 class="hero__title">
            Comfort for <br><em class="gradient-text">Every Moment</em>
        </h2>

        <p class="hero__subtitle">
            Selamat datang di website Bangka Bay Resort seperadik!<br>
            Nikmati kenyamanan dan keindahan pesona pantai Bangka bersama Bangka Bay Resort.
        </p>

        <div class="hero__actions">
            <a href="#rooms" class="btn-hero-secondary">Explore ruangan</a>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const background = document.querySelector(".hero-background");

    const images = [
        "/ProyekTI1/Gambar/bghome.jpg",
        "/ProyekTI1/Gambar/bghome2.jpg",
        "/ProyekTI1/Gambar/bghome3.jpg",
        "/ProyekTI1/Gambar/bghome4.jpg",
        "/ProyekTI1/Gambar/bghome5.jpg"
    ];

    let currentIndex = 0;

    // Memuat foto terlebih dahulu agar pergantian lebih halus
    images.forEach(function (src) {
        const img = new Image();
        img.src = src;
    });

    setInterval(function () {
        background.classList.add("fade-out");

        setTimeout(function () {
            currentIndex = (currentIndex + 1) % images.length;

            background.style.backgroundImage =
                `url('${images[currentIndex]}')`;

            background.classList.remove("fade-out");
        }, 1000);

    }, 5000);
});
</script>