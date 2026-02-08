<style>
    .admin-sidebar {
        min-height: 100vh;
        background: #1e411f; /* Hijau gelap khas Ilalang */
        color: #fff;
        padding: 20px 0;
        position: relative;
    }

    /* Header Sidebar (Brand & Close Button) */
    .sidebar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 25px 30px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        margin-bottom: 20px;
    }

    /* Container Brand sesuai foto ke-2 */
    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Kotak Logo Hijau sesuai foto */
    .logo-box {
        width: 42px;
        height: 42px;
        background: #2d5a2f; /* Warna hijau sedikit terang untuk kontras logo */
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .logo-box img {
        width: 24px;
        height: auto;
    }

    /* Teks Brand dua baris */
    .brand-text-wrapper {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .brand-text-wrapper .main-title {
        font-size: 1rem;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: 0.5px;
    }

    .brand-text-wrapper .sub-title {
        font-size: 0.6rem;
        color: rgba(255,255,255,0.6);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Tombol Close - Hanya muncul di Mobile */
    .btn-close-sidebar {
        display: none;
        background: none;
        border: none;
        color: rgba(255,255,255,0.6);
        font-size: 1.2rem;
        cursor: pointer;
        padding: 0;
    }

    .nav-link {
        color: rgba(255,255,255,0.8);
        padding: 14px 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        text-decoration: none;
        font-size: 0.95rem;
    }

    .nav-link:hover {
        background: rgba(255,255,255,0.05);
        color: #fff;
        padding-left: 30px; 
    }

    .nav-link.active {
        background: rgba(255,255,255,0.1);
        color: #fff;
        border-left: 4px solid #f39c12; 
        font-weight: 600;
    }

    .nav-link i { 
        width: 20px; 
        font-size: 1.1rem;
        text-align: center;
    }

    /* Responsive Adjustment */
    @media (max-width: 768px) {
        .btn-close-sidebar {
            display: block;
        }
        .sidebar-header {
            padding-top: 10px;
        }
    }
</style>

<div class="admin-sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <div class="logo-box">
            <img src="http://localhost/Gen4/terserah/includes/img6.png" alt="Logo PT Ilalang Arsitek" style="width: 300%; height: 100%; object-fit: contain;">
            </div>
            <div class="brand-text-wrapper">
                <span class="main-title">PT ILALANG</span>
                <span class="sub-title">Arsitek & Property</span>
            </div>
        </div>
        <button class="btn-close-sidebar" onclick="toggleSidebar()">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <nav>
        <?php 
            $current_page = basename($_SERVER['PHP_SELF']); 
        ?>

        <a href="index.php" class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        
        <a href="kelola_properti.php" class="nav-link <?= ($current_page == 'kelola_properti.php') ? 'active' : '' ?>">
            <i class="fas fa-building"></i> Data Properti
        </a>
        
        <a href="tambah_properti.php" class="nav-link <?= ($current_page == 'tambah_properti.php') ? 'active' : '' ?>">
            <i class="fas fa-plus-circle"></i> Tambah Properti
        </a>
        
        <a href="testimoni.php" class="nav-link <?= ($current_page == 'testimoni.php') ? 'active' : '' ?>">
            <i class="fas fa-comments"></i> Testimoni
        </a>
        
        <hr style="border-color: rgba(255,255,255,0.1); margin: 20px 0;">
        
        <a href="../index.php" class="nav-link" target="_blank">
            <i class="fas fa-external-link-alt"></i> Lihat Website
        </a>
        
        <a href="logout.php" class="nav-link" style="color: #ff7675;">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
    </nav>
</div>