<?php
require_once 'includes/config.php';

// Build query with filters
$where = ["1=1"];
$params = [];

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $where[] = "c.slug = ?";
    $params[] = clean_input($_GET['category']);
}

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $where[] = "p.status = ?";
    $params[] = clean_input($_GET['status']);
}

if (isset($_GET['min_price']) && !empty($_GET['min_price'])) {
    $where[] = "p.harga >= ?";
    $params[] = (int)$_GET['min_price'];
}

if (isset($_GET['max_price']) && !empty($_GET['max_price'])) {
    $where[] = "p.harga <= ?";
    $params[] = (int)$_GET['max_price'];
}

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $where[] = "(p.nama_properti LIKE ? OR p.alamat LIKE ?)";
    $search = '%' . clean_input($_GET['search']) . '%';
    $params[] = $search;
    $params[] = $search;
}

$where_clause = implode(' AND ', $where);

$query = "SELECT p.*, c.name as category_name, c.slug as category_slug, pi.image_path as primary_image
          FROM properties p
          LEFT JOIN categories c ON p.category_id = c.id
          LEFT JOIN property_images pi ON pi.property_id = p.id AND pi.is_primary = 1
          WHERE $where_clause
          ORDER BY p.created_at DESC";

$result = $conn->query($query);

// Tambahan: Menghitung jumlah total properti yang ditemukan
$total_found = $result ? $result->num_rows : 0;

// Get categories for filter
$categories = $conn->query("SELECT * FROM categories ORDER BY name");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Properti - <?php echo get_setting('site_name'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Menampilkan <?php echo $total_found; ?> Properti</h2>
                <p>Temukan rumah impian Anda dari berbagai pilihan yang tersedia</p>
            </div>

            <div class="filter-section">
                <form method="GET" id="filterForm">
                    <div class="filter-grid">
                        <div class="filter-group">
                            <label>Cari Properti</label>
                            <input type="text" name="search" placeholder="Cari berdasarkan nama atau lokasi..." 
                                   value="<?php echo $_GET['search'] ?? ''; ?>">
                        </div>
                        
                        <div class="filter-group">
                            <label>Kategori</label>
                            <select name="category">
                                <option value="">Semua Kategori</option>
                                <?php while($cat = $categories->fetch_assoc()): ?>
                                    <option value="<?php echo $cat['slug']; ?>" 
                                            <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['slug']) ? 'selected' : ''; ?>>
                                        <?php echo $cat['name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="">Semua Status</option>
                                <option value="tersedia" <?php echo (isset($_GET['status']) && $_GET['status'] == 'tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                                <option value="booking" <?php echo (isset($_GET['status']) && $_GET['status'] == 'booking') ? 'selected' : ''; ?>>Booking</option>
                                <option value="terjual" <?php echo (isset($_GET['status']) && $_GET['status'] == 'terjual') ? 'selected' : ''; ?>>Terjual</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label>Harga Min</label>
                            <input type="number" name="min_price" placeholder="Rp 0" 
                                   value="<?php echo $_GET['min_price'] ?? ''; ?>">
                        </div>
                        
                        <div class="filter-group">
                            <label>Harga Max</label>
                            <input type="number" name="max_price" placeholder="Tidak terbatas" 
                                   value="<?php echo $_GET['max_price'] ?? ''; ?>">
                        </div>
                        
                        <div class="filter-group" style="display: flex; align-items: flex-end; gap: 0.5rem;">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="properties.php" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="property-grid">
                <?php if ($total_found > 0): ?>
                    <?php while($property = $result->fetch_assoc()): ?>
                        <div class="property-card" onclick="window.location.href='property-detail.php?id=<?php echo $property['id']; ?>'">
                            <div class="property-image">
                                <img src="img.png"
                                     alt="<?php echo htmlspecialchars($property['nama_properti']); ?>">
                                <span class="property-status status-<?php echo $property['status']; ?>">
                                    <?php echo ucfirst($property['status']); ?>
                                </span>
                            </div>
                            <div class="property-content">
                                <div style="font-size: 0.85rem; color: var(--primary-color); margin-bottom: 0.5rem;">
                                    <?php echo $property['category_name']; ?>
                                </div>
                                <h3 class="property-title"><?php echo htmlspecialchars($property['nama_properti']); ?></h3>
                                <div class="property-price"><?php echo format_price($property['harga']); ?></div>
                                <div class="property-specs">
                                    <div class="spec-item">🏠 <?php echo $property['luas_tanah']; ?> m²</div>
                                    <div class="spec-item">🛏️ <?php echo $property['kamar_tidur']; ?> KT</div>
                                    <div class="spec-item">🚿 <?php echo $property['kamar_mandi']; ?> KM</div>
                                </div>
                                <div class="property-location">📍 <?php echo htmlspecialchars($property['alamat']); ?></div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-results" style="grid-column: 1/-1; text-align: center; padding: 3rem;">
                        <h3>Tidak ada properti ditemukan</h3>
                        <p>Coba ubah filter pencarian Anda</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <a href="https://wa.me/<?php echo get_setting('company_whatsapp'); ?>" 
       class="whatsapp-float" 
       target="_blank">💬</a>

    <script src="assets/js/main.js"></script>
</body>
</html>