<?php
$page_title = "Tentang Kami";
$page_description = "Mengenal lebih dekat PT Ilalang Arsitek - Perusahaan arsitektur, interior, dan konstruksi terpercaya di Malang";
include 'includes/header.php';
?>

<style>
    /* Custom CSS for About Page */
    :root {
        --accent-color: #f1c40f;
        --text-muted: #6c757d;
        --border-radius-lg: 20px;
    }

    .about-hero {
        height: 400px;
        background: linear-gradient(rgba(44, 95, 45, 0.8), rgba(44, 95, 45, 0.9)), url('img/hero-bg.jpg');
        display: flex;
        align-items: center;
        text-align: center;
        color: #fff;
    }

    .section-padding { padding: 100px 0; }
    
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
    .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
    .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; }

    .about-image-wrapper { position: relative; }
    .about-image-wrapper::after {
        content: '';
        position: absolute;
        top: 20px;
        left: 20px;
        right: -20px;
        bottom: -20px;
        border: 2px solid var(--primary-color);
        border-radius: var(--border-radius-lg);
        z-index: -1;
    }

    .card-feature {
        background: #fff;
        padding: 40px 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        text-align: center;
        height: 100%;
        border-bottom: 4px solid transparent;
    }
    .card-feature:hover {
        transform: translateY(-10px);
        border-bottom-color: var(--primary-color);
        box-shadow: 0 15px 45px rgba(0,0,0,0.1);
    }

    .icon-box {
        width: 70px;
        height: 70px;
        background: var(--light-color);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 28px;
        transition: 0.3s;
    }
    .card-feature:hover .icon-box {
        background: var(--primary-color);
        color: #fff;
    }

    .stat-item h2 { font-size: 48px; font-weight: 800; margin-bottom: 5px; color: var(--accent-color); }
    .stat-item p { font-size: 16px; opacity: 0.9; text-transform: uppercase; letter-spacing: 1px; }

    .vision-mission-box {
        background: #fff;
        padding: 60px;
        border-radius: var(--border-radius-lg);
        box-shadow: 0 20px 60px rgba(0,0,0,0.03);
    }

    /* Responsive */
    @media (max-width: 992px) {
        .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; gap: 40px; }
        .section-padding { padding: 60px 0; }
        .about-image-wrapper::after { display: none; }
        .vision-mission-box { padding: 30px; }
    }
</style>

<section class="about-hero">
    <div class="container">
        <h1 style="font-size: 3rem; font-weight: 800; margin-bottom: 10px;">Tentang Kami</h1>
        <p style="font-size: 1.2rem; opacity: 0.9;">Membangun peradaban melalui arsitektur yang bermakna.</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="grid-2" style="margin-bottom: 100px;">
            <div class="about-text">
                <span style="color: var(--primary-color); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Sejarah Singkat</span>
                <h2 style="font-size: 42px; color: #2c3e50; margin: 15px 0 25px; line-height: 1.2;">
                    <?php echo COMPANY_NAME; ?>
                </h2>
                <p style="font-size: 18px; color: #7f8c8d; margin-bottom: 25px; line-height: 1.6;">
                    "Call us geek, freak, weird, we just love challenges."
                </p>
                <div style="width: 50px; height: 3px; background: var(--primary-color); margin-bottom: 30px;"></div>
                <p style="line-height: 1.8; color: #555; margin-bottom: 20px;">
                    Sejak tahun 2011, PT Ilalang Arsitek telah mendedikasikan diri untuk menciptakan ruang yang fungsional namun puitis. Kami percaya bahwa desain bukan sekadar estetika, melainkan solusi atas permasalahan ruang dan harapan manusia.
                </p>
                <p style="line-height: 1.8; color: #555; margin-bottom: 35px;">
                    Berdasarkan pengalaman panjang di berbagai kota besar seperti Jakarta, Bali, dan Surabaya, kami mengintegrasikan aspek Arsitektur, Interior, dan Konstruksi dalam satu nafas manajemen yang profesional.
                </p>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <a href="properti.php" class="btn" style="padding: 15px 35px; border-radius: 50px;">Jelajahi Proyek</a>
                    <a href="kontak.php" class="btn btn-secondary" style="padding: 15px 35px; border-radius: 50px; background: transparent; border: 2px solid var(--primary-color); color: var(--primary-color);">Hubungi Tim Ahli</a>
                </div>
            </div>
            <div class="about-image-wrapper">
                <img src="img7.png" alt="Tim Ilalang Arsitek" 
                     style="width: 100%; border-radius: var(--border-radius-lg); object-fit: cover; display: block; box-shadow: 0 40px 60px rgba(0,0,0,0.1);"
                     onerror="this.src='images/placeholder.jpg'">
            </div>
        </div>

        <div class="vision-mission-box">
            <div class="grid-2">
                <div style="border-right: 1px solid #eee; padding-right: 20px;">
                    <div class="icon-box" style="margin-left: 0;"><i class="fas fa-eye"></i></div>
                    <h3 style="font-size: 28px; margin-bottom: 20px; color: #2c3e50;">Visi</h3>
                    <p style="line-height: 1.8; color: #666; font-size: 1.1rem;">
                        Menjadi firma arsitektur yang mendefinisikan ulang standar kualitas hunian di Indonesia melalui inovasi teknologi dan kearifan lokal.
                    </p>
                </div>
                <div style="padding-left: 20px;">
                    <div class="icon-box" style="margin-left: 0; background: rgba(44, 95, 45, 0.1);"><i class="fas fa-bullseye"></i></div>
                    <h3 style="font-size: 28px; margin-bottom: 20px; color: #2c3e50;">Misi</h3>
                    <ul style="line-height: 2; color: #555; list-style: none; padding: 0;">
                        <li><i class="fas fa-check-circle" style="color: var(--primary-color); margin-right: 10px;"></i> Menciptakan desain fungsional nan artistik.</li>
                        <li><i class="fas fa-check-circle" style="color: var(--primary-color); margin-right: 10px;"></i> Transparansi total dalam setiap proses konstruksi.</li>
                        <li><i class="fas fa-check-circle" style="color: var(--primary-color); margin-right: 10px;"></i> Mengutamakan kepuasan klien di atas segalanya.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="background: #fcfdfc; padding: 100px 0;">
    <div class="container">
        <div class="section-title" style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 36px; color: #2c3e50;">Layanan Terintegrasi</h2>
            <p style="color: #888;">Kami menangani properti Anda dari konsep hingga kunci diserahkan.</p>
        </div>
        
        <div class="grid-3">
            <div class="card-feature">
                <div class="icon-box"><i class="fas fa-pencil-ruler"></i></div>
                <h3>Arsitektur</h3>
                <p style="color: #777; line-height: 1.6;">Perencanaan denah, visualisasi 3D, hingga gambar kerja teknis yang presisi.</p>
            </div>
            <div class="card-feature">
                <div class="icon-box"><i class="fas fa-couch"></i></div>
                <h3>Interior</h3>
                <p style="color: #777; line-height: 1.6;">Pemilihan material, custom furniture, dan penataan ruang yang memaksimalkan kenyamanan.</p>
            </div>
            <div class="card-feature">
                <div class="icon-box"><i class="fas fa-hammer"></i></div>
                <h3>Konstruksi</h3>
                <p style="color: #777; line-height: 1.6;">Pelaksanaan pembangunan dengan pengawasan ketat untuk menjamin kualitas struktur.</p>
            </div>
        </div>
    </div>
