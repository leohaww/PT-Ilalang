<?php 
session_start();
include '../includes/db_connect.php'; 

// Proteksi Halaman
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// Logika untuk Update Status Testimoni (Approve/Reject)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = ($_GET['action'] == 'approve') ? 'approved' : 'pending';
    
    $update = mysqli_query($conn, "UPDATE testimonials SET status = '$status' WHERE id = $id");
    if ($update) {
        $_SESSION['success'] = "Status testimoni berhasil diperbarui!";
    }
    header("Location: testimoni.php");
    exit;
}

// Logika Hapus Testimoni
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM testimonials WHERE id = $id");
    $_SESSION['success'] = "Testimoni telah dihapus!";
    header("Location: testimoni.php");
    exit;
}

// Ambil semua data testimoni
$query = "SELECT * FROM testimonials ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Testimoni - Admin Ilalang</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #2c5f2d;
            --dark-green: #1a3a1b;
            --sidebar-width: 280px;
        }
        body { background: #f4f7f4; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .table-container { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .badge-approved { background: #e8f5e9; color: #2e7d32; }
        .badge-pending { background: #fff3e0; color: #ef6c00; }
        .btn-action { width: 35px; height: 35px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.3s; }

        /* --- SIDEBAR MOBILE LOGIC --- */
        .mobile-header { 
            display: none; 
            background: var(--primary-green); 
            padding: 15px 20px; 
            color: white; 
            position: sticky; 
            top: 0; 
            z-index: 1000;
            backdrop-filter: blur(10px);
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
            }
            .overlay.active { display: block; }
            .main-content { padding: 20px !important; }
        }
    </style>
</head>
<body>

<div class="mobile-header shadow-sm">
    <div class="d-flex align-items-center">
        <button class="btn text-white p-0 me-3" onclick="toggleSidebar()">
            <i class="fas fa-align-left fa-lg"></i>
        </button>
        <span class="fw-bold small">ILALANG ADMIN</span>
    </div>
    <i class="fas fa-user-circle fa-lg"></i>
</div>

<div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2" id="sidebarWrapper">
            <?php include 'includes/sidebar.php'; ?>
        </div>

        <div class="col-md-10 p-4 main-content">
            <h2 class="mb-4" style="font-weight: 800; color: #2c5f2d;">Kelola Testimoni Pelanggan</h2>

            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
                    <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Klien</th>
                                <th>Pesan Testimoni</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($result) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo htmlspecialchars($row['nama_klien']); ?></td>
                                    <td class="text-muted" style="max-width: 400px;"><?php echo htmlspecialchars($row['pesan']); ?></td>
                                    <td>
                                        <span class="badge rounded-pill <?php echo ($row['status'] == 'approved') ? 'badge-approved' : 'badge-pending'; ?>">
                                            <?php echo strtoupper($row['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <?php if($row['status'] == 'pending'): ?>
                                                <a href="testimoni.php?action=approve&id=<?php echo $row['id']; ?>" class="btn-action bg-success text-white" title="Setujui">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="testimoni.php?action=reject&id=<?php echo $row['id']; ?>" class="btn-action bg-secondary text-white" title="Batalkan Persetujuan">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <a href="testimoni.php?delete=<?php echo $row['id']; ?>" class="btn-action bg-danger text-white" title="Hapus" onclick="return confirm('Hapus testimoni ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">Belum ada testimoni masuk.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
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
        
        // Mencegah scroll pada body saat menu terbuka
        if(sidebar.classList.contains('show')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    }
</script>
</body>
</html>