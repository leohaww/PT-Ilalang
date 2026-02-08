<?php 
session_start();
include '../includes/db_connect.php'; 

// Proteksi Halaman
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

function hitungTotal($conn, $query) {
    $result = mysqli_query($conn, $query);
    if ($result) {
        $data = mysqli_fetch_assoc($result);
        return $data['total'];
    }
    return 0;
}

// Ambil Statistik
$total_properti = hitungTotal($conn, "SELECT COUNT(*) as total FROM properties");
$total_tersedia = hitungTotal($conn, "SELECT COUNT(*) as total FROM properties WHERE status = 'tersedia'");
$total_testimoni = hitungTotal($conn, "SELECT COUNT(*) as total FROM testimonials WHERE status = 'approved'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Ilalang Arsitek</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { background: #f8faf8; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        
        /* Layout Sidebar Desktop */
        #sidebarContainer {
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1050;
            transition: all 0.3s ease;
        }

        /* Layout Konten Utama */
        .main-content {
            margin-left: 260px; /* Lebar sidebar */
            padding: 30px;
            transition: all 0.3s ease;
        }

        /* Statistik Cards */
        .stat-card {
            border: none;
            border-radius: 20px;
            padding: 30px;
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            height: 100%;
        }
        .stat-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .bg-ilalang { background: linear-gradient(135deg, #2c5f2d, #448e46); }
        .bg-gold { background: linear-gradient(135deg, #f39c12, #f1c40f); }
        .bg-blue { background: linear-gradient(135deg, #2980b9, #3498db); }
        
        .stat-icon { 
            font-size: 4rem; 
            opacity: 0.2; 
            position: absolute; 
            right: -10px; 
            bottom: -10px; 
            transform: rotate(-15deg);
        }

        .welcome-text { font-weight: 800; color: #1e411f; }

        /* --- CSS RESPONSIVE --- */
        .mobile-header { 
            display: none; 
            background: #1e411f; 
            padding: 15px 20px; 
            color: white; 
            position: sticky; 
            top: 0; 
            z-index: 1000; 
        }

        @media (max-width: 992px) {
            #sidebarContainer {
                transform: translateX(-100%);
            }
            #sidebarContainer.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .mobile-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 1040;
            }
            .sidebar-overlay.show { display: block; }
        }
    </style>
</head>
<body>

<div class="mobile-header shadow-sm">
    <div class="d-flex align-items-center gap-3">
        <button class="btn text-white p-0" onclick="toggleSidebar()">
            <i class="fas fa-bars fa-lg"></i>
        </button>
        <span class="fw-bold">ILALANG ADMIN</span>
    </div>
    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
        <i class="fas fa-user text-dark small"></i>
    </div>
</div>

<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="d-flex">
    <div id="sidebarContainer">
        <?php include 'includes/sidebar.php'; ?>
    </div>
    
    <div class="main-content w-100">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="welcome-text mb-1">Selamat Datang, <?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></h2>
                <p class="text-muted">Ringkasan statistik properti Ilalang Arsitek hari ini.</p>
            </div>
            <div class="text-muted bg-white px-3 py-2 rounded-pill shadow-sm small border">
                <i class="far fa-calendar-alt me-2 text-success"></i> <?php echo date('d F Y'); ?>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card bg-ilalang">
                    <h6 class="text-uppercase small fw-bold mb-3">Total Unit Properti</h6>
                    <h2 class="display-4 fw-bold mb-0"><?php echo $total_properti; ?></h2>
                    <i class="fas fa-building stat-icon"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-gold">
                    <h6 class="text-uppercase small fw-bold mb-3">Unit Tersedia</h6>
                    <h2 class="display-4 fw-bold mb-0"><?php echo $total_tersedia; ?></h2>
                    <i class="fas fa-check-circle stat-icon"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-blue">
                    <h6 class="text-uppercase small fw-bold mb-3">Testimoni Disetujui</h6>
                    <h2 class="display-4 fw-bold mb-0"><?php echo $total_testimoni; ?></h2>
                    <i class="fas fa-comments stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="mt-5 p-4 bg-white rounded-4 shadow-sm border-start border-5 border-success">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="fw-bold text-dark"><i class="fas fa-lightbulb text-warning me-2"></i> Tips Pengelolaan</h5>
                    <p class="text-muted mb-0">Segera perbarui status properti Anda jika unit sudah laku agar informasi di website tetap akurat.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="tambah_properti.php" class="btn btn-success py-2 px-4 shadow-sm fw-bold" style="background:#1e411f; border:none; border-radius:12px;">
                        <i class="fas fa-plus me-2"></i>Tambah Properti Baru
                    </a>
                </div>
            </div>
        </div>

        <p class="text-center text-muted mt-5 small">Admin Panel &copy; <?php echo date('Y'); ?> PT Ilalang Arsitek</p>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebarContainer');
        const overlay = document.getElementById('overlay');
        sidebar.classList.toggle('active');
        overlay.classList.toggle('show');
        
        // Kunci scroll body saat menu mobile terbuka
        if (sidebar.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    }
</script>
</body>
</html>