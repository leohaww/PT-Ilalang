<?php
// Aktifkan laporan error
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'includes/db_connect.php';

if (!defined('COMPANY_WHATSAPP')) define('COMPANY_WHATSAPP', '628123456789'); 

$page_title = "Beranda";
$page_description = "PT Ilalang Arsitek - Properti perumahan berkualitas dengan desain modern di Malang";

// 1. Tentukan Tipe Tetap
$allowed_types = ['45/75', '60/90', '70/120'];

// 2. Logika Filter (Default kosong untuk "Semua Tipe")
$filter_type = isset($_GET['type']) ? mysqli_real_escape_string($conn, $_GET['type']) : '';

// 3. Ambil Properti Berdasarkan Filter
$query_featured = "SELECT p.*, pi.image_path 
                  FROM properties p 
                  LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_primary = 1 
                  WHERE p.status = 'tersedia'";

// Jika filter_type ada dan termasuk dalam tipe yang diizinkan
if ($filter_type && in_array($filter_type, $allowed_types)) {
    $query_featured .= " AND p.tipe = '$filter_type'";
}

$query_featured .= " ORDER BY p.created_at DESC LIMIT 6";
$result_featured = mysqli_query($conn, $query_featured);

// Sertakan Header
include __DIR__ . '/includes/header.php'; 
?>

<style>
    /* --- CSS SIDEBAR & HAMBURGER --- */
    .mobile-nav-toggle {
        display: none; position: fixed; top: 15px; right: 15px; z-index: 10001;
        background: #2c5f2d; color: white; border: none; width: 45px; height: 45px;
        border-radius: 50%; font-size: 18px; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    @media (max-width: 991px) {
        .mobile-nav-toggle { display: flex; align-items: center; justify-content: center; }
        #sidebarContainer, .col-md-2, nav.sidebar { 
            position: fixed !important; left: -280px !important; top: 0 !important;
            width: 280px !important; height: 100vh !important; background: #fff !important;
            z-index: 10000 !important; transition: 0.4s; display: block !important;
        }
        .sidebar-active { left: 0 !important; }
        .sidebar-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6); backdrop-filter: blur(3px); z-index: 9999;
        }
        .sidebar-overlay.active { display: block; }
    }

    /* --- CSS HERO SLIDER --- */
    .hero-section {
        position: relative; height: 85vh; overflow: hidden;
        display: flex; align-items: center; color: white;
    }
    .hero-slider { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1; }
    .hero-slider .carousel-inner, .hero-slider .carousel-item { height: 100%; }
    .hero-slider .carousel-item::after {
        content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5));
    }
    .hero-slider img { width: 100%; height: 100%; object-fit: cover; }
    .carousel-fade .carousel-item { opacity: 0; transition-property: opacity; transition-duration: 1.5s; }
    .carousel-fade .carousel-item.active { opacity: 1; }
    .hero-content-wrapper { position: relative; z-index: 10; width: 100%; }

    /* --- STYLE UNIT PROPERTI --- */
    .filter-pill {
        padding: 10px 25px; border-radius: 50px; border: 1px solid #dee2e6;
        text-decoration: none; color: #666; transition: 0.3s; display: inline-block; margin: 5px; background: white;
    }
    .filter-pill.active { background: #2c5f2d; color: white !important; border-color: #2c5f2d; }
    .property-card {
        border-radius: 20px; overflow: hidden; border: none;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05); transition: 0.4s; background: white;
    }
    .property-card:hover { transform: translateY(-10px); }
</style>

<button class="mobile-nav-toggle" id="hamburgerBtn" onclick="toggleMobileSidebar()"><i class="fas fa-bars"></i></button>
<div class="sidebar-overlay" id="sideOverlay" onclick="toggleMobileSidebar()"></div>

<section class="hero-section">
    <div id="heroCarouselAuto" class="carousel slide carousel-fade hero-slider" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active"><img src="img1.png.jpeg" alt="Slide 1"></div>
            <div class="carousel-item"><img src="img2.png.jpeg" alt="Slide 2"></div>
            <div class="carousel-item"><img src="img3.png.jpeg" alt="Slide 3"></div>
        </div>
    </div>
    <div class="hero-content-wrapper">
        <div class="container text-center text-md-start">
            <div class="col-lg-7">
                <h1 class="display-3 fw-bold mb-3">Hunian Modern, <br>Investasi Masa Depan.</h1>
                <p class="lead mb-4 opacity-75">Membangun harmoni antara arsitektur kontemporer dan kenyamanan keluarga di Malang.</p>
                <a href="#properti" class="btn btn-lg px-5 py-3 shadow" style="background: #2c5f2d; color: white; border-radius: 50px; font-weight: 600;">Lihat Unit Tersedia</a>
            </div>
        </div>
    </div>
</section>

<section id="properti" class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #2c5f2d;">Pilihan Properti</h2>
            <div class="mt-4">
                <a href="index.php#properti" class="filter-pill <?php echo !$filter_type ? 'active' : ''; ?>">
                   Semua Tipe
                </a>
                
                <?php foreach($allowed_types as $type): ?>
                    <a href="index.php?type=<?php echo urlencode($type); ?>#properti" 
                       class="filter-pill <?php echo $filter_type == $type ? 'active' : ''; ?>">
                       Tipe <?php echo htmlspecialchars($type); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row g-4">
            <?php if(mysqli_num_rows($result_featured) > 0): ?>
                <?php while($prop = mysqli_fetch_assoc($result_featured)): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card property-card h-100">
                        <div style="height: 240px; position: relative;">
                            <img src="assets/images/<?php echo !empty($prop['image_path']) ? $prop['image_path'] : 'default.jpg'; ?>" class="w-100 h-100" style="object-fit: cover;">
                            <span class="badge position-absolute top-0 start-0 m-3 bg-success rounded-pill">Unit Pilihan</span>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($prop['nama_properti']); ?></h5>
                            <p class="text-muted small mb-3"><i class="fas fa-map-marker-alt me-1"></i> <?php echo htmlspecialchars($prop['alamat']); ?></p>
                            <div class="fw-bold text-success mb-3" style="font-size: 1.2rem;">Rp <?php echo number_format($prop['harga'], 0, ',', '.'); ?></div>
                            <a href="detail_properti.php?id=<?php echo $prop['id']; ?>" class="btn w-100 py-2" style="background: #2c5f2d; color: white; border-radius: 10px;">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Maaf, saat ini tidak ada unit tersedia untuk tipe ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
    // SCRIPT AUTO SLIDE
    document.addEventListener('DOMContentLoaded', function() {
        var myCarouselElement = document.querySelector('#heroCarouselAuto');
        if (typeof bootstrap !== 'undefined' && myCarouselElement) {
            var carousel = new bootstrap.Carousel(myCarouselElement, {
                interval: 3000,
                ride: 'carousel',
                pause: false,
                wrap: true
            });
            carousel.cycle();
        }
    });

    // FUNGSI SIDEBAR
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('sidebarContainer') || document.querySelector('.col-md-2') || document.querySelector('nav.sidebar');
        const overlay = document.getElementById('sideOverlay');
        const btn = document.getElementById('hamburgerBtn');
        if(sidebar && overlay) {
            sidebar.classList.toggle('sidebar-active');
            overlay.classList.toggle('active');
            const icon = btn.querySelector('i');
            if(icon) icon.className = sidebar.classList.contains('sidebar-active') ? 'fas fa-times' : 'fas fa-bars';
        }
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>