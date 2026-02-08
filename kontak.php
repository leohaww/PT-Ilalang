<?php
$page_title = "Hubungi Kami";
$page_description = "Hubungi PT Ilalang Arsitek untuk konsultasi properti dan informasi lebih lanjut";
include 'includes/header.php';

$success_message = '';
$error_message = '';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $property_id = isset($_POST['property_id']) ? intval($_POST['property_id']) : null;
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    $query = "INSERT INTO bookings (property_id, nama, email, telepon, pesan) 
              VALUES (" . ($property_id ? $property_id : "NULL") . ", '$nama', '$email', '$telepon', '$pesan')";
    
    if(mysqli_query($conn, $query)) {
        $success_message = "Terima kasih! Pesan Anda telah kami terima. Tim kami akan segera menghubungi Anda.";
    } else {
        $error_message = "Maaf, terjadi kesalahan. Silakan coba lagi.";
    }
}

// Get property if specified
$property_id = isset($_GET['property_id']) ? intval($_GET['property_id']) : 0;
$selected_property = null;
if($property_id) {
    $query = "SELECT * FROM properties WHERE id = $property_id";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) > 0) {
        $selected_property = mysqli_fetch_assoc($result);
    }
}
?>

<!-- Page Header -->
<section class="hero" style="
    height: 300px; 
    background: linear-gradient(rgba(44, 95, 45, 0.8), rgba(44, 95, 45, 0.9)), url('img/hero-bg.jpg'); 
    background-size: cover; 
    background-position: center; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    color: #ffffff;
    padding: 0 20px;
">
    <div class="container">
        <div class="hero-content" style="text-align: center;">
            <h1 style="
                font-size: 2.8rem; 
                font-weight: 800; 
                margin-bottom: 12px; 
                letter-spacing: -1px;
                text-shadow: 0 4px 15px rgba(0,0,0,0.2);
            ">Hubungi Kami</h1>
            
            <p style="
                font-size: 1.15rem; 
                font-weight: 300; 
                opacity: 0.9; 
                max-width: 600px; 
                margin: 0 auto;
                line-height: 1.6;
            ">Tim kami siap memberikan konsultasi terbaik untuk membantu Anda mewujudkan hunian impian</p>
            
            <div style="
                width: 45px; 
                height: 4px; 
                background: #f1c40f; 
                margin: 25px auto 0; 
                border-radius: 10px;
            "></div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Information -->
            <div class="contact-info-box">
                <h2 style="color: var(--primary-color); margin-bottom: 30px;">Informasi Kontak</h2>
                
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 5px; color: var(--primary-color);">Alamat Kantor</h4>
                        <p><?php echo COMPANY_ADDRESS; ?></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 5px; color: var(--primary-color);">Telepon</h4>
                        <p><a href="tel:<?php echo COMPANY_PHONE; ?>" style="color: inherit; text-decoration: none;">
                            <?php echo COMPANY_PHONE; ?>
                        </a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 5px; color: var(--primary-color);">Email</h4>
                        <p><a href="mailto:<?php echo COMPANY_EMAIL; ?>" style="color: inherit; text-decoration: none;">
                            <?php echo COMPANY_EMAIL; ?>
                        </a></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 5px; color: var(--primary-color);">WhatsApp</h4>
                        <p><a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>" target="_blank" style="color: inherit; text-decoration: none;">
                            <?php echo COMPANY_PHONE; ?>
                        </a></p>
                    </div>
                </div>

                <div style="margin-top: 30px; padding: 20px; background: #fff; border-radius: 10px;">
                    <h4 style="color: var(--primary-color); margin-bottom: 15px;">Jam Operasional</h4>
                    <p style="margin-bottom: 8px;"><strong>Senin - Jumat:</strong> 08:00 - 17:00</p>
                    <p style="margin-bottom: 8px;"><strong>Sabtu:</strong> 08:00 - 14:00</p>
                    <p><strong>Minggu:</strong> Tutup</p>
                </div>

                <div style="margin-top: 20px;">
                    <h4 style="color: var(--primary-color); margin-bottom: 15px;">Ikuti Kami</h4>
                    <div class="social-links" style="gap: 10px;">
                        <a href="https://instagram.com/ilalang.architect" target="_blank" 
                           style="width: 40px; height: 40px; background: var(--primary-color); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>" target="_blank" 
                           style="width: 40px; height: 40px; background: #25D366; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://facebook.com" target="_blank" 
                           style="width: 40px; height: 40px; background: #1877F2; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://linkedin.com/company/ilalang-corp" target="_blank" 
                           style="width: 40px; height: 40px; background: #0A66C2; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h2 style="color: var(--primary-color); margin-bottom: 10px;">Kirim Pesan</h2>
                <p style="color: #666; margin-bottom: 30px;">Isi formulir di bawah ini dan kami akan segera menghubungi Anda</p>

                <?php if($success_message): ?>
                    <div style="padding: 15px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>

                <?php if($error_message): ?>
                    <div style="padding: 15px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 20px;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <?php if($selected_property): ?>
                    <div style="padding: 15px; background: var(--light-color); border-left: 4px solid var(--primary-color); margin-bottom: 20px;">
                        <strong>Properti yang diminati:</strong> <?php echo htmlspecialchars($selected_property['nama_properti']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <?php if($property_id): ?>
                        <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="nama">Nama Lengkap <span style="color: red;">*</span></label>
                        <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap Anda">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="contoh@email.com">
                    </div>

                    <div class="form-group">
                        <label for="telepon">Nomor Telepon <span style="color: red;">*</span></label>
                        <input type="tel" id="telepon" name="telepon" required placeholder="08xx xxxx xxxx">
                    </div>

                    <div class="form-group">
                        <label for="pesan">Pesan <span style="color: red;">*</span></label>
                        <textarea id="pesan" name="pesan" required placeholder="Tuliskan pertanyaan atau kebutuhan Anda di sini..."></textarea>
                    </div>

                    <button type="submit" class="btn" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>

                    <p style="margin-top: 15px; font-size: 14px; color: #666; text-align: center;">
                        Atau hubungi langsung via WhatsApp<br>
                        <a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>?text=Halo%20<?php echo urlencode(COMPANY_NAME); ?>" 
                           style="color: var(--primary-color); font-weight: bold;" target="_blank">
                            <i class="fab fa-whatsapp"></i> Klik di sini
                        </a>
                    </p>
                </form>
            </div>
        </div>

        <!-- Map -->
        <div style="margin-top: 60px;">
            <h2 style="color: var(--primary-color); text-align: center; margin-bottom: 30px;">Lokasi Kantor Kami</h2>
            <div style="border-radius: 10px; overflow: hidden; box-shadow: var(--shadow);">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.4285424142257!2d112.6337!3d-7.9666!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwNTcnNTkuOCJTIDExMsKwMzgnMDEuMyJF!5e0!3m2!1sen!2sid!4v1234567890"
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
