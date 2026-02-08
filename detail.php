<?php
include 'includes/header.php';

// Ambil ID dari URL dengan keamanan extra
$property_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($property_id == 0) {
    echo "<script>window.location.href='properti.php';</script>";
    exit;
}

// 1. Ambil detail properti menggunakan Prepared Statements (Rekomendasi Keamanan)
$query = "SELECT * FROM properties WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $property_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(!$result || mysqli_num_rows($result) == 0) {
    echo "<script>window.location.href='properti.php';</script>";
    exit;
}
$property = mysqli_fetch_assoc($result);

// 2. Ambil gambar properti
$query_images = "SELECT * FROM property_images WHERE property_id = $property_id ORDER BY is_primary DESC";
$result_images = mysqli_query($conn, $query_images);

$images = [];
if(mysqli_num_rows($result_images) > 0) {
    while($img = mysqli_fetch_assoc($result_images)) {
        $filename = $img['image_path'];
        // Sesuaikan path root jika berbeda di server
        $path = "root/assets/images/" . $filename;
        if (!file_exists($path)) { $path = "assets/img/placeholder-house.jpg"; }
        $images[] = $path;
    }
} else {
    $images[] = "assets/img/placeholder-house.jpg";
}

// 3. Ambil fasilitas
$query_facilities = "SELECT f.* FROM facilities f 
                     INNER JOIN property_facilities pf ON f.id = pf.facility_id 
                     WHERE pf.property_id = $property_id";
$result_facilities = mysqli_query($conn, $query_facilities);
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --primary: #2c5f2d;
        --secondary: #27ae60;
        --accent: #f39c12;
        --bg-body: #f4f7f4;
        --text-main: #2d3436;
        --text-light: #636e72;
        --white: #ffffff;
        --radius: 20px;
        --shadow: 0 15px 35px rgba(44, 95, 45, 0.08);
    }

    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); color: var(--text-main); }

    .property-detail { padding: 50px 0; }

    /* Breadcrumb Elegan */
    .custom-breadcrumb { display: flex; align-items: center; gap: 10px; margin-bottom: 30px; font-size: 0.9rem; }
    .custom-breadcrumb a { color: var(--text-light); text-decoration: none; transition: 0.3s; }
    .custom-breadcrumb a:hover { color: var(--primary); }
    .breadcrumb-sep { color: #ccc; }
    .breadcrumb-active { color: var(--primary); font-weight: 700; }

    /* Gallery Section */
    .gallery-card { background: var(--white); border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); }
    .main-view { position: relative; width: 100%; height: 550px; background: #eee; }
    .main-view img { width: 100%; height: 100%; object-fit: cover; transition: 0.4s ease; }
    
    .status-pill { position: absolute; top: 25px; left: 25px; padding: 8px 20px; border-radius: 50px; color: white; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
    .pill-tersedia { background: var(--secondary); }
    .pill-booking { background: var(--accent); }
    .pill-terjual { background: #e74c3c; }

    .thumb-nav { display: flex; gap: 12px; padding: 20px; overflow-x: auto; scroll-behavior: smooth; }
    .thumb-nav::-webkit-scrollbar { height: 4px; }
    .thumb-nav::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
    .thumb-item { width: 110px; height: 75px; flex-shrink: 0; border-radius: 12px; cursor: pointer; border: 3px solid transparent; transition: 0.3s; object-fit: cover; }
    .thumb-item.active { border-color: var(--primary); transform: translateY(-5px); }

    /* Sidebar Content */
    .sidebar-sticky { position: sticky; top: 100px; }
    .booking-card { background: var(--white); border-radius: 30px; padding: 35px; box-shadow: var(--shadow); border: 1px solid rgba(0,0,0,0.03); }
    
    .label-tiny { color: var(--text-light); font-size: 0.7rem; font-weight: 800; letter-spacing: 1.5px; margin-bottom: 8px; }
    .price-wrapper { margin-bottom: 25px; }
    .price-wrapper .currency { font-size: 1.5rem; color: var(--primary); font-weight: 800; vertical-align: top; margin-right: 4px; }
    .price-wrapper .amount { font-size: 3rem; color: var(--primary); font-weight: 800; line-height: 1; letter-spacing: -2px; }

    .spec-box { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin: 25px 0; padding: 20px 0; border-top: 1px solid #f1f1f1; border-bottom: 1px solid #f1f1f1; }
    .spec-item { display: flex; align-items: center; gap: 10px; font-weight: 700; color: var(--text-main); }
    .spec-item i { color: var(--text-light); font-size: 1.1rem; }

    .btn-contact { background: var(--secondary); color: white; display: flex; align-items: center; justify-content: center; gap: 12px; padding: 18px; border-radius: 18px; text-decoration: none; font-weight: 700; transition: 0.3s; margin-top: 10px; }
    .btn-contact:hover { background: #219150; transform: scale(1.02); color: white; box-shadow: 0 10px 20px rgba(39, 174, 96, 0.2); }

    /* Info Content */
    .info-card { background: var(--white); border-radius: var(--radius); padding: 40px; margin-top: 30px; box-shadow: var(--shadow); }
    .nav-tabs-custom { display: flex; gap: 30px; border-bottom: 2px solid #f1f1f1; margin-bottom: 30px; }
    .tab-link { padding-bottom: 15px; cursor: pointer; font-weight: 700; color: #b2bec3; position: relative; transition: 0.3s; font-size: 0.95rem; }
    .tab-link.active { color: var(--primary); }
    .tab-link.active::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 100%; height: 3px; background: var(--primary); border-radius: 10px; }

    .interior-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-top: 25px; }
    .interior-img { width: 100%; height: 120px; object-fit: cover; border-radius: 15px; cursor: zoom-in; }

    /* Responsive */
    @media (max-width: 991px) {
        .main-view { height: 350px; }
        .price-wrapper .amount { font-size: 2.2rem; }
        .sidebar-sticky { position: relative; top: 0; margin-bottom: 30px; }
        .order-mobile-1 { order: 1; }
        .order-mobile-2 { order: 2; }
    }
</style>

<section class="property-detail">
    <div class="container">
        <div class="custom-breadcrumb">
            <a href="index.php">Beranda</a>
            <span class="breadcrumb-sep"><i class="fas fa-chevron-right fa-xs"></i></span>
            <a href="properti.php">Unit Properti</a>
            <span class="breadcrumb-sep"><i class="fas fa-chevron-right fa-xs"></i></span>
            <span class="breadcrumb-active"><?= htmlspecialchars($property['nama_properti']); ?></span>
        </div>

        <div class="row g-4">
            <div class="col-lg-8 order-mobile-2">
                <div class="gallery-card">
                    <div class="main-view">
                        <span class="status-pill pill-<?= strtolower($property['status']); ?>">
                            <?= $property['status']; ?>
                        </span>
                        <img src="<?= $images[0]; ?>" id="viewMaster" alt="Property">
                    </div>
                    <?php if(count($images) > 1): ?>
                    <div class="thumb-nav">
                        <?php foreach($images as $i => $url): ?>
                            <img src="<?= $url; ?>" 
                                 class="thumb-item <?= $i==0?'active':'' ?>" 
                                 onclick="switchPhoto(this, '<?= $url; ?>')">
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="info-card">
                    <div class="nav-tabs-custom">
                        <div class="tab-link active" onclick="showTab(event, 'tab-desk')">DESKRIPSI</div>
                        <div class="tab-link" onclick="showTab(event, 'tab-fas')">FASILITAS</div>
                    </div>

                    <div id="tab-desk" class="content-panel">
                        <h4 class="fw-bold mb-3">Hunian Modern di <?= $property['tipe']; ?></h4>
                        <p class="text-muted mb-4" style="line-height: 1.8;">
                            <i class="fas fa-map-marker-alt text-danger me-2"></i> <?= htmlspecialchars($property['alamat']); ?>
                        </p>
                        <div class="description-text text-muted" style="line-height: 1.8;">
                            <?= isset($property['deskripsi']) ? nl2br(htmlspecialchars($property['deskripsi'])) : "Temukan kenyamanan terbaik dalam hunian eksklusif kami yang dirancang khusus untuk gaya hidup modern keluarga Anda."; ?>
                        </div>

                        <h5 class="fw-bold mt-5 mb-3">Galeri Ruangan</h5>
                        <div class="interior-grid">
                            <?php foreach(array_slice($images, 0, 4) as $img_preview): ?>
                                <img src="<?= $img_preview; ?>" class="interior-img" alt="Interior">
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div id="tab-fas" class="content-panel" style="display:none;">
                        <h5 class="fw-bold mb-4">Keunggulan Unit</h5>
                        <div class="row g-3">
                            <?php if(mysqli_num_rows($result_facilities) > 0): ?>
                                <?php while($f = mysqli_fetch_assoc($result_facilities)): ?>
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-4 d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                                            <i class="fas <?= $f['icon']; ?> text-success"></i>
                                        </div>
                                        <span class="fw-bold"><?= $f['nama_fasilitas']; ?></span>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="col-12 text-muted">Fasilitas standar premium (PLN & PDAM).</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 order-mobile-1">
                <div class="sidebar-sticky">
                    <div class="booking-card">
                        <div class="label-tiny">HARGA MULAI DARI</div>
                        <div class="price-wrapper">
                            <span class="currency">Rp</span>
                            <span class="amount"><?= number_format($property['harga'], 0, ',', '.'); ?></span>
                        </div>

                        <div class="spec-box">
                            <div class="spec-item"><i class="fas fa-ruler-combined"></i> <?= $property['luas_tanah']; ?> m²</div>
                            <div class="spec-item"><i class="fas fa-home"></i> Tipe <?= $property['tipe']; ?></div>
                            <div class="spec-item"><i class="fas fa-bed"></i> <?= $property['kamar_tidur']; ?> Kamar</div>
                            <div class="spec-item"><i class="fas fa-bath"></i> <?= $property['kamar_mandi']; ?> Mandi</div>
                        </div>

                        <a href="https://wa.me/628123456789?text=Halo, saya tertarik dengan <?= urlencode($property['nama_properti']); ?>" 
                           target="_blank" class="btn-contact">
                            <i class="fab fa-whatsapp fa-lg"></i>
                            Klaim Unit Sekarang
                        </a>

                        <div class="text-center mt-4">
                            <small class="text-muted fw-bold">
                                <i class="fas fa-check-circle text-success me-1"></i> Developer Terverifikasi
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function switchPhoto(el, source) {
    const master = document.getElementById('viewMaster');
    master.style.opacity = '0';
    setTimeout(() => {
        master.src = source;
        master.style.opacity = '1';
    }, 200);

    document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}

function showTab(e, name) {
    document.querySelectorAll('.content-panel').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.tab-link').forEach(l => l.classList.remove('active'));
    
    document.getElementById(name).style.display = 'block';
    e.currentTarget.classList.add('active');
}
</script>

<?php include 'includes/footer.php'; ?>