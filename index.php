<?php
$page_title = "Beranda";
$page_description = "PT Ilalang Arsitek - Properti perumahan berkualitas dengan desain modern dan elegan di Malang";
include 'includes/header.php';

// Filter type untuk properti unggulan
$filter_type = isset($_GET['type']) ? $_GET['type'] : '';

// PERBAIKAN: Menambahkan LIMIT 3 agar hanya muncul 3 pilihan tipe sesuai permintaan
$query_types = "SELECT tipe, luas_bangunan, luas_tanah 
                FROM properties 
                WHERE featured = 1 AND status = 'tersedia' 
                GROUP BY tipe 
                ORDER BY tipe ASC 
                LIMIT 3";
$result_types = mysqli_query($conn, $query_types);

// Ambil gambar representatif untuk setiap tipe properti
$query_type_images = "SELECT DISTINCT p.tipe,
                      (SELECT image_path FROM property_images WHERE property_id = p.id AND is_primary = 1 LIMIT 1) as image_path
                      FROM properties p
                      WHERE p.featured = 1 AND p.status = 'tersedia' AND p.tipe IS NOT NULL
                      ORDER BY p.tipe";
$result_type_images = mysqli_query($conn, $query_type_images);

// Ambil properti featured
$query_featured = "SELECT p.*,
                    (SELECT image_path FROM property_images WHERE property_id = p.id AND is_primary = 1 LIMIT 1) as image
                    FROM properties p
                    WHERE p.featured = 1 AND p.status = 'tersedia'";

if($filter_type) {
    $query_featured .= " AND p.tipe = '" . mysqli_real_escape_string($conn, $filter_type) . "'";
}

$query_featured .= " ORDER BY p.created_at DESC
                    LIMIT 3";
$result_featured = mysqli_query($conn, $query_featured);

// Ambil testimoni
$query_testimonials = "SELECT * FROM testimonials WHERE status = 'approved' ORDER BY created_at DESC LIMIT 3";
$result_testimonials = mysqli_query($conn, $query_testimonials);
?>

<style>
/* Styling Kartu Informasi */
.info-card-modern {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    margin-bottom: 30px;
    overflow: hidden;
    border: 1px solid #f0f0f0;
}
.info-header {
    background: #2c5f2d;
    color: white;
    padding: 12px 20px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}
.info-body { padding: 20px; }
.info-body p { color: #555; font-size: 0.95rem; margin-bottom: 15px; }
.info-footer { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; border-top: 1px solid #eee; padding-top: 15px; }
.info-contact { display: flex; gap: 20px; }
.info-contact a { text-decoration: none; color: #2c5f2d; font-weight: 600; font-size: 0.9rem; transition: 0.3s; }
.info-contact a i { color: #25d366; margin-right: 5px; }

/* REVISI: Styling Filter Responsive (Horizontal Scroll) */
.filter-wrapper-inline {
    display: flex;
    align-items: center;
    background: #fff;
    padding: 10px 20px;
    border-radius: 12px;
    border: 1px solid #eee;
    box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    margin-bottom: 20px;
}
.filter-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 700;
    color: #2c5f2d;
    border-right: 2px solid #f0f0f0;
    padding-right: 20px;
    margin-right: 20px;
    white-space: nowrap;
}
.filter-buttons {
    display: flex;
    gap: 10px;
    overflow-x: auto; /* Aktifkan scroll samping di mobile */
    scrollbar-width: none; /* Sembunyikan scrollbar Firefox */
    -ms-overflow-style: none; 
    padding: 5px 0;
}
.filter-buttons::-webkit-scrollbar { display: none; } /* Sembunyikan scrollbar Chrome */

.btn-filter-item {
    padding: 8px 20px;
    background: #f8f9f8;
    color: #666;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.85rem;
    white-space: nowrap;
    border: 1px solid #ddd;
    transition: 0.3s;
    flex-shrink: 0; /* Mencegah tombol mengecil/gepeng */
}
.btn-filter-item.active {
    background: #2c5f2d;
    color: white;
    border-color: #2c5f2d;
}
.btn-filter-item:hover:not(.active) {
    background: #eef1ee;
    color: #2c5f2d;
}

/* Container Grid */
.property-grid-modern {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
    padding: 20px 0;
}

/* Card Style */
.property-card-elegant {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #f0f0f0;
}
.property-card-elegant:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.property-image-wrapper {
    position: relative;
    height: 220px;
}
.property-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.status-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 6px 15px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    color: #fff;
    background: #28a745;
}

.property-info-body { padding: 20px; }
.property-info-body h3 { font-size: 1.2rem; color: #2c5f2d; margin-bottom: 10px; font-weight: 700; }
.price-tag { color: #f39c12; font-size: 1.3rem; font-weight: 800; margin-bottom: 15px; }

.specs-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}
.spec-item { font-size: 0.85rem; color: #777; display: flex; align-items: center; gap: 8px; }
.spec-item i { color: #aaa; }

.location-info { font-size: 0.8rem; color: #888; margin-bottom: 20px; display: flex; align-items: center; gap: 5px; }

.btn-detail-full {
    display: block;
    width: 100%;
    padding: 12px;
    background: #2c5f2d;
    color: #fff;
    text-align: center;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 700;
    transition: 0.3s;
}
.btn-detail-full:hover { background: #1e411f; }

.view-all-container { text-align: center; margin-top: 50px; }
.btn-outline-green {
    padding: 12px 35px;
    border: 2px solid #2c5f2d;
    color: #2c5f2d;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 700;
    transition: 0.3s;
}
.btn-outline-green:hover { background: #2c5f2d; color: #fff; }

/* Responsive Breakpoints */
@media (max-width: 1024px) {
    .property-grid-modern { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) {
    /* REVISI: Biarkan filter tetap satu baris dengan scroll samping di mobile */
    .filter-wrapper-inline { padding: 10px 15px; }
    .filter-label { padding-right: 15px; margin-right: 15px; }
    .info-footer { flex-direction: column; align-items: flex-start; }
}
@media (max-width: 600px) {
    .property-grid-modern { grid-template-columns: 1fr; }
    .filter-label span { display: none; } /* Hanya tampilkan ikon di layar sangat kecil */
    .filter-label { border: none; }
}
</style>

<section class="hero">
    <div class="hero-slider">
        <div class="slide" style="background-image: url('img1.png.jpeg');"></div>
        <div class="slide" style="background-image: url('img2.png.jpeg');"></div>
        <div class="slide" style="background-image: url('img3.png.jpeg');"></div>
    </div>
    <div class="container">
        <div class="hero-content">
            <h1>Wujudkan Rumah Impian Anda Bersama Kami</h1>
            <p><?php echo COMPANY_TAGLINE; ?> - Properti perumahan berkualitas dengan desain modern dan arsitektur terbaik di Malang</p>
            <div class="hero-buttons">
                <a href="properti.php" class="btn">Lihat Properti</a>
                <a href="kontak.php" class="btn btn-secondary">Hubungi Kami</a>
            </div>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <div class="section-title">
            <h2>Mengapa Memilih Kami?</h2>
            <p>Keunggulan yang membedakan kami dari yang lain</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h3>Lokasi Strategis</h3>
                <p>Dekat dengan fasilitas umum seperti sekolah, rumah sakit, dan pusat perbelanjaan</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h3>Legalitas Lengkap</h3>
                <p>Semua properti dilengkapi dengan SHM, IMB, dan dokumen legal yang jelas</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-home"></i></div>
                <h3>Desain Modern</h3>
                <p>Arsitektur kontemporer dengan desain yang fungsional dan estetis</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                <h3>Kualitas Terjamin</h3>
                <p>Material berkualitas tinggi dan pengerjaan oleh tenaga ahli berpengalaman</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-hand-holding-usd"></i></div>
                <h3>Harga Kompetitif</h3>
                <p>Harga terjangkau dengan berbagai pilihan skema pembayaran yang fleksibel</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-users"></i></div>
                <h3>Pelayanan Terbaik</h3>
                <p>Tim profesional siap membantu Anda dari konsultasi hingga serah terima</p>
            </div>
        </div>
    </div>
</section>

<section class="properties-section" style="padding: 40px 0; background: #fdfdfd;">
    <div class="container">
        <div class="section-title" style="text-align: center; margin-bottom: 30px;">
            <h2 style="color: #2c5f2d; font-weight: 800; font-size: 2.2rem; margin-bottom: 5px;">Properti Unggulan</h2>
            <p style="color: #666; font-size: 1.1rem;">Pilihan terbaik untuk hunian keluarga Anda</p>
        </div>

        <div class="info-card-modern">
            <div class="info-header">
                <i class="fas fa-info-circle"></i> <span>Informasi</span>
            </div>
            <div class="info-body">
                <p>Cari properti impian Anda dengan berbagai pilihan tipe yang tersedia. Semua properti telah melalui proses verifikasi dan memiliki legalitas yang lengkap.</p>
                <div class="info-footer">
                    <strong>Butuh bantuan?</strong>
                    <div class="info-contact">
                        <a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>" target="_blank">
                            <i class="fab fa-whatsapp"></i> Hubungi via WhatsApp
                        </a>
                        <a href="tel:<?php echo COMPANY_PHONE; ?>">
                            <i class="fas fa-phone"></i> <?php echo COMPANY_PHONE; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="filter-wrapper-inline">
            <div class="filter-label">
                <i class="fas fa-filter"></i> <span>Filter:</span>
            </div>
            <div class="filter-buttons">
                <a href="index.php" class="btn-filter-item <?php echo !$filter_type ? 'active' : ''; ?>">
                   <i class="fas fa-th-large"></i> Semua
                </a>

                <?php if(mysqli_num_rows($result_types) > 0): ?>
                    <?php while($type = mysqli_fetch_assoc($result_types)): ?>
                        <?php 
                            $full_type_label = "Tipe " . $type['luas_bangunan'] . "/" . $type['luas_tanah']; 
                        ?>
                        <a href="index.php?type=<?php echo urlencode($type['tipe']); ?>" 
                           class="btn-filter-item <?php echo $filter_type == $type['tipe'] ? 'active' : ''; ?>">
                            <i class="fas fa-home"></i> <?php echo $full_type_label; ?>
                        </a>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="main-content">
        <div class="property-grid-modern">
            <?php if(mysqli_num_rows($result_featured) > 0): ?>
                <?php while($property = mysqli_fetch_assoc($result_featured)): ?>
                    <div class="property-card-elegant">
                        <div class="property-image-wrapper">
                            <img src="root/assets/images/<?php echo $property['image'] ? $property['image'] : 'img3.png.jpeg'; ?>" alt="<?php echo htmlspecialchars($property['nama_properti']); ?>">
                            <div class="badge-container">
                                <span class="status-badge">
                                    <?php echo ucfirst($property['status']); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="property-info-body">
                            <h3><?php echo htmlspecialchars($property['nama_properti']); ?></h3>
                            <div class="price-tag">
                                Rp <?php echo number_format($property['harga'], 0, ',', '.'); ?>
                            </div>
                            
                            <div class="specs-grid">
                                <div class="spec-item"><i class="fas fa-expand-arrows-alt"></i> <?php echo $property['luas_tanah']; ?>m²</div>
                                <div class="spec-item"><i class="fas fa-home"></i> <?php echo $property['luas_bangunan']; ?>m²</div>
                                <div class="spec-item"><i class="fas fa-bed"></i> <?php echo $property['kamar_tidur']; ?> KT</div>
                                <div class="spec-item"><i class="fas fa-bath"></i> <?php echo $property['kamar_mandi']; ?> KM</div>
                            </div>
                            
                            <div class="location-info">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo htmlspecialchars($property['alamat']); ?></span>
                            </div>
                            
                            <a href="detail.php?id=<?php echo $property['id']; ?>" class="btn-detail-full">Detail</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state" style="grid-column: 1/-1; text-align: center; padding: 50px;">
                    <i class="fas fa-home" style="font-size: 3rem; color: #ccc;"></i>
                    <p>Belum ada properti yang tersedia untuk tipe ini.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="view-all-container">
            <a href="properti.php" class="btn-outline-green">Lihat Semua Properti</a>
        </div>
    </div>
</div>

<section class="testimonials" style="padding: 60px 0; background: #fff;">
    <div class="container">
        <div class="section-title">
            <h2>Testimoni Pelanggan</h2>
            <p>Apa kata mereka tentang kami</p>
        </div>
        <div class="testimonial-slider" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            <?php if(mysqli_num_rows($result_testimonials) > 0): ?>
                <?php while($testimonial = mysqli_fetch_assoc($result_testimonials)): ?>
                    <div class="testimonial-card" style="padding: 20px; border: 1px solid #eee; border-radius: 12px;">
                        <div class="testimonial-header" style="display: flex; gap: 15px; margin-bottom: 15px;">
                            <div class="testimonial-avatar" style="width: 50px; height: 50px; background: #2c5f2d; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                <?php echo strtoupper(substr($testimonial['nama'], 0, 1)); ?>
                            </div>
                            <div class="testimonial-info">
                                <h4 style="margin: 0;"><?php echo htmlspecialchars($testimonial['nama']); ?></h4>
                                <p style="margin: 0; font-size: 0.8rem; color: #888;"><?php echo htmlspecialchars($testimonial['jabatan']); ?></p>
                            </div>
                        </div>
                        <div class="rating" style="color: #f39c12; margin-bottom: 10px;">
                            <?php for($i = 0; $i < $testimonial['rating']; $i++): ?>
                                <i class="fas fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <p style="font-style: italic; color: #555;">"<?php echo htmlspecialchars($testimonial['testimoni']); ?>"</p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center;">Belum ada testimoni.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="cta-section" style="padding: 60px 0; background: linear-gradient(rgba(44,95,45,0.9), rgba(44,95,45,0.9)), url('images/hero-bg.jpg') center/cover; color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.2rem; margin-bottom: 20px;">Siap Memiliki Rumah Impian?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 30px;">Hubungi kami sekarang dan dapatkan penawaran terbaik!</p>
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="kontak.php" class="btn" style="background: #fff; color: #2c5f2d; padding: 12px 30px; border-radius: 8px; font-weight: 700; text-decoration: none;">Booking Sekarang</a>
            <a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>" class="btn" style="background: #25d366; color: white; padding: 12px 30px; border-radius: 8px; font-weight: 700; text-decoration: none;" target="_blank">
                <i class="fab fa-whatsapp"></i> Chat WhatsApp
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>