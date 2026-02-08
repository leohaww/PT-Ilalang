<?php
require_once '../../includes/config.php';
require_admin();

$id = (int)$_GET['id'];

// Get property data
$property = $conn->query("SELECT * FROM properties WHERE id = $id")->fetch_assoc();
if (!$property) {
    redirect(ADMIN_URL . '/pages/properties.php?error=notfound');
}

// Get existing images
$images = $conn->query("SELECT * FROM property_images WHERE property_id = $id ORDER BY is_primary DESC, id");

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
        // Update property
        $stmt = $conn->prepare("UPDATE properties SET nama_properti=?, tipe=?, harga=?, luas_tanah=?, luas_bangunan=?, kamar_tidur=?, kamar_mandi=?, deskripsi=?, alamat=?, latitude=?, longitude=?, status=?, featured=? WHERE id=?");
        $stmt->bind_param("ssddddisssssdi", $nama_properti, $tipe, $harga, $luas_tanah, $luas_bangunan, $kamar_tidur, $kamar_mandi, $deskripsi, $alamat, $latitude, $longitude, $status, $featured, $id);

        if ($stmt->execute()) {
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
                        $new_filename = 'property_' . $id . '_' . time() . '_' . $key . '.' . $file_ext;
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
                            if ($is_primary) {
                                // Reset other primary images
                                $conn->query("UPDATE property_images SET is_primary = 0 WHERE property_id = $id");
                            }

                            // Insert into database
                            $caption = isset($_POST['photo_captions'][$key]) ? trim($_POST['photo_captions'][$key]) : '';
                            $stmt_img = $conn->prepare("INSERT INTO property_images (property_id, image_path, is_primary, caption) VALUES (?, ?, ?, ?)");
                            $stmt_img->bind_param("isis", $id, $new_filename, $is_primary, $caption);
                            $stmt_img->execute();
                            $stmt_img->close();
                        }
                    }
                }
            }

            // Handle primary photo change for existing images
            if (isset($_POST['existing_primary'])) {
                $conn->query("UPDATE property_images SET is_primary = 0 WHERE property_id = $id");
                $primary_id = (int)$_POST['existing_primary'];
                $conn->query("UPDATE property_images SET is_primary = 1 WHERE id = $primary_id AND property_id = $id");
            }

            // Handle image deletions
            if (isset($_POST['delete_images'])) {
                foreach ($_POST['delete_images'] as $image_id) {
                    $image_id = (int)$image_id;
                    $img_data = $conn->query("SELECT image_path FROM property_images WHERE id = $image_id AND property_id = $id")->fetch_assoc();
                    if ($img_data) {
                        // Delete file
                        if (file_exists('../../uploads/' . $img_data['image_path'])) {
                            unlink('../../uploads/' . $img_data['image_path']);
                        }
                        // Delete from database
                        $conn->query("DELETE FROM property_images WHERE id = $image_id AND property_id = $id");
                    }
                }
            }

            log_activity("Mengedit properti: $nama_properti");
            redirect(ADMIN_URL . '/pages/property-edit.php?id=' . $id . '&success=updated');
        } else {
            $error = "Gagal mengupdate properti: " . $conn->error;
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
    <title>Edit Properti - Admin Panel</title>
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <style>
        .photo-upload-section {
            margin-top: 20px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: #f9f9f9;
        }
        .existing-photo {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            padding: 10px;
            background: white;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .existing-photo img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            margin-right: 15px;
            border-radius: 3px;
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
                    <h1>Edit Properti: <?php echo htmlspecialchars($property['nama_properti']); ?></h1>
                    <a href="properties.php" class="btn btn-secondary">← Kembali</a>
                </div>

                <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    Properti berhasil diupdate!
                </div>
                <?php endif; ?>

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
                                    <input type="text" id="nama_properti" name="nama_properti" value="<?php echo htmlspecialchars($property['nama_properti']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="tipe">Tipe</label>
                                    <input type="text" id="tipe" name="tipe" value="<?php echo htmlspecialchars($property['tipe']); ?>" placeholder="Contoh: Type 45/72">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="harga">Harga (Rp) *</label>
                                    <input type="number" id="harga" name="harga" value="<?php echo $property['harga']; ?>" min="0" step="1000000" required>
                                </div>
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select id="status" name="status">
                                        <option value="tersedia" <?php echo $property['status'] == 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                                        <option value="booking" <?php echo $property['status'] == 'booking' ? 'selected' : ''; ?>>Booking</option>
                                        <option value="terjual" <?php echo $property['status'] == 'terjual' ? 'selected' : ''; ?>>Terjual</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="featured" value="1" <?php echo $property['featured'] ? 'checked' : ''; ?>> Tandai sebagai properti unggulan
                                </label>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Spesifikasi</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="luas_tanah">Luas Tanah (m²)</label>
                                    <input type="number" id="luas_tanah" name="luas_tanah" value="<?php echo $property['luas_tanah']; ?>" min="0">
                                </div>
                                <div class="form-group">
                                    <label for="luas_bangunan">Luas Bangunan (m²)</label>
                                    <input type="number" id="luas_bangunan" name="luas_bangunan" value="<?php echo $property['luas_bangunan']; ?>" min="0">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="kamar_tidur">Kamar Tidur</label>
                                    <input type="number" id="kamar_tidur" name="kamar_tidur" value="<?php echo $property['kamar_tidur']; ?>" min="0">
                                </div>
                                <div class="form-group">
                                    <label for="kamar_mandi">Kamar Mandi</label>
                                    <input type="number" id="kamar_mandi" name="kamar_mandi" value="<?php echo $property['kamar_mandi']; ?>" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Lokasi</h3>
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <textarea id="alamat" name="alamat" rows="3"><?php echo htmlspecialchars($property['alamat']); ?></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="latitude">Latitude</label>
                                    <input type="text" id="latitude" name="latitude" value="<?php echo htmlspecialchars($property['latitude']); ?>" placeholder="-7.7956">
                                </div>
                                <div class="form-group">
                                    <label for="longitude">Longitude</label>
                                    <input type="text" id="longitude" name="longitude" value="<?php echo htmlspecialchars($property['longitude']); ?>" placeholder="110.3695">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Deskripsi</h3>
                            <div class="form-group">
                                <label for="deskripsi">Deskripsi Properti</label>
                                <textarea id="deskripsi" name="deskripsi" rows="5"><?php echo htmlspecialchars($property['deskripsi']); ?></textarea>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Foto Properti</h3>

                            <!-- Existing Photos -->
                            <?php if ($images->num_rows > 0): ?>
                            <div class="photo-upload-section">
                                <h4>Foto yang Ada</h4>
                                <?php while($img = $images->fetch_assoc()): ?>
                                <div class="existing-photo">
                                    <img src="../../uploads/<?php echo htmlspecialchars($img['image_path']); ?>" alt="Property photo">
                                    <div style="flex: 1;">
                                        <strong><?php echo htmlspecialchars($img['caption'] ?: 'Tanpa caption'); ?></strong>
                                        <?php if($img['is_primary']): ?>
                                            <span style="color: #007bff; font-weight: bold;">(Primary)</span>
                                        <?php endif; ?>
                                    </div>
                                    <label style="margin-right: 10px;">
                                        <input type="radio" name="existing_primary" value="<?php echo $img['id']; ?>" <?php echo $img['is_primary'] ? 'checked' : ''; ?>> Set as Primary
                                    </label>
                                    <label>
                                        <input type="checkbox" name="delete_images[]" value="<?php echo $img['id']; ?>"> Hapus
                                    </label>
                                </div>
                                <?php endwhile; ?>
                            </div>
                            <?php endif; ?>

                            <!-- Upload New Photos -->
                            <div class="photo-upload-section">
                                <h4>Tambah Foto Baru</h4>
                                <p class="form-help">Upload foto properti secara manual. Pilih file gambar (JPG, PNG, GIF) maksimal 5MB per file.</p>

                                <div id="photo-upload-section">
                                    <div class="photo-item">
                                        <input type="file" name="photos[]" accept="image/*">
                                        <input type="text" name="photo_captions[]" placeholder="Caption foto (opsional)">
                                        <input type="radio" name="primary_photo" value="0"> Primary
                                        <button type="button" class="remove-photo-btn" onclick="removePhoto(this)">Hapus</button>
                                    </div>
                                </div>

                                <button type="button" class="add-photo-btn" onclick="addPhoto()">+ Tambah Foto</button>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Update Properti</button>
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
