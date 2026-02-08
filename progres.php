<?php
$page_title = "Progress Pembangunan";
$page_description = "Lihat perkembangan dan update terkini pembangunan properti PT Ilalang Arsitek";
include 'includes/header.php';

// Get progress
$query = "SELECT * FROM progress ORDER BY tanggal DESC, created_at DESC";
$result = mysqli_query($conn, $query);
?>

<section class="hero" style="
    height: 300px; 
    background: linear-gradient(rgba(44, 95, 45, 0.8), rgba(44, 95, 45, 0.9)), url('img/hero-bg.jpg'); 
    background-size: cover; 
    background-position: center; 
    display: flex; 
    align-items: center; 
    color: white;
">
    <div class="container" style="width: 100%;">
        <div class="hero-content" style="text-align: center;">
            <h1 style="
                font-size: 2.5rem; 
                font-weight: 800; 
                margin-bottom: 10px; 
                text-transform: uppercase; 
                letter-spacing: 2px;
            ">Progress Pembangunan</h1>
            <p style="
                font-size: 1.1rem; 
                opacity: 0.9; 
                font-weight: 300;
            ">Update terkini perkembangan proyek kami secara transparan dan akurat</p>
            <div style="
                width: 60px; 
                height: 4px; 
                background: #f1c40f; 
                margin: 20px auto 0; 
                border-radius: 2px;
            "></div>
        </div>
    </div>
</section>

<!-- Progress Timeline -->
<section style="padding: 80px 0;">
    <div class="container">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <div style="position: relative;">
                <!-- Timeline Line -->
                <div style="position: absolute; left: 50%; transform: translateX(-50%); width: 4px; 
                            height: 100%; background: var(--border-color); z-index: 0;"></div>
                
                <?php 
                $count = 0;
                while($progress = mysqli_fetch_assoc($result)): 
                    $isLeft = $count % 2 == 0;
                    $count++;
                ?>
                    <div style="position: relative; margin-bottom: 80px; display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center;">
                        <?php if($isLeft): ?>
                            <!-- Content Left -->
                            <div style="text-align: right; padding-right: 40px;">
                                <div style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: var(--shadow);">
                                    <div style="display: inline-block; padding: 8px 16px; background: var(--primary-color); 
                                                color: #fff; border-radius: 20px; font-size: 14px; margin-bottom: 15px;">
                                        <?php echo date('d F Y', strtotime($progress['tanggal'])); ?>
                                    </div>
                                    
                                    <h3 style="color: var(--primary-color); margin-bottom: 15px; font-size: 22px;">
                                        <?php echo htmlspecialchars($progress['judul']); ?>
                                    </h3>
                                    
                                    <p style="color: #666; line-height: 1.8; margin-bottom: 20px;">
                                        <?php echo nl2br(htmlspecialchars($progress['deskripsi'])); ?>
                                    </p>
                                    
                                    <?php if($progress['persentase'] > 0): ?>
                                        <div style="margin-bottom: 10px;">
                                            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                                <span style="font-weight: 600; color: var(--primary-color);">Progress</span>
                                                <span style="font-weight: 600; color: var(--accent-color);"><?php echo $progress['persentase']; ?>%</span>
                                            </div>
                                            <div style="height: 10px; background: var(--border-color); border-radius: 10px; overflow: hidden;">
                                                <div style="width: <?php echo $progress['persentase']; ?>%; height: 100%; 
                                                            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); 
                                                            transition: width 0.3s;"></div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Image Right -->
                            <div style="padding-left: 40px;">
                                <?php if($progress['gambar']): ?>
                                    <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=600&h=400&fit=crop"<?php echo $progress['gambar']; ?>" alt="<?php echo htmlspecialchars($progress['judul']); ?>" 
                                         style="width: 100%; border-radius: 10px; box-shadow: var(--shadow);">
                                <?php else: ?>
                                    <div style="width: 100%; height: 300px; background: var(--light-color); border-radius: 10px; 
                                                display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-image" style="font-size: 60px; color: var(--border-color);"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <!-- Image Left -->
                            <div style="padding-right: 40px;">
                                <?php if($progress['gambar']): ?>
                                    <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&h=400&fit=crop"<?php echo $progress['gambar']; ?>" alt="<?php echo htmlspecialchars($progress['judul']); ?>" 
                                         style="width: 100%; border-radius: 10px; box-shadow: var(--shadow);">
                                <?php else: ?>
                                    <div style="width: 100%; height: 300px; background: var(--light-color); border-radius: 10px; 
                                                display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-image" style="font-size: 60px; color: var(--border-color);"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Content Right -->
                            <div style="text-align: left; padding-left: 40px;">
                                <div style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: var(--shadow);">
                                    <div style="display: inline-block; padding: 8px 16px; background: var(--primary-color); 
                                                color: #fff; border-radius: 20px; font-size: 14px; margin-bottom: 15px;">
                                        <?php echo date('d F Y', strtotime($progress['tanggal'])); ?>
                                    </div>
                                    
                                    <h3 style="color: var(--primary-color); margin-bottom: 15px; font-size: 22px;">
                                        <?php echo htmlspecialchars($progress['judul']); ?>
                                    </h3>
                                    
                                    <p style="color: #666; line-height: 1.8; margin-bottom: 20px;">
                                        <?php echo nl2br(htmlspecialchars($progress['deskripsi'])); ?>
                                    </p>
                                    
                                    <?php if($progress['persentase'] > 0): ?>
                                        <div style="margin-bottom: 10px;">
                                            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                                <span style="font-weight: 600; color: var(--primary-color);">Progress</span>
                                                <span style="font-weight: 600; color: var(--accent-color);"><?php echo $progress['persentase']; ?>%</span>
                                            </div>
                                            <div style="height: 10px; background: var(--border-color); border-radius: 10px; overflow: hidden;">
                                                <div style="width: <?php echo $progress['persentase']; ?>%; height: 100%; 
                                                            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); 
                                                            transition: width 0.3s;"></div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Timeline Dot -->
                        <div style="position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); 
                                    width: 20px; height: 20px; background: var(--primary-color); border: 4px solid #fff; 
                                    border-radius: 50%; box-shadow: 0 0 0 4px var(--border-color); z-index: 1;"></div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px;">
                <i class="fas fa-hard-hat" style="font-size: 80px; color: var(--border-color); margin-bottom: 20px;"></i>
                <h3 style="color: var(--text-color); margin-bottom: 10px;">Belum Ada Update Progress</h3>
                <p style="color: #666; margin-bottom: 30px;">Progress pembangunan akan segera diupdate.</p>
                <a href="properti.php" class="btn">Lihat Properti</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Info Section -->
<section style="background: var(--primary-color); color: #fff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h2 style="font-size: 36px; margin-bottom: 20px;">Transparansi adalah Prioritas Kami</h2>
        <p style="font-size: 18px; margin-bottom: 30px; opacity: 0.9;">
            Kami berkomitmen untuk memberikan update progress pembangunan secara berkala kepada Anda
        </p>
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="properti.php" class="btn" style="background: #fff; color: var(--primary-color);">
                Lihat Properti
            </a>
            <a href="kontak.php" class="btn btn-secondary">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<style>
@media (max-width: 992px) {
    section > div > div[style*="grid-template-columns: 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
    
    section > div > div > div[style*="text-align: right"],
    section > div > div > div[style*="text-align: left"] {
        text-align: left !important;
        padding: 0 !important;
    }
    
    div[style*="position: absolute; left: 50%"] {
        display: none !important;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