</section>

<section style="background: var(--primary-color); color: #fff; padding: 80px 0;">
    <div class="container">
        <div class="grid-4" style="text-align: center;">
            <div class="stat-item">
                <h2>14+</h2>
                <p>Tahun Pengalaman</p>
            </div>
            <div class="stat-item">
                <h2>200+</h2>
                <p>Proyek Selesai</p>
            </div>
            <div class="stat-item">
                <h2>150+</h2>
                <p>Klien Puas</p>
            </div>
            <div class="stat-item">
                <h2>6</h2>
                <p>Kota Jangkauan</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 style="font-size: 32px; color: #2c3e50;">Keamanan & Legalitas</h2>
            <p style="color: #888;">Investasi Anda aman bersama kami dengan dokumen yang legal dan transparan.</p>
        </div>
        <div class="grid-3">
            <div style="text-align: center;">
                <img src="https://cdn-icons-png.flaticon.com/512/3503/3503825.png" alt="SHM" style="width: 80px; margin-bottom: 20px; filter: grayscale(1) opacity(0.7);">
                <h4 style="font-size: 20px;">SHM</h4>
                <p style="color: #999;">Sertifikat Hak Milik</p>
            </div>
            <div style="text-align: center;">
                <img src="https://cdn-icons-png.flaticon.com/512/1041/1041916.png" alt="IMB" style="width: 80px; margin-bottom: 20px; filter: grayscale(1) opacity(0.7);">
                <h4 style="font-size: 20px;">IMB / PBG</h4>
                <p style="color: #999;">Izin Mendirikan Bangunan</p>
            </div>
            <div style="text-align: center;">
                <img src="https://cdn-icons-png.flaticon.com/512/1584/1584892.png" alt="Legal" style="width: 80px; margin-bottom: 20px; filter: grayscale(1) opacity(0.7);">
                <h4 style="font-size: 20px;">PT Legal</h4>
                <p style="color: #999;">Badan Hukum Terdaftar</p>
            </div>
        </div>
    </div>
</section>

<section style="background: linear-gradient(rgba(44,95,45,0.92), rgba(44,95,45,0.92)), url('assets/img/cta-bg.jpg') center/cover; padding: 100px 0; text-align: center; color: #fff;">
    <div class="container">
        <h2 style="font-size: 42px; font-weight: 700; margin-bottom: 20px;">Wujudkan Hunian Impian Anda</h2>
        <p style="font-size: 20px; margin-bottom: 40px; opacity: 0.9; max-width: 800px; margin-left: auto; margin-right: auto;">
            Mulai langkah pertama konsultasi desain Anda hari ini tanpa biaya. Tim arsitek kami siap membantu.
        </p>
        <div style="display: flex; gap: 20px; justify-content: center;">
            <a href="https://wa.me/yournumber" class="btn" style="background: #fff; color: var(--primary-color); border-radius: 50px; font-weight: 700; padding: 18px 45px;">WhatsApp Konsultasi</a>
            <a href="properti.php" class="btn btn-secondary" style="border-radius: 50px; padding: 18px 45px; border: 2px solid #fff;">Lihat Galeri Proyek</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>