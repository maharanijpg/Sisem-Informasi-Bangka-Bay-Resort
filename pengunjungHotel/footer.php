  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">

        <div>
          <span class="footer-logo">Bangka Bay Resort</span>
          <p class="footer-desc">Resort yang Nyaman dan Memukau</p>
        </div>

        <div class="footer-col">
          <h5 class="footer-col__title">Navigasi Cepat</h5>
          <ul>
            <li><a href="/ProyekTI1/index.php#beranda">Beranda</a></li>
            <li><a href="/ProyekTI1/index.php#about">Tentang</a></li>
            <li><a href="/ProyekTI1/index.php#rooms">Tipe Kamar</a></li>
            <li><a href="/ProyekTI1/fasilitas.php">Fasilitas</a></li>
            <li><a href="/ProyekTI1/index.php#promosi">Promosi</a></li>
            <li><a href="/ProyekTI1/index.php#booking">Reservasi</a></li>
            <li><a href="/ProyekTI1/index.php#ulasan">Ulasan</a></li>
            <li><a href="/ProyekTI1/index.php#kontak">Kontak</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h5 class="footer-col__title">PILIHAN KAMAR</h5>
          <ul>
            <li><a href="/ProyekTI1/index.php#rooms">Standart Room</a></li>
            <li><a href="/ProyekTI1/index.php#rooms">Deluxe Room</a></li>
            <li><a href="/ProyekTI1/index.php#rooms">Suite Room</a></li>
            <li><a href="/ProyekTI1/index.php#rooms">Family Room</a></li>
            <li><a href="/ProyekTI1/index.php#rooms">VIP Room</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h5 class="footer-col__title">Media Sosial</h5>
          <div class="footer-socials">
            <a href="https://www.instagram.com/bangka_bay_resort?stkn=bnM3aHY1dXBiMGlw" class="footer-social-btn" target="_blank" rel="noopener noreferrer">Instagram</a>
            <a href="https://www.tiktok.com/@bangka.bay.resort?_r=1&_t=ZS-9AIxP1kH1s4" class="footer-social-btn" target="_blank" rel="noopener noreferrer">Tiktok</a>

          </div>
        </div>

      </div>

      <div class="footer-bottom">
        <p>© 2026 Bangka Bay Resort</p>
      </div>
    </div>
  </footer>

  
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const menuLinks = document.querySelectorAll(".navbar__links a");

    function updateActiveMenu() {
      const halaman = location.pathname.split("/").pop().toLowerCase();
      if (halaman !== "index.php" && halaman !== "") {
        return;
      }
      let activeLink = menuLinks[0];

      menuLinks.forEach(function (link) {
        const hash = link.getAttribute("href").split("#")[1];
        const section = document.getElementById(hash);

        if (section && section.getBoundingClientRect().top <= 150) {
          activeLink = link;
        }
      });

      menuLinks.forEach(function (link) {
        link.classList.toggle("active", link === activeLink);
      });
    }

    window.addEventListener("scroll", updateActiveMenu);
    window.addEventListener("hashchange", updateActiveMenu);

    menuLinks.forEach(function (link) {
      link.addEventListener("click", function () {
        menuLinks.forEach(function (item) {
          item.classList.toggle("active", item === this);
        }, this);
      });
    });

    updateActiveMenu();
  });
</script>

</body>
</html>
