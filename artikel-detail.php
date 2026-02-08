<?php
$page_title = "Artikel";
$page_description = "Artikel dan tips seputar properti, arsitektur, dan investasi rumah";
include 'includes/header.php';

// Get article slug
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

if(empty($slug)) {
    header('Location: artikel.php');
    exit;
}

// Get article details and increment views
$query = "SELECT * FROM articles WHERE slug = ? AND is_published = 1";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $slug);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) == 0) {
    header('Location: artikel.php');
    exit;
}

$article = mysqli_fetch_assoc($result);

// Increment view count
$update_query = "UPDATE articles SET views = views + 1 WHERE id = ?";
$update_stmt = mysqli_prepare($conn, $update_query);
mysqli_stmt_bind_param($update_stmt, "i", $article['id']);
mysqli_stmt_execute($update_stmt);

// Update page title and description
$page_title = $article['judul'];
$page_description = substr(strip_tags($article['konten']), 0, 160);
?>

<!-- Page Header -->
<section class="hero" style="height: 300px; background-color: #2c5f2d; display: flex; align-items: center; justify-content: center; text-align: center; color: #ffffff;">
    <div class="container">
        <div class="hero-content">
            <h1 style="font-weight: 800; margin-bottom: 15px;"><?php echo htmlspecialchars($article['judul']); ?></h1>
            <p style="opacity: 0.9; font-size: 1.1rem;">
                <?php echo htmlspecialchars($article['kategori'] ?? 'Artikel'); ?> • 
                <?php echo date('d M Y', strtotime($article['created_at'])); ?> • 
                <?php echo ($article['views'] + 1); ?> views
            </p>
        </div>
    </div>
</section>

<!-- Article Content -->
<section style="padding: 80px 0;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <!-- Article Image -->
            <?php if($article['gambar']): ?>
                <div style="margin-bottom: 40px; border-radius: 10px; overflow: hidden; box-shadow: var(--shadow);">
                    <img src="<?php echo $article['gambar']; ?>" alt="<?php echo htmlspecialchars($article['judul']); ?>"
                         style="width: 100%; height: 400px; object-fit: cover;">
                </div>
            <?php endif; ?>

            <!-- Article Meta -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;
                        padding: 20px; background: var(--light-color); border-radius: 10px;">
                <div>
                    <?php if($article['kategori']): ?>
                        <span style="display: inline-block; padding: 5px 12px; background: var(--primary-color);
                                     color: #fff; border-radius: 20px; font-size: 12px; margin-bottom: 10px;">
                            <?php echo htmlspecialchars($article['kategori']); ?>
                        </span>
                    <?php endif; ?>
                    <p style="color: #666; margin: 0;">
                        <i class="fas fa-calendar"></i> <?php echo date('d F Y', strtotime($article['created_at'])); ?> •
                        <i class="fas fa-eye"></i> <?php echo $article['views'] + 1; ?> views
                    </p>
                </div>
                <div style="display: flex; gap: 10px;">
                    <button onclick="shareArticle()" style="padding: 10px 15px; background: var(--primary-color);
                            color: #fff; border: none; border-radius: 5px; cursor: pointer;">
                        <i class="fas fa-share"></i> Bagikan
                    </button>
                </div>
            </div>

            <!-- Article Content -->
            <div style="background: #fff; padding: 40px; border-radius: 10px; box-shadow: var(--shadow);">
                <div style="line-height: 1.8; color: #333; font-size: 18px;">
                    <?php echo nl2br(htmlspecialchars($article['konten'])); ?>
                </div>
            </div>

            <!-- Navigation -->
            <div style="display: flex; justify-content: space-between; margin-top: 40px;">
                <a href="artikel.php" style="color: var(--primary-color); text-decoration: none; font-weight: 600;
                          display: inline-flex; align-items: center; gap: 5px;">
                    <i class="fas fa-arrow-left"></i> Kembali ke Artikel
                </a>

                <button onclick="window.print()" style="padding: 10px 20px; background: var(--secondary-color);
                        color: #fff; border: none; border-radius: 5px; cursor: pointer;">
                    <i class="fas fa-print"></i> Cetak Artikel
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Related Articles -->
<section style="background: var(--light-color); padding: 60px 0;">
    <div class="container">
        <h2 style="text-align: center; color: var(--primary-color); margin-bottom: 40px;">Artikel Lainnya</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
            <?php
            // Get related articles (same category or recent articles)
            $related_query = "SELECT * FROM articles WHERE is_published = 1 AND id != ? ORDER BY created_at DESC LIMIT 3";
            $related_stmt = mysqli_prepare($conn, $related_query);
            mysqli_stmt_bind_param($related_stmt, "i", $article['id']);
            mysqli_stmt_execute($related_stmt);
            $related_result = mysqli_stmt_get_result($related_stmt);

            while($related = mysqli_fetch_assoc($related_result)):
            ?>
          <article style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: var(--shadow); 
                transition: transform 0.3s, box-shadow 0.3s;">
    <div style="height: 200px; background: var(--light-color); overflow: hidden;">
        <?php if($related['gambar']): ?>
            <img src="<?php echo $related['gambar']; ?>" alt="<?php echo htmlspecialchars($related['judul']); ?>" 
                 style="width: 100%; height: 100%; object-fit: cover;">
        <?php else: ?>
            <img src="img1.png.jpeg" alt="Default Image" 
                 style="width: 100%; height: 100%; object-fit: cover;">
        <?php endif; ?>
    </div>

                    <div style="padding: 20px;">
                        <h3 style="color: var(--primary-color); margin-bottom: 10px; font-size: 18px; line-height: 1.4;">
                            <?php echo htmlspecialchars($related['judul']); ?>
                        </h3>

                        <p style="color: #666; margin-bottom: 15px; line-height: 1.6;">
                            <?php echo substr(strip_tags($related['konten']), 0, 100); ?>...
                        </p>

                        <a href="artikel-detail.php?slug=<?php echo $related['slug']; ?>"
                           style="color: var(--primary-color); text-decoration: none; font-weight: 600;">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background: var(--primary-color); padding: 60px 0; text-align: center; color: #fff;">
    <div class="container">
        <h2 style="margin-bottom: 15px;">Ada Pertanyaan?</h2>
        <p style="margin-bottom: 30px; opacity: 0.9; font-size: 18px;">
            Hubungi kami untuk konsultasi gratis seputar properti
        </p>
        <a href="kontak.php" class="btn" style="background: #fff; color: var(--primary-color);">Hubungi Kami</a>
    </div>
</section>

<script>
function shareArticle() {
    if (navigator.share) {
        navigator.share({
            title: '<?php echo addslashes($article['judul']); ?>',
            text: 'Baca artikel: <?php echo addslashes($article['judul']); ?>',
            url: window.location.href
        });
    } else {
        // Fallback: copy to clipboard
        navigator.clipboard.writeText(window.location.href).then(function() {
            alert('Link artikel berhasil disalin ke clipboard!');
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>
