<?php
$page_title = "Lokasi";
$page_description = "Lokasi kantor dan properti PT Ilalang Arsitek di Malang, Jawa Timur";
include 'includes/header.php';
?>

<style>
    /* Global Page Variables */
    :root {
        --primary-green: #2c5f2d;
        --accent-yellow: #f1c40f;
        --soft-gray: #f8f9fa;
        --text-dark: #2d3436;
        --text-muted: #636e72;
        --card-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    /* Hero Section */
    .hero-location {
        height: 40vh;
        min-height: 300px;
        background: linear-gradient(rgba(44, 95, 45, 0.85), rgba(44, 95, 45, 0.95)), url('img/hero-bg.jpg') center/cover;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
        padding: 0 20px;
    }
    .hero-location h1 {
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 800;
        margin-bottom: 10px;
    }
    .hero-location p {
        font-size: clamp(1rem, 2vw, 1.2rem);
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Layout Containers */
    .section-padding { padding: 60px 0; }
    .grid-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    /* Info Cards */
    .info-card {
        background: #fff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        height: 100%;
    }
    .contact-item {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
    }
    .icon-circle {
        width: 45px;
        height: 45px;
        background: var(--soft-gray);
        color: var(--primary-green);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.1rem;
    }
    
    /* Map Styling */
    .map-wrapper {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
        line-height: 0;
    }

    /* Facility Grid */
    .facility-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 20px;
    }
    .facility-item {
        background: #fff;
        padding: 20px;
        border-radius: 15px;
        text-align: center;
        transition: 0.3s;
        border: 1px solid #eee;
    }
    .facility-item i {
        font-size: 1.5rem;
        color: var(--primary-green);
        margin-bottom: 10px;
    }
    .facility-item h4 { font-size: 0.9rem; margin: 0; color: var(--text-dark); }

    /* Coverage Area */
    .coverage-section {
        background: var(--soft-gray);
        border-radius: 30px;
        padding: 40px;
        margin-top: 50px;
    }
    .city-badge {
        background: #fff;
        padding: 15px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        color: var(--primary-green);
    }

    /* Mobile App Optimization */
    @media (max-width: 768px) {
        .section-padding { padding: 40px 15px; }
        .hero-location { height: 250px; }
        .info-card { padding: 20px; }
        .coverage-section { padding: 25px 15px; border-radius: 0; margin-left: -15px; margin-right: -15px; }
        .facility-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>

<section class="hero-location">
    <div class="container">
        <h1>Lokasi Kami</h1>
        <p>Temukan titik proyek strategis dan kantor pusat kami untuk konsultasi properti terbaik.</p>
        <div style="width: 40px; height: 4px; background: var(--accent-yellow); margin: 20px auto; border-radius: 10px;"></div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        
        <h2 style="text-align: center; color: var(--primary-green); font-weight: 700; margin-bottom: 10px;">Kantor Pusat</h2>
        <p style="text-align: center; color: var(--text-muted); margin-bottom: 40px;">Kami siap menyambut kedatangan Anda</p>

        <div class="grid-container">
            <div class="info-card">
                <h3 style="margin-bottom: 25px; font-weight: 700; color: var(--primary-green);"><?php echo COMPANY_NAME; ?></h3>
                
                <div class="contact-item">
                    <div class="icon-circle"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <small style="color: var(--text-muted); display: block;">Alamat</small>
                        <span style="font-weight: 500;"><?php echo COMPANY_ADDRESS; ?></span>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="icon-circle"><i class="fas fa-phone"></i></div>
                    <div>
                        <small style="color: var(--text-muted); display: block;">Telepon</small>
                        <a href="tel:<?php echo COMPANY_PHONE; ?>" style="text-decoration: none; color: inherit; font-weight: 500;"><?php echo COMPANY_PHONE; ?></a>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="icon-circle"><i class="fas fa-clock"></i></div>
                    <div>
                        <small style="color: var(--text-muted); display: block;">Jam Operasional</small>
                        <span style="font-weight: 500;">Senin - Sabtu: 08:00 - 17:00</span>
                    </div>
                </div>

                <div style="margin-top: 30px; display: flex; gap: 10px;">
                    <a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>" class="btn" style="flex: 1; background: #25d366; color: white; padding: 12px; border-radius: 12px; text-align: center; text-decoration: none; font-weight: 600;">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    <a href="kontak.php" class="btn" style="flex: 1; background: var(--primary-green); color: white; padding: 12px; border-radius: 12px; text-align: center; text-decoration: none; font-weight: 600;">
                        <i class="fas fa-envelope"></i> Kontak
                    </a>
                </div>
            </div>

            <div class="map-wrapper">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.213904642434!2d112.6567!3d-7.9839!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwNTknMDIuMCJTIDExMsKwMzknMjQuMSJF!5e0!3m2!1sid!2sid!4v1620000000000!5m2!1sid!2sid" 
                    width="100%" height="100%" style="border:0; min-height: 350px;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>

        <div style="margin-top: 80px;">
            <h3 style="text-align: center; color: var(--primary-green); margin-bottom: 30px; font-weight: 700;">Fasilitas Terdekat</h3>
            <div class="facility-grid">
                <div class="facility-item"><i class="fas fa-school"></i><h4>Pendidikan</h4></div>
                <div class="facility-item"><i class="fas fa-hospital"></i><h4>Kesehatan</h4></div>
                <div class="facility-item"><i class="fas fa-shopping-cart"></i><h4>Belanja</h4></div>
                <div class="facility-item"><i class="fas fa-mosque"></i><h4>Ibadah</h4></div>
                <div class="facility-item"><i class="fas fa-utensils"></i><h4>Kuliner</h4></div>
                <div class="facility-item"><i class="fas fa-bus"></i><h4>Transport</h4></div>
            </div>
        </div>

        <div class="coverage-section">
            <h3 style="text-align: center; color: var(--primary-green); margin-bottom: 30px; font-weight: 700;">Jangkauan Layanan</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px;">
                <div class="city-badge"><i class="fas fa-check-circle"></i> Malang</div>
                <div class="city-badge"><i class="fas fa-check-circle"></i> Surabaya</div>
                <div class="city-badge"><i class="fas fa-check-circle"></i> Yogyakarta</div>
                <div class="city-badge"><i class="fas fa-check-circle"></i> Jakarta</div>
                <div class="city-badge"><i class="fas fa-check-circle"></i> Kalimantan</div>
                <div class="city-badge"><i class="fas fa-check-circle"></i> Bali</div>
            </div>
            <p style="text-align: center; margin-top: 30px; color: var(--text-muted); font-size: 0.9rem;">
                Kami melayani konsultasi dan proyek di seluruh kota besar di Indonesia.
            </p>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>