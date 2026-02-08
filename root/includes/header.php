<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'PT Ilalang Arsitek'; ?> | Modern Architecture</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #2c5f2d;
            --dark-green: #1e421e;
            --light-gray: #f8f9fa;
        }

        body { font-family: 'Inter', sans-serif; overflow-x: hidden; -webkit-font-smoothing: antialiased; }

        /* NAVBAR MAIN */
        .navbar { 
            background: #ffffff; 
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 10px 0;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }

        /* HAMBURGER BUTTON (Mobile) */
        .hamburger-menu {
            border: none;
            background: var(--primary-green);
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            display: none; /* Sembunyi di desktop */
            transition: 0.3s;
        }

        /* Logo Branding */
        .logo-wrapper { display: flex; align-items: center; text-decoration: none; gap: 12px; }
        .logo-box {
            width: 45px; height: 45px;
            background-color: var(--primary-green);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        
        .brand-text-container { display: flex; flex-direction: column; line-height: 1.2; }
        .brand-main-title { 
            font-weight: 800; color: var(--primary-green); 
            font-size: 1.25rem; margin: 0; letter-spacing: -0.5px;
        }
        .brand-sub-title { 
            font-size: 8.5px; color: #666; font-weight: 700; 
            letter-spacing: 1px; text-transform: uppercase;
        }

        /* OFFCANVAS (MENU SAMPING) */
        .offcanvas { background-color: var(--dark-green); color: white; width: 280px !important; }
        .offcanvas-header { border-bottom: 1px solid rgba(255,255,255,0.1); }
        .offcanvas-title { color: white; font-weight: 800; }
        
        .mobile-link {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-weight: 600;
            padding: 12px 15px;
            display: block;
            border-radius: 8px;
            transition: 0.3s;
            margin-bottom: 5px;
        }
        .mobile-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            padding-left: 20px;
        }
        .mobile-link i { width: 25px; font-size: 1.1rem; }

        /* ADMIN ACTION BTN */
        .admin-action-btn {
            width: 40px; height: 40px;
            background: #ffffff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            border: 1px solid #eee;
            color: var(--primary-green);
            flex-shrink: 0;
        }

        /* RESPONSIVE ADJUSTMENTS */
        @media (max-width: 991.98px) {
            .hamburger-menu { display: block; }
            
            .logo-wrapper { gap: 8px; }
            
            /* Memunculkan Teks di Mobile dengan ukuran lebih kecil agar muat */
            .brand-text-container { display: flex !important; }
            
            .brand-main-title { font-size: 0.95rem; }
            .brand-sub-title { font-size: 7px; }
            
            .logo-box { width: 38px; height: 38px; }
            .admin-action-btn { width: 38px; height: 38px; }
        }

        /* Untuk layar sangat kecil (HP jadul/kecil) */
        @media (max-width: 380px) {
            .brand-sub-title { display: none; } /* Sembunyikan sub-slogan jika sangat sempit */
            .brand-main-title { font-size: 0.85rem; }
        }
    </style>
</head>
<body>

<nav class="navbar sticky-top">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center w-100">
            
            <button class="hamburger-menu d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuSamping">
                <i class="fas fa-bars"></i>
            </button>

            <a class="logo-wrapper" href="index.php">
                <div class="logo-box">
                    <img src="http://localhost/Gen4/terserah/includes/img6.png" alt="Logo" style="width: 75%; height: 75%; object-fit: contain;">
                </div>
                <div class="brand-text-container">
                    <span class="brand-main-title">PT Ilalang Arsitek</span>
                    <span class="brand-sub-title">Better Design, Better Value</span>
                </div>
            </a>

            <div class="d-flex align-items-center">
                <ul class="navbar-nav flex-row d-none d-lg-flex me-4 align-items-center">
                    <li class="nav-item"><a class="nav-link fw-bold px-3 text-dark" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold px-3 text-dark" href="#properti">Unit Properti</a></li>
                </ul>

                <a href="admin/login.php" class="admin-action-btn" title="Login Admin">
                    <i class="fa-solid fa-user-shield"></i>
                </a>
            </div>

        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-start" tabindex="-1" id="menuSamping">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">PT ILALANG</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-3">
        <a href="index.php" class="mobile-link">
            <i class="fas fa-home"></i> Beranda
        </a>
        <a href="#properti" class="mobile-link">
            <i class="fas fa-building"></i> Unit Properti
        </a>
        <hr class="text-white opacity-25">
        <a href="admin/login.php" class="mobile-link">
            <i class="fas fa-user-lock"></i> Login Admin
        </a>
        <div class="mt-4 px-2">
            <a href="https://wa.me/08113198800" class="btn btn-light w-100 fw-bold py-2 text-success shadow-sm">
                <i class="fab fa-whatsapp"></i> Konsultasi Sekarang
            </a>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

</body>
</html>