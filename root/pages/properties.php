<?php
require_once '../../includes/config.php';
require_admin();

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Delete property images
    $images = $conn->query("SELECT image_path FROM property_images WHERE property_id = $id");
    while ($img = $images->fetch_assoc()) {
        if (file_exists('../../uploads/' . $img['image_path'])) {
            unlink('../../uploads/' . $img['image_path']);
        }
    }
    
    $conn->query("DELETE FROM property_images WHERE property_id = $id");
    $conn->query("DELETE FROM floor_plans WHERE property_id = $id");
    $conn->query("DELETE FROM properties WHERE id = $id");
    
    log_activity("Menghapus properti ID: $id");
    redirect(ADMIN_URL . '/pages/properties.php?success=deleted');
}

// Get properties
$properties = $conn->query("SELECT p.*, c.name as category_name,
                           (SELECT COUNT(*) FROM property_images WHERE property_id = p.id) as image_count
                           FROM properties p 
                           LEFT JOIN categories c ON p.category_id = c.id 
                           ORDER BY p.created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Properti - Admin Panel</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="admin-main">
            <?php include '../includes/header.php'; ?>
            
            <div class="admin-content">
                <div class="page-title">
                    <h1>Kelola Properti</h1>
                </div>
                
                <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    Operasi berhasil dilakukan!
                </div>
                <?php endif; ?>
                
                <div class="content-box">
                    <div class="box-header">
                        <h2>Daftar Properti</h2>
                        <a href="property-add.php" class="btn btn-primary">+ Tambah Properti</a>
                    </div>
                    <div class="box-body">
                        <table class="data-table" data-sortable>
                            <thead>
                                <tr>
                                    <th data-sort>ID</th>
                                    <th data-sort>Judul</th>
                                    <th data-sort>Kategori</th>
                                    <th data-sort>Harga</th>
                                    <th>Luas (m²)</th>
                                    <th data-sort>Status</th>
                                    <th>Gambar</th>
                                    <th>Views</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($prop = $properties->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $prop['id']; ?></td>
                                    <td><?php echo htmlspecialchars($prop['title']); ?></td>
                                    <td><?php echo $prop['category_name']; ?></td>
                                    <td><?php echo format_price($prop['price']); ?></td>
                                    <td><?php echo $prop['land_area']; ?> / <?php echo $prop['building_area']; ?></td>
                                    <td>
                                        <span class="badge badge-<?php 
                                            echo $prop['status'] == 'tersedia' ? 'success' : 
                                                ($prop['status'] == 'booking' ? 'warning' : 'danger'); 
                                        ?>">
                                            <?php echo ucfirst($prop['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $prop['image_count']; ?> foto</td>
                                    <td><?php echo $prop['views']; ?>x</td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="property-edit.php?id=<?php echo $prop['id']; ?>" class="btn-action btn-edit">Edit</a>
                                            <a href="?delete=<?php echo $prop['id']; ?>" 
                                               class="btn-action btn-delete" 
                                               onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../../assets/js/admin.js"></script>
</body>
</html>
