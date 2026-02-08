<?php
require_once '../../includes/config.php';
require_admin();

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // Delete article image if exists
    $article = $conn->query("SELECT image_path FROM articles WHERE id = $id")->fetch_assoc();
    if ($article && $article['image_path'] && file_exists('../../uploads/' . $article['image_path'])) {
        unlink('../../uploads/' . $article['image_path']);
    }

    $conn->query("DELETE FROM articles WHERE id = $id");

    log_activity("Menghapus artikel ID: $id");
    redirect(ADMIN_URL . '/pages/articles.php?success=deleted');
}

// Get articles
$articles = $conn->query("SELECT * FROM articles ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Artikel - Admin Panel</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <div class="admin-main">
            <?php include '../includes/header.php'; ?>

            <div class="admin-content">
                <div class="page-title">
                    <h1>Kelola Artikel</h1>
                </div>

                <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    Operasi berhasil dilakukan!
                </div>
                <?php endif; ?>

                <div class="content-box">
                    <div class="box-header">
                        <h2>Daftar Artikel</h2>
                        <a href="article-add.php" class="btn btn-primary">+ Tambah Artikel</a>
                    </div>
                    <div class="box-body">
                        <table class="data-table" data-sortable>
                            <thead>
                                <tr>
                                    <th data-sort>ID</th>
                                    <th data-sort>Judul</th>
                                    <th data-sort>Penulis</th>
                                    <th data-sort>Status</th>
                                    <th>Views</th>
                                    <th data-sort>Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($article = $articles->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $article['id']; ?></td>
                                    <td><?php echo htmlspecialchars($article['judul']); ?></td>
                                    <td>Admin</td>
                                    <td>
                                        <span class="badge badge-<?php
                                            echo $article['is_published'] == 1 ? 'success' : 'warning';
                                        ?>">
                                            <?php echo $article['is_published'] == 1 ? 'Published' : 'Draft'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $article['views']; ?>x</td>
                                    <td><?php echo date('d/m/Y', strtotime($article['created_at'])); ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="article-edit.php?id=<?php echo $article['id']; ?>" class="btn-action btn-edit">Edit</a>
                                            <a href="?delete=<?php echo $article['id']; ?>"
                                               class="btn-action btn-delete"
                                               onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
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
