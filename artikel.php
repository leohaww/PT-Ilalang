<?php
$page_title = "Artikel & Tips";
$page_description = "Artikel dan tips seputar properti, arsitektur, dan investasi rumah";
include 'includes/header.php';

// Get articles
$query = "SELECT * FROM articles WHERE is_published = 1 ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!-- Page Header -->
<section class="hero" style="
    height: 300px; 
    background: linear-gradient(rgba(44, 95, 45, 0.8), rgba(44, 95, 45, 0.9)), url('img/hero-bg.jpg'); 
    background-size: cover; 
    background-position: center; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    color: #ffffff;
">
    <div class="container">
        <div class="hero-content" style="text-align: center;">
            <h1 style="
                font-size: 2.8rem; 
                font-weight: 800; 
                margin-bottom: 10px; 
                letter-spacing: -0.5px;
                text-shadow: 0 2px 10px rgba(0,0,0,0.3);
            ">Artikel & Tips</h1>
            
            <p style="
                font-size: 1.2rem; 
                font-weight: 300; 
                opacity: 0.95; 
                max-width: 700px; 
                margin: 0 auto;
                line-height: 1.5;
            ">Informasi bermanfaat seputar dunia properti, desain arsitektur, dan strategi investasi cerdas</p>
            
            <div style="
                width: 40px; 
                height: 3px; 
                background: #f1c40f; 
                margin: 20px auto 0; 
                border-radius: 2px;
            "></div>
        </div>
    </div>
</section>

<!-- Articles -->
<section style="padding: 80px 0;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px;">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($article = mysqli_fetch_assoc($result)): ?>
                    <article style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: var(--shadow); 
                                    transition: transform 0.3s, box-shadow 0.3s;">
                        <div style="height: 200px; background: var(--light-color); overflow: hidden;">
                            <?php if($article['gambar']): ?>
                                <img src="<?php echo $article['gambar']; ?>" alt="<?php echo htmlspecialchars($article['judul']); ?>" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <img src="img1.png.jpeg" alt="Default Image" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            <?php endif; ?>
                        </div>
                        
                        <div style="padding: 25px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px; color: #999;">
                                <span><i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($article['created_at'])); ?></span>
                                <span><i class="fas fa-eye"></i> <?php echo $article['views']; ?> views</span>
                            </div>
                            
                            <?php if($article['kategori']): ?>
                                <span style="display: inline-block; padding: 5px 12px; background: var(--primary-color); 
                                             color: #fff; border-radius: 20px; font-size: 12px; margin-bottom: 15px;">
                                    <?php echo htmlspecialchars($article['kategori']); ?>
                                </span>
                            <?php endif; ?>
                            
                            <h3 style="color: var(--primary-color); margin-bottom: 15px; font-size: 20px; line-height: 1.4;">
                                <?php echo htmlspecialchars($article['judul']); ?>
                            </h3>
                            
                            <p style="color: #666; margin-bottom: 20px; line-height: 1.6;">
                                <?php echo substr(strip_tags($article['konten']), 0, 120); ?>...
                            </p>
                            
                            <a href="artikel-detail.php?slug=<?php echo $article['slug']; ?>" 
                               style="color: var(--primary-color); text-decoration: none; font-weight: 600; 
                                      display: inline-flex; align-items: center; gap: 5px;">
                                Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px;">
                    <i class="fas fa-newspaper" style="font-size: 80px; color: var(--border-color); margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-color); margin-bottom: 10px;">Belum Ada Artikel</h3>
                    <p style="color: #666;">Artikel akan segera ditambahkan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background: var(--light-color); padding: 60px 0; text-align: center;">
    <div class="container">
        <h2 style="color: var(--primary-color); margin-bottom: 15px;">Ada Pertanyaan?</h2>
        <p style="color: #666; margin-bottom: 30px; font-size: 18px;">
            Hubungi kami untuk konsultasi gratis seputar properti
        </p>
        <a href="kontak.php" class="btn">Hubungi Kami</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
