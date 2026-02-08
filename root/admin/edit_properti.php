<?php
session_start();
include '../includes/db_connect.php';

// Proteksi Halaman
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// 1. Ambil Data Properti Berdasarkan ID
if (!isset($_GET['id'])) {
    header("Location: kelola_properti.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT * FROM properties WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan!");
}

// 2. Proses Update Data saat Form dikirim
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_properti']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tipe = mysqli_real_escape_string($conn, $_POST['tipe']);
    $harga = preg_replace("/[^0-9]/", "", $_POST['harga']); // Bersihkan format angka
    $lt = (int)$_POST['luas_tanah'];
    $lb = (int)$_POST['luas_bangunan'];
    $kt = (int)$_POST['kamar_tidur'];
    $km = (int)$_POST['kamar_mandi'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $featured = isset($_POST['featured']) ? 1 : 0;

    $query_update = "UPDATE properties SET 
        nama_properti = '$nama', 
        alamat = '$alamat', 
        tipe = '$tipe', 
        harga = '$harga', 
        luas_tanah = '$lt', 
        luas_bangunan = '$lb', 
        kamar_tidur = '$kt', 
        kamar_mandi = '$km', 
        status = '$status',
        featured = '$featured'
        WHERE id = '$id'";

    if (mysqli_query($conn, $query_update)) {
        $_SESSION['success'] = "Data properti berhasil diperbarui!";
        header("Location: kelola_properti.php");
        exit;
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Properti - Admin Ilalang</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { background: #f4f7f4; font-family: 'Inter', sans-serif; }
        .form-container { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border: 1px solid #eef2ee; }
        .btn-save { background: #2c5f2d; color: white; border: none; padding: 12px 35px; border-radius: 10px; font-weight: 600; transition: 0.3s; }
        .btn-save:hover { background: #1e411f; transform: translateY(-2px); color: white; }
        .form-label { color: #444; font-size: 0.9rem; }
        .form-control:focus, .form-select:focus { border-color: #2c5f2d; box-shadow: 0 0 0 0.25rem rgba(44, 95, 45, 0.1); }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <?php include 'includes/sidebar.php'; ?>
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 style="font-weight: 800; color: #2c5f2d; margin:0;">Edit Unit Properti</h2>
                    <p class="text-muted">Perbarui informasi detail unit hunian.</p>
                </div>
                <a href="kelola_properti.php" class="btn btn-outline-secondary px-4" style="border-radius: 10px;">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger border-0 shadow-sm mb-4">
                    <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Properti</label>
                                <input type="text" name="nama_properti" class="form-control form-control-lg" value="<?php echo htmlspecialchars($data['nama_properti']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="4" required><?php echo htmlspecialchars($data['alamat']); ?></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control form-control-lg" value="<?php echo $data['harga']; ?>" required>
                                <small class="text-muted">Masukkan angka saja tanpa titik/koma.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tipe Rumah</label>
                                <input type="text" name="tipe" class="form-control form-control-lg" placeholder="Contoh: 36, 45, 70" value="<?php echo htmlspecialchars($data['tipe']); ?>" required>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4" style="opacity: 0.1;">

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Luas Tanah (m²)</label>
                            <input type="number" name="luas_tanah" class="form-control" value="<?php echo $data['luas_tanah']; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Luas Bangunan (m²)</label>
                            <input type="number" name="luas_bangunan" class="form-control" value="<?php echo $data['luas_bangunan']; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Kamar Tidur</label>
                            <input type="number" name="kamar_tidur" class="form-control" value="<?php echo $data['kamar_tidur']; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Kamar Mandi</label>
                            <input type="number" name="kamar_mandi" class="form-control" value="<?php echo $data['kamar_mandi']; ?>">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Status Unit</label>
                            <select name="status" class="form-select form-select-lg">
                                <option value="tersedia" <?php echo ($data['status'] == 'tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                                <option value="booking" <?php echo ($data['status'] == 'booking') ? 'selected' : ''; ?>>Booking (Dipesan)</option>
                                <option value="terjual" <?php echo ($data['status'] == 'terjual') ? 'selected' : ''; ?>>Terjual</option>
                            </select>
                            <small class="text-muted">Status ini akan mempengaruhi label di halaman depan.</small>
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-center pt-4">
                            <div class="form-check form-switch card p-3 border-0 bg-light w-100">
                                <div class="d-flex align-items-center">
                                    <input class="form-check-input mt-0" type="checkbox" name="featured" id="featured" <?php echo ($data['featured'] == 1) ? 'checked' : ''; ?> style="width: 2.5em; height: 1.25em;">
                                    <label class="form-check-label fw-bold ms-3" for="featured">Tampilkan sebagai Unit Unggulan</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-5 border-top pt-4">
                        <button type="submit" name="update" class="btn-save">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>