<?php
require_once '../../includes/config.php';
require_admin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_properti = trim($_POST['nama_properti']);
    $tipe = trim($_POST['tipe']);
    $harga = (float)$_POST['harga'];
    $luas_tanah = (int)$_POST['luas_tanah'];
    $luas_bangunan = (int)$_POST['luas_bangunan'];
    $kamar_tidur = (int)$_POST['kamar_tidur'];
    $kamar_mandi = (int)$_POST['kamar_mandi'];
    $deskripsi = trim($_POST['deskripsi']);
    $alamat = trim($_POST['alamat']);
    $latitude = trim($_POST['latitude']);
    $longitude = trim($_POST['longitude']);
    $status = $_POST['status'];
    $featured = isset($_POST['featured']) ? 1 : 0;

    // Validate required fields
    if (empty($nama_properti) || empty($harga)) {
        $error = "Nama properti dan harga wajib diisi!";
    } else {
        // Insert property
        $stmt = $conn->prepare("INSERT INTO properties (nama_properti, tipe, harga, luas_tanah, luas_bangunan, kamar_tidur, kamar_mandi, deskripsi, alamat, latitude, longitude, status, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssddddisssssdi", $nama_properti, $tipe, $harga, $luas_tanah, $luas_bangunan, $kamar_tidur, $kamar_mandi, $deskripsi, $alamat, $latitude, $longitude, $status, $featured);

        if ($stmt->execute()) {
            $property_id = $conn->insert_id;

            // Handle photo uploads
            if (!empty($_FILES['photos']['name'][0])) {
                $upload_dir = '../../uploads/';

                foreach ($_FILES['photos']['tmp_name'] as $key => $tmp_name) {
                    if (!empty($_FILES['photos']['name'][$key])) {
                        $file_name = $_FILES['photos']['name'][$key];
                        $file_tmp = $_FILES['photos']['tmp_name'][$key];
                        $file_size = $_FILES['photos']['size'][$key];

                        // Generate unique filename
                        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                        $new_filename = 'property_' . $property_id . '_' . time() . '_' . $key . '.' . $file_ext;
                        $upload_path = $upload_dir . $new_filename;

                        // Check file type
                        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
                        if (!in_array($file_ext, $allowed_types)) {
                            continue; // Skip invalid file types
                        }

                        // Check file size (max 5MB)
                        if ($file_size > 5 * 1024 * 1024) {
                            continue; // Skip large files
                        }

                        // Move uploaded file
                        if (move_uploaded_file($file_tmp, $upload_path)) {
                            // Determine if this is primary image
                            $is_primary = (isset($_POST['primary_photo']) && $_POST['primary_photo'] == $key) ? 1 : 0;

                            // Insert into database
                            $caption = isset($_POST['photo_captions'][$key]) ? trim($_POST['photo_captions'][$key]) : '';
                            $stmt_img = $conn->prepare("INSERT INTO property_images (property_id, image_path, is_primary, caption) VALUES (?, ?, ?, ?)");
                            $stmt_img->bind_param("isis", $property_id, $new_filename, $is_primary, $caption);
                            $stmt_img->execute();
                            $stmt_img->close();
                        }
                    }
                }
            }

            log_activity("Menambah properti baru: $nama_properti");
            redirect(ADMIN_URL . '/pages/properties.php?success=added');
        } else {
            $error = "Gagal menambah properti: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Properti - Admin Panel</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <style>
        .photo-upload-section {
            margin-top: 20px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: #f9f9f9;
        }
        .photo-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            padding: 10px;
            background: white;
            border-radius: 5px;
        }
        .photo-item input[type="file"] {
            flex: 1;
            margin-right: 10px;
        }
        .photo-item input[type="text"] {
            flex: 1;
            margin-right: 10px;
        }
        .add-photo-btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 3px;
            cursor: pointer;
            margin-top: 10px;
        }
        .remove-photo-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <?php include '../includes/sidebar.php'; ?>

        <div class="admin-main">
            <?php include '../includes/header.php'; ?>

            <div class="admin-content">
                <div class="page-title">
                    <h1>Tambah Properti Baru</h1>
                    <a href="properties.php" class="btn btn-secondary">← Kembali</a>
                </div>

                <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
                <?php endif; ?>

                <div class="content-box">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-section">
                            <h3>Informasi Dasar</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nama_properti">Nama Properti *</label>
                                    <input type="text" id="nama_properti" name="nama_properti" required>
                                </div>
                                <div class="form-group">
                                    <label for="tipe">Tipe</label>
                                    <input type="text" id="tipe" name="tipe" placeholder="Contoh: Type 45/72">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="harga">Harga (Rp) *</label>
                                    <input type="number" id="harga" name="harga" min="0" step="1000000" required>
                                </div>
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select id="status" name="status">
                                        <option value="tersedia">Tersedia</option>
                                        <option value="booking">Booking</option>
                                        <option value="terjual">Terjual</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="featured" value="1"> Tandai sebagai properti unggulan
                                </label>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Spesifikasi</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="luas_tanah">Luas Tanah (m²)</label>
                                    <input type="number" id="luas_tanah" name="luas_tanah" min="0">
                                </div>
                                <div class="form-group">
                                    <label for="luas_bangunan">Luas Bangunan (m²)</label>
                                    <input type="number" id="luas_bangunan" name="luas_bangunan" min="0">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="kamar_tidur">Kamar Tidur</label>
                                    <input type="number" id="kamar_tidur" name="kamar_tidur" min="0">
                                </div>
                                <div class="form-group">
                                    <label for="kamar_mandi">Kamar Mandi</label>
                                    <input type="number" id="kamar_mandi" name="kamar_mandi" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Lokasi</h3>
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea id="alamat" name="alamat" rows="3"></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="latitude">Latitude</label>
                                    <input type="text" id="latitude" name="latitude" placeholder="-7.7956">
                                </div>
                                <div class="form-group">
                                    <label for="longitude">Longitude</label>
                                    <input type="text" id="longitude" name="longitude" placeholder="110.3695">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Deskripsi</h3>
                            <div class="form-group">
                                <label for="deskripsi">Deskripsi Properti</label>
                                <textarea id="deskripsi" name="deskripsi" rows="5"></textarea>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Foto Properti</h3>
                            <div class="photo-upload-section">
                                <h4>Upload Foto</h4>
                                <p class="form-help">Upload foto properti secara manual. Pilih file gambar (JPG, PNG, GIF) maksimal 5MB per file.</p>

                                <div id="photo-upload-section">
                                    <div class="photo-item">
                                        <input type="file" name="photos[]" accept="image/*" required>
                                        <input type="text" name="photo_captions[]" placeholder="Caption foto (opsional)">
                                        <input type="radio" name="primary_photo" value="0" checked> Primary
                                        <button type="button" class="remove-photo-btn" onclick="removePhoto(this)">Hapus</button>
                                    </div>
                                </div>

                                <button type="button" class="add-photo-btn" onclick="addPhoto()">+ Tambah Foto</button>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Simpan Properti</button>
                            <a href="properties.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/js/admin.js"></script>
    <script>
        let photoCount = 1;

        function addPhoto() {
            photoCount++;
            const photoSection = document.getElementById('photo-upload-section');
            const photoItem = document.createElement('div');
            photoItem.className = 'photo-item';
            photoItem.innerHTML = `
                <input type="file" name="photos[]" accept="image/*">
                <input type="text" name="photo_captions[]" placeholder="Caption foto (opsional)">
                <input type="radio" name="primary_photo" value="${photoCount-1}"> Primary
                <button type="button" class="remove-photo-btn" onclick="removePhoto(this)">Hapus</button>
            `;
            photoSection.appendChild(photoItem);
        }

        function removePhoto(button) {
            if (document.querySelectorAll('.photo-item').length > 1) {
                button.parentElement.remove();
            } else {
                alert('Minimal harus ada 1 foto!');
            }
        }
    </script>
</body>
</html>
