    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <!-- Company Info -->
                <div class="footer-section">
                    <h3><?php echo COMPANY_NAME; ?></h3>
                    <p><?php echo COMPANY_TAGLINE; ?></p>
                    <p><?php echo COMPANY_ADDRESS; ?></p>
                    <div class="social-links" style="margin-top: 20px;">
                        <a href="https://instagram.com/ilalang.architect" target="_blank">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://facebook.com" target="_blank">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://linkedin.com/company/ilalang-corp" target="_blank">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-section">
                    <h3>Menu Cepat</h3>
                    <a href="index.php">Beranda</a>
                    <a href="properti.php">Daftar Properti</a>
                    <a href="tentang.php">Tentang Kami</a>
                    <a href="lokasi.php">Lokasi</a>
                    <a href="progres.php">Progress Pembangunan</a>
                    <a href="artikel.php">Artikel & Tips</a>
                </div>

                <!-- Layanan -->
                <div class="footer-section">
                    <h3>Layanan Kami</h3>
                    <a href="#">Desain Arsitektur</a>
                    <a href="#">Desain Interior</a>
                    <a href="#">Branding</a>
                    <a href="#">Konstruksi</a>
                    <a href="#">Manajemen Proyek</a>
                    <a href="#">Konsultasi</a>
                </div>

                <!-- Contact -->
                <div class="footer-section">
                    <h3>Hubungi Kami</h3>
                    <p><i class="fas fa-phone"></i> <?php echo COMPANY_PHONE; ?></p>
                    <p><i class="fas fa-envelope"></i> <?php echo COMPANY_EMAIL; ?></p>
                    <p><i class="fas fa-map-marker-alt"></i> Malang, Jawa Timur</p>
                    <p style="margin-top: 15px;">
                        <strong>Jam Operasional:</strong><br>
                        Senin - Sabtu: 08:00 - 17:00<br>
                        Minggu: Tutup
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo COMPANY_NAME; ?>. All Rights Reserved. | 
                   <a href="#" style="color: inherit;">Privacy Policy</a> | 
                   <a href="#" style="color: inherit;">Terms of Service</a>
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="js/main.js"></script>
</body>
</html>
