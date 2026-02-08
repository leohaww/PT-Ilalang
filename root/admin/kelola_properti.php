<?php 
session_start();
include '../includes/db_connect.php'; 

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$query = "SELECT p.*, 
          (SELECT image_path FROM property_images WHERE property_id = p.id AND is_primary = 1 LIMIT 1) as image 
          FROM properties p 
          ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Properti - Admin Ilalang</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #2c5f2d;
            --dark-green: #1a3a1b;
            --light-bg: #f4f7f4;
            --sidebar-width: 280px;
        }

        body { background: var(--light-bg); font-family: 'Inter', sans-serif; overflow-x: hidden; color: #333; }
        
        /* --- CUSTOM SCROLLBAR --- */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }

        .table-container { 
            background: white; 
            border-radius: 20px; 
            padding: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); 
            border: 1px solid rgba(44, 95, 45, 0.05);
        }

        .prop-img-sm { width: 70px; height: 70px; object-fit: cover; border-radius: 12px; shadow: 0 4px 8px rgba(0,0,0,0.1); }
        
        .status-pill { padding: 6px 12px; border-radius: 8px; font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .status-tersedia { background: #e8f5e9; color: #2e7d32; }
        .status-terjual { background: #ffebee; color: #c62828; }
        
        /* --- SIDEBAR & NAVIGATION --- */
        .mobile-header { 
            display: none; 
            background: rgba(44, 95, 45, 0.95); 
            backdrop-filter: blur(10px);
            padding: 15px 20px; 
            color: white; 
            position: sticky; 
            top: 0; 
            z-index: 1000;
        }

        #sidebarWrapper {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1050;
        }

        @media (max-width: 768px) {
            .mobile-header { display: flex; align-items: center; justify-content: space-between; }
            
            #sidebarWrapper {
                position: fixed;
                left: calc(-1 * var(--sidebar-width));
                top: 0;
                width: var(--sidebar-width);
                height: 100vh;
                background: var(--dark-green);
                box-shadow: 20px 0 50px rgba(0,0,0,0.2);
            }
            
            #sidebarWrapper.show { left: 0; }

            .overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0,0,0,0.4);
                backdrop-filter: blur(4px);
                z-index: 1040;
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            .overlay.active { display: block; opacity: 1; }
            
            h2 { font-size: 1.5rem; }
            .main-content { padding: 20px !important; }
        }

        .btn-action { 
            width: 38px; height: 38px; display: inline-flex; 
            align-items: center; justify-content: center; 
            border-radius: 10px; transition: 0.3s; border: none;
            margin: 0 2px;
        }
        
        .btn-add {
            background: var(--primary-green);
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(44, 95, 45, 0.3);
            border: none;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-add:hover { background: var(--dark-green); color: white; transform: translateY(-2px); }

        /* Proporsi tabel mobile */
        .table thead th { border-top: none; color: #888; font-size: 0.75rem; text-transform: uppercase; }
    </style>
</head>
<body>

<div class="mobile-header">
    <div class="d-flex align-items-center">
        <button class="btn text-white p-0 me-3" onclick="toggleSidebar()">
            <i class="fas fa-align-left fa-lg"></i>
        </button>
        <span class="fw-bold small">ILALANG ARSITEK</span>
    </div>
    <div class="rounded-circle bg-white text-success d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
        <i class="fas fa-user small"></i>
    </div>
</div>

<div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2" id="sidebarWrapper">
            <?php include 'includes/sidebar.php'; ?>
        </div>

        <div class="col-md-10 main-content p-5">
            <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-4">
                <div>
                    <h2 style="font-weight: 800; color: #1a3a1b; margin:0; letter-spacing: -1px;">Daftar Properti</h2>
                    <p class="text-muted mb-0">Manajemen unit perumahan Ilalang Arsitek</p>
                </div>
                <a href="tambah_properti.php" class="btn-add">
                    <i class="fas fa-plus-circle me-2"></i> Tambah Unit Baru
                </a>
            </div>

            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="border-radius: 15px; background: #e8f5e9; color: #2e7d32;" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Unit</th>
                                <th>Detail Lokasi</th>
                                <th>Spek</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($result) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php 
                                                $img_filename = $row['image'];
                                                $img_path = $img_filename ? '../assets/images/'.$img_filename : '../assets/images/default.jpg';
                                            ?>
                                            <img src="<?php echo $img_path; ?>" class="prop-img-sm me-3" alt="Thumbnail">
                                            <div>
                                                <div class="fw-bold mb-0" style="color: #1a3a1b;"><?php echo htmlspecialchars($row['nama_properti']); ?></div>
                                                <span class="text-muted extra-small" style="font-size: 0.7rem;">ID: #PRP-<?php echo $row['id']; ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="max-width: 200px; font-size: 0.85rem;">
                                            <i class="fas fa-map-marker-alt text-danger me-1"></i> <?php echo htmlspecialchars(substr($row['alamat'], 0, 40)); ?>...
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold small text-secondary">Tipe <?php echo $row['tipe']; ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;"><?php echo $row['kamar_tidur']; ?> KT | <?php echo $row['kamar_mandi']; ?> KM</div>
                                    </td>
                                    <td><div class="fw-bold text-success" style="font-size: 0.95rem;">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></div></td>
                                    <td>
                                        <span class="status-pill status-<?php echo strtolower($row['status']); ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <a href="edit_properti.php?id=<?php echo $row['id']; ?>" class="btn-action bg-warning text-white" title="Edit"><i class="fas fa-pen-nib"></i></a>
                                            <a href="hapus_properti.php?id=<?php echo $row['id']; ?>" class="btn-action bg-danger text-white" onclick="return confirm('Hapus permanen unit ini?')" title="Hapus"><i class="fas fa-trash-alt"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center py-5 text-muted small">Data properti masih kosong.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <footer class="mt-5 text-center text-muted" style="font-size: 0.75rem; letter-spacing: 1px;">
                &copy; <?php echo date('Y'); ?> <b>PT ILALANG ARSITEK</b> • Admin Control Panel
            </footer>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebarWrapper');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('show');
        overlay.classList.toggle('active');
        
        if(sidebar.classList.contains('show')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    }
</script>
</body>
</html>