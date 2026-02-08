<?php
require_once 'includes/config.php';

// Get current page
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<style>
/* --- Tambahan Navbar Mobile & Hamburger --- */

/* Sembunyikan Checkbox */
#menu-cb { display: none; }

.navbar-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 5%;
    background: #fff;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

/* --- Styling Logo sesuai Foto ke-2 --- */
.logo-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
}

.logo-box {
    background-color: #2c5f2d;
    width: 45px;
    height: 45px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.logo-box i {
    color: white;
    font-size: 1.5rem;
}

.logo-text {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.logo-title {
    font-weight: 800;
    color: #2c5f2d;
    font-size: 1.3rem;
    line-height: 1.2;
    margin: 0;
}

.logo-subtitle {
    font-size: 0.65rem;
    color: #777;
    letter-spacing: 1px;
    font-weight: 600;
    margin: 0;
}

/* Hamburger Icon */
.hamburger-menu {
    display: none; /* Default sembunyi di desktop */
    flex-direction: column;
    gap: 5px;
    cursor: pointer;
    z-index: 1100;
}

.hamburger-menu span {
    display: block;
    width: 25px;
    height: 3px;
    background: #2c5f2d;
    border-radius: 5px;
    transition: 0.3s ease;
}

/* Nav List Desktop */
.nav-list {
    display: flex;
    list-style: none;
    gap: 25px;
    margin: 0;
}

.nav-list a {
    text-decoration: none;
    color: #444;
    font-weight: 600;
    font-size: 0.95rem;
    transition: 0.3s;
}

.nav-list a:hover { color: #2c5f2d; }

/* Responsive Mobile (Max 768px) */
@media (max-width: 768px) {
    .hamburger-menu { display: flex; }

    .nav-list {
        position: fixed;
        top: 0;
        right: -100%; /* Sembunyi ke kanan */
        width: 70%;
        height: 100vh;
        background: #fff;
        flex-direction: column;
        padding: 80px 40px;
        box-shadow: -5px 0 15px rgba(0,0,0,0.1);
        transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1050;
    }

    /* Munculkan Menu saat Checkbox di-check */
    #menu-cb:checked ~ .nav-list {
        right: 0;
    }

    /* Animasi Hamburger ke 'X' */
    #menu-cb:checked ~ .hamburger-menu span:nth-child(1) { transform: translateY(8px) rotate(45deg); }
    #menu-cb:checked ~ .hamburger-menu span:nth-child(2) { opacity: 0; }
    #menu-cb:checked ~ .hamburger-menu span:nth-child(3) { transform: translateY(-8px) rotate(-45deg); }

    /* Overlay Efek (Opsional) */
    .menu-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.4);
        display: none;
        z-index: 1040;
    }
    #menu-cb:checked ~ .menu-overlay { display: block; }
}
</style>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo COMPANY_NAME; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'PT Ilalang Arsitek - Better Design, Better Value. Properti perumahan berkualitas di Malang.'; ?>">
    
    <link rel="icon" type="image/png" href="images/favicon.png">
    
    <link rel="stylesheet" href="css/style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="top-bar">
        <div class="container">
            <div class="contact-info">
                <a href="tel:<?php echo COMPANY_PHONE; ?>">
                    <i class="fas fa-phone"></i> <?php echo COMPANY_PHONE; ?>
                </a>
                <a href="mailto:<?php echo COMPANY_EMAIL; ?>">
                    <i class="fas fa-envelope"></i> <?php echo COMPANY_EMAIL; ?>
                </a>
                <span>
                    <i class="fas fa-clock"></i> Senin - Sabtu: 08:00 - 17:00
                </span>
            </div>
            <div class="social-links">
                <a href="https://instagram.com/ilalang.architect" target="_blank" title="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>" target="_blank" title="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="https://facebook.com" target="_blank" title="Facebook">
                    <i class="fab fa-facebook"></i>
                </a>
                <a href="https://linkedin.com/company/ilalang-corp" target="_blank" title="LinkedIn">
                    <i class="fab fa-linkedin"></i>
                </a>
            </div>
        </div>
    </div>

    <header>
   <nav class="navbar-container">
    <a href="index.php" class="logo-wrapper">
        <div class="logo-box">
            <img src="http://localhost/Gen4/terserah/includes/img6.png" alt="Logo PT Ilalang Arsitek" style="width: 300%; height: 100%; object-fit: contain;">
        </div>
        <div class="logo-text">
            <span class="logo-title">PT Ilalang Arsitek</span>
            <span class="logo-subtitle">BETTER DESIGN, BETTER VALUE</span>
        </div>
    </a>

        <input type="checkbox" id="menu-cb">
        
        <label for="menu-cb" class="hamburger-menu">
            <span></span>
            <span></span>
            <span></span>
        </label>

        <label for="menu-cb" class="menu-overlay"></label>

        <ul class="nav-list">
            <li><a href="index.php" style="<?php echo $current_page == 'index' ? 'color: #2c5f2d;' : ''; ?>">Beranda</a></li>
            <li><a href="properti.php" style="<?php echo $current_page == 'properti' ? 'color: #2c5f2d;' : ''; ?>">Properti</a></li>
            <li><a href="tentang.php" style="<?php echo $current_page == 'tentang' ? 'color: #2c5f2d;' : ''; ?>">Tentang</a></li>
            <li><a href="lokasi.php" style="<?php echo $current_page == 'lokasi' ? 'color: #2c5f2d;' : ''; ?>">Lokasi</a></li>
            <li><a href="kontak.php" style="<?php echo $current_page == 'kontak' ? 'color: #2c5f2d;' : ''; ?>">Kontak</a></li>
        </ul>
    </nav>
</header>

    <a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>?text=Halo%20<?php echo urlencode(COMPANY_NAME); ?>,%20saya%20ingin%20bertanya%20tentang%20properti" 
       class="whatsapp-float" 
       target="_blank"
       title="Chat WhatsApp">
         <i class="fab fa-whatsapp"></i>
    </a>