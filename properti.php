<?php
$page_title = "Daftar Properti";
$page_description = "Jelajahi berbagai pilihan properti perumahan berkualitas dari PT Ilalang Arsitek";
include 'includes/header.php';

// Filter data
$filter_tipe = isset($_GET['tipe']) ? $_GET['tipe'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$filter_harga_min = isset($_GET['harga_min']) ? $_GET['harga_min'] : '';
$filter_harga_max = isset($_GET['harga_max']) ? $_GET['harga_max'] : '';

// Query Utama
$query = "SELECT p.*, pi.image_path as image
          FROM properties p
          LEFT JOIN property_images pi ON pi.property_id = p.id AND pi.is_primary = 1
          WHERE 1=1";

if($filter_tipe) { $query .= " AND p.tipe = '" . mysqli_real_escape_string($conn, $filter_tipe) . "'"; }
if($filter_status) { $query .= " AND p.status = '" . mysqli_real_escape_string($conn, $filter_status) . "'"; }
if($filter_harga_min) { $query .= " AND p.harga >= " . intval($filter_harga_min); }
if($filter_harga_max) { $query .= " AND p.harga <= " . intval($filter_harga_max); }

$query .= " ORDER BY p.featured DESC, p.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<style>
    :root {
        --primary-color: #2c5f2d;
        --secondary-color: #97bc62;
        --accent-color: #f39c12;
        --text-dark: #2c3e50;
        --text-light: #7f8c8d;
        --bg-light: #f8f9fa;
        --shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    body { background-color: var(--bg-light); color: var(--text-dark); }

    /* Hero Section */
    .hero-mini {
        background: linear-gradient(rgba(44, 95, 45, 0.85), rgba(44, 95, 45, 0.95)), url('img/hero-bg.jpg');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 100px 0 140px;
        text-align: center;
    }
    .hero-mini h1 { font-size: 3rem; font-weight: 800; margin-bottom: 15px; letter-spacing: -1px; }

    /* Filter Section */
    .filter-container { margin-top: -80px; margin-bottom: 50px; }
    
    .type-navigation {
        display: flex;
        gap: 12px;
        background: white;
        padding: 15px;
        border-radius: 15px 15px 0 0;
        overflow-x: auto;
        border-bottom: 1px solid #eee;
        scrollbar-width: none;
    }
    .type-navigation::-webkit-scrollbar { display: none; }

    .nav-type-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: #f1f3f5;
        border-radius: 10px;
        text-decoration: none;
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.9rem;
        white-space: nowrap;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    .nav-type-btn.active {
        background: var(--primary-color);
        color: white;
    }
    .nav-type-btn:hover:not(.active) { background: #e9ecef; }

    .advanced-filter {
        background: white;
        padding: 25px;
        border-radius: 0 0 15px 15px;
        box-shadow: var(--shadow);
    }
    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: 700;
        color: var(--text-light);
        margin-bottom: 8px;
    }
    .filter-group select, .filter-group input {
        width: 100%;
        padding: 12px 15px;
        border: 1.5px solid #eee;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: 0.3s;
    }
    .filter-group select:focus, .filter-group input:focus {
        border-color: var(--primary-color);
        outline: none;
        background: #fff;
    }

    /* Layout */
    .content-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 40px;
        margin-bottom: 80px;
    }

    /* Property Cards */
    .property-grid-v2 {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
    }
    .card-elegant {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.04);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: 1px solid rgba(0,0,0,0.05);
    }
    .card-elegant:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }
    .card-image { position: relative; height: 230px; overflow: hidden; }
    .card-image img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
    .card-elegant:hover .card-image img { transform: scale(1.1); }

    .badge-status {
        position: absolute;
        top: 15px;
        left: 15px;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        color: white;
        backdrop-filter: blur(4px);
    }
    .badge-status.tersedia { background: rgba(39, 174, 96, 0.9); }
    .badge-status.booking { background: rgba(243, 156, 18, 0.9); }
    .badge-status.terjual { background: rgba(231, 76, 60, 0.9); }

    .card-info { padding: 25px; }
    .card-info h3 { font-size: 1.25rem; font-weight: 700; margin-bottom: 8px; color: var(--text-dark); }
    .card-price { color: var(--primary-color); font-size: 1.4rem; font-weight: 800; margin-bottom: 15px; }
    
    .card-specs {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        padding-top: 15px;
        border-top: 1px solid #f0f0f0;
        margin-bottom: 20px;
    }
    .spec-item { display: flex; flex-direction: column; align-items: center; gap: 4px; font-size: 0.8rem; color: var(--text-light); }
    .spec-item i { color: var(--primary-color); font-size: 1rem; }

    .btn-card-detail {
        display: block;
        text-align: center;
        background: var(--primary-color);
        color: white;
        padding: 14px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        transition: 0.3s;
    }
    .btn-card-detail:hover { background: #1e421e; box-shadow: 0 5px 15px rgba(44, 95, 45, 0.3); }

    /* Sidebar */
    .property-sidebar { position: sticky; top: 100px; height: fit-content; }
    .widget-contact {
        background: linear-gradient(135deg, var(--primary-color), #3d7a3e);
        padding: 30px;
        border-radius: 20px;
        color: white;
        text-align: center;
    }
    .widget-contact h4 { font-size: 1.5rem; font-weight: 700; margin-bottom: 15px; }
    .widget-contact p { font-size: 0.9rem; opacity: 0.9; margin-bottom: 25px; line-height: 1.6; }
    .btn-wa {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: white;
        color: var(--primary-color);
        padding: 15px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        transition: 0.3s;
    }
    .btn-wa:hover { transform: scale(1.03); background: #f8f9fa; }

    /* Responsive */
    @media (max-width: 992px) {
        .content-layout { grid-template-columns: 1fr; }
        .property-sidebar { position: static; }
        .hero-mini h1 { font-size: 2.2rem; }
    }
    
    @media (max-width: 576px) {
        .filter-grid { grid-template-columns: 1fr; }
        .hero-mini { padding: 60px 0 100px; }
        .property-grid-v2 { grid-template-columns: 1fr; }
    }
</style>

<section class="hero-mini">
    <div class="container">
        <h1>Katalog Properti</h1>
        <p>Wujudkan hunian impian dengan kualitas arsitektur terbaik bersama PT Ilalang Arsitek</p>
    </div>
</section>

<section class="properties-main">
    <div class="container">
        <div class="filter-container">
            <div class="type-navigation">
                <a href="?tipe=&status=<?= $filter_status ?>" class="nav-type-btn <?= $filter_tipe == '' ? 'active' : '' ?>">
                    <i class="fas fa-th-large"></i> Semua
                </a>
                <a href="?tipe=45&status=<?= $filter_status ?>" class="nav-type-btn <?= $filter_tipe == '45' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Type 45/75
                </a>
                <a href="?tipe=60&status=<?= $filter_status ?>" class="nav-type-btn <?= $filter_tipe == '60' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Type 60/90
                </a>
                <a href="?tipe=70&status=<?= $filter_status ?>" class="nav-type-btn <?= $filter_tipe == '70' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Type 70/120
                </a>
            </div>
            
            <div class="advanced-filter">
                <form method="GET" action="" class="filter-form-modern">
                    <input type="hidden" name="tipe" value="<?= $filter_tipe ?>">
                    <div class="filter-grid">
                        <div class="filter-group">
                            <label>Status Hunian</label>
                            <select name="status">
                                <option value="">Pilih Status</option>
                                <option value="tersedia" <?= $filter_status == 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                                <option value="booking" <?= $filter_status == 'booking' ? 'selected' : ''; ?>>Booking</option>
                                <option value="terjual" <?= $filter_status == 'terjual' ? 'selected' : ''; ?>>Terjual</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Harga Minimum (Juta)</label>
                            <input type="number" name="harga_min" placeholder="Misal: 400" value="<?= $filter_harga_min; ?>">
                        </div>
                        <div class="filter-group">
                            <label>Harga Maksimum (Juta)</label>
                            <input type="number" name="harga_max" placeholder="Misal: 900" value="<?= $filter_harga_max; ?>">
                        </div>
                        <div class="filter-actions" style="display: flex; gap: 10px;">
                            <button type="submit" class="btn-search" style="flex: 2; height: 48px; border: none; border-radius: 10px; background: var(--primary-color); color: white; font-weight: 700; cursor: pointer;">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="properti.php" class="btn-reset" style="flex: 1; height: 48px; display: flex; align-items: center; justify-content: center; background: #eee; border-radius: 10px; color: #666; text-decoration: none;">
                                <i class="fas fa-sync-alt"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="content-layout">
            <div class="property-grid-v2">
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($property = mysqli_fetch_assoc($result)): ?>
                        <div class="card-elegant">
                            <div class="card-image">
                                <img src="<?= $property['image'] ? 'root/assets/images/'.$property['image'] : 'img2.png.jpeg'; ?>" alt="Properti">
                                <div class="badge-status <?= $property['status']; ?>">
                                    <?= ucfirst($property['status']); ?>
                                </div>
                            </div>
                            <div class="card-info">
                                <h3><?= htmlspecialchars($property['nama_properti']); ?></h3>
                                <div class="card-price">Rp <?= number_format($property['harga'], 0, ',', '.'); ?></div>
                                
                                <div class="card-specs">
                                    <div class="spec-item">
                                        <i class="fas fa-expand"></i>
                                        <span><?= $property['luas_tanah']; ?> m²</span>
                                    </div>
                                    <div class="spec-item">
                                        <i class="fas fa-bed"></i>
                                        <span><?= $property['kamar_tidur']; ?> KT</span>
                                    </div>
                                    <div class="spec-item">
                                        <i class="fas fa-bath"></i>
                                        <span><?= $property['kamar_mandi']; ?> KM</span>
                                    </div>
                                </div>
                                
                                <a href="detail.php?id=<?= $property['id']; ?>" class="btn-card-detail">Lihat Unit</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-results" style="grid-column: 1/-1; text-align: center; padding: 100px 20px; background: white; border-radius: 20px;">
                        <img src="img/no-result.svg" alt="" style="width: 150px; opacity: 0.3; margin-bottom: 20px;">
                        <h4 style="color: var(--text-light);">Properti tidak ditemukan</h4>
                        <p style="color: var(--text-light);">Coba sesuaikan filter pencarian Anda</p>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="property-sidebar">
                <div class="widget-contact">
                    <div style="font-size: 3rem; margin-bottom: 10px;"><i class="fab fa-whatsapp"></i></div>
                    <h4>Butuh Bantuan?</h4>
                    <p>Konsultasikan hunian impian Anda dengan tim ahli kami secara gratis dan mudah.</p>
                    <a href="https://wa.me/<?= COMPANY_WHATSAPP; ?>" class="btn-wa">
                        Hubungi WhatsApp
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>