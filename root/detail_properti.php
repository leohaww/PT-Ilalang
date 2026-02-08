<?php
// Aktifkan laporan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'includes/db_connect.php';

// 1. Ambil ID Properti dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// 2. Query Detail Properti
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$prop = $result->fetch_assoc();

if (!$prop) {
    echo "<div style='text-align:center; margin-top:100px; font-family: sans-serif;'>
            <h2 style='color: #2c5f2d;'>Properti tidak ditemukan!</h2>
            <a href='index.php'>Kembali ke Beranda</a>
          </div>";
    exit;
}

// 3. Ambil Galeri (Foto Utama + Foto Interior dari tabel property_images)
// Diurutkan berdasarkan is_primary DESC agar foto utama muncul pertama kali
$stmt_img = $conn->prepare("SELECT * FROM property_images WHERE property_id = ? ORDER BY is_primary DESC, id ASC");
$stmt_img->bind_param("i", $id);
$stmt_img->execute();
$result_img = $stmt_img->get_result();
$images = [];
while ($row = $result_img->fetch_assoc()) {
    $images[] = $row;
}
$count_img = count($images);

$page_title = "Detail - " . $prop['nama_properti'];
include __DIR__ . '/includes/header.php'; 
?>

<style>
    .detail-hero {
        height: 65vh;
        background: #f8f9fa;
        overflow: hidden;
        border-radius: 20px;
        position: relative;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .main-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: opacity 0.3s ease;
    }
    /* Bagian Galeri Interior */
    .interior-gallery-title {
        font-weight: 700;
        color: #1a3a1b;
        margin-top: 30px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }
    .thumb-wrapper {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding: 10px 5px;
        scrollbar-width: thin;
    }
    .thumb-img {
        width: 140px; 
        height: 90px;
        object-fit: cover;
        cursor: pointer;
        border-radius: 12px;
        border: 3px solid transparent;
        transition: all 0.3s ease;
        flex: 0 0 auto;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
    .thumb-img:hover { transform: translateY(-5px); }
    .thumb-img.active { 
        border-color: #2c5f2d; 
        box-shadow: 0 5px 15px rgba(44, 95, 45, 0.2);
    }
    .feature-box {
        background: #ffffff;
        padding: 20px;
        border-radius: 15px;
        text-align: center;
        border: 1px solid #edf2ed;
        transition: 0.3s;
    }
    .price-tag { font-size: 2rem; font-weight: 850; color: #2c5f2d; letter-spacing: -1px; }
    
    @media (max-width: 768px) {
        .detail-hero { height: 40vh; }
        .thumb-img { width: 100px; height: 70px; }
    }
</style>

<div class="container py-5 mt-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <h1 class="fw-bold mb-2" style="color: #1a3a1b;"><?php echo htmlspecialchars($prop['nama_properti']); ?></h1>
            <p class="text-muted mb-4 fs-5"><i class="fas fa-map-marker-alt text-danger me-2"></i><?php echo htmlspecialchars($prop['alamat']); ?></p>

            <div class="detail-hero mb-3">
                <?php 
                $main_photo = 'assets/images/default.jpg';
                if ($count_img > 0) {
                    $main_photo = 'assets/images/' . $images[0]['image_path'];
                }
                ?>
                <img src="<?php echo $main_photo; ?>" id="mainDisplay" class="main-img" alt="Foto Properti">
            </div>

            <?php if ($count_img > 1): ?>
            <h5 class="interior-gallery-title">
                <i class="fas fa-images me-2 text-success"></i> Galeri Interior & Detail
            </h5>
            <div class="thumb-wrapper mb-5">
                <?php foreach($images as $index => $img): ?>
                <div class="position-relative">
                    <img src="assets/images/<?php echo htmlspecialchars($img['image_path']); ?>" 
                         class="thumb-img <?php echo $index === 0 ? 'active' : ''; ?>" 
                         onclick="changeImage(this)"
                         alt="Interior <?php echo $index; ?>">
                    
                    <?php if($img['is_primary'] == 1): ?>
                        <span class="badge bg-success position-absolute bottom-0 start-50 translate-middle-x mb-2" style="font-size: 10px;">Utama</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <h4 class="fw-bold mb-4 border-start border-4 border-success ps-3">Spesifikasi Unit</h4>
            <div class="row g-3 mb-5">
                <div class="col-6 col-md-3">
                    <div class="feature-box">
                        <i class="fas fa-expand-arrows-alt mb-2 text-success"></i>
                        <p class="mb-0 small text-muted">Luas Tanah</p>
                        <h6 class="fw-bold mb-0"><?php echo $prop['luas_tanah']; ?> m²</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="feature-box">
                        <i class="fas fa-home mb-2 text-success"></i>
                        <p class="mb-0 small text-muted">Bangunan</p>
                        <h6 class="fw-bold mb-0"><?php echo $prop['luas_bangunan']; ?> m²</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="feature-box">
                        <i class="fas fa-bed mb-2 text-success"></i>
                        <p class="mb-0 small text-muted">K. Tidur</p>
                        <h6 class="fw-bold mb-0"><?php echo $prop['kamar_tidur']; ?> KT</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="feature-box">
                        <i class="fas fa-bath mb-2 text-success"></i>
                        <p class="mb-0 small text-muted">K. Mandi</p>
                        <h6 class="fw-bold mb-0"><?php echo $prop['kamar_mandi']; ?> KM</h6>
                    </div>
                </div>
            </div>

            <h4 class="fw-bold mb-3">Deskripsi Lengkap</h4>
            <div class="text-muted" style="line-height: 1.8; text-align: justify; white-space: pre-line;">
                <?php echo htmlspecialchars($prop['deskripsi']); ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-lg rounded-4 p-4 sticky-sidebar" style="top: 100px;">
                <p class="text-muted mb-1 small fw-bold text-uppercase">Harga Mulai Dari</p>
                <div class="price-tag mb-4">Rp <?php echo number_format($prop['harga'], 0, ',', '.'); ?></div>
                
                <div class="d-grid gap-3">
                    <?php 
                    $wa_number = "628123456789"; // Sesuaikan dengan nomor marketing Anda
                    $wa_message = urlencode("Halo Ilalang Arsitek, saya tertarik dengan '" . $prop['nama_properti'] . "'. Bisa minta informasi lebih lanjut?");
                    ?>
                    <a href="https://wa.me/<?php echo $wa_number; ?>?text=<?php echo $wa_message; ?>" 
                       target="_blank"
                       class="btn btn-lg py-3 fw-bold text-white shadow-sm" 
                       style="background: #25d366; border-radius: 12px; border:none;">
                        <i class="fab fa-whatsapp me-2"></i>Hubungi Marketing
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function changeImage(element) {
        const main = document.getElementById('mainDisplay');
        
        // Efek transisi halus
        main.style.opacity = '0';
        
        setTimeout(() => {
            main.src = element.src;
            main.style.opacity = '1';
        }, 200);
        
        // Update class active pada thumbnail
        const thumbs = document.querySelectorAll('.thumb-img');
        thumbs.forEach(t => t.classList.remove('active'));
        element.classList.add('active');
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>