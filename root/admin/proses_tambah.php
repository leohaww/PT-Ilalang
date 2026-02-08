<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Sanitasi Data Text
    $nama          = mysqli_real_escape_string($conn, $_POST['nama_properti']);
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tipe          = mysqli_real_escape_string($conn, $_POST['tipe']);
    $harga         = preg_replace("/[^0-9]/", "", $_POST['harga']);
    $luas_tanah    = (int)$_POST['luas_tanah'];
    $luas_bangunan = (int)$_POST['luas_bangunan'];
    $kamar_tidur   = (int)$_POST['kamar_tidur'];
    $kamar_mandi   = (int)$_POST['kamar_mandi'];
    $deskripsi     = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $featured      = isset($_POST['featured']) ? 1 : 0;
    $status        = mysqli_real_escape_string($conn, $_POST['status']);

    $target_dir    = "../assets/images/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

    // 2. Simpan Data Properti Terlebih Dahulu
    $query = "INSERT INTO properties (nama_properti, alamat, tipe, harga, luas_tanah, luas_bangunan, kamar_tidur, kamar_mandi, deskripsi, featured, status) 
              VALUES ('$nama', '$alamat', '$tipe', '$harga', '$luas_tanah', '$luas_bangunan', '$kamar_tidur', '$kamar_mandi', '$deskripsi', '$featured', '$status')";

    if (mysqli_query($conn, $query)) {
        $property_id = mysqli_insert_id($conn);

        // --- FUNGSI PROSES UPLOAD GAMBAR ---
        function uploadFotoProperti($conn, $property_id, $file_input, $prefix, $is_primary, $target_dir) {
            if (!empty($_FILES[$file_input]['name'])) {
                $ext = strtolower(pathinfo($_FILES[$file_input]['name'], PATHINFO_EXTENSION));
                $new_name = $prefix . "_" . $property_id . "_" . bin2hex(random_bytes(4)) . "_" . time() . "." . $ext;
                
                if (move_uploaded_file($_FILES[$file_input]['tmp_name'], $target_dir . $new_name)) {
                    mysqli_query($conn, "INSERT INTO property_images (property_id, image_path, is_primary) VALUES ('$property_id', '$new_name', '$is_primary')");
                }
            }
        }

        // 3. Eksekusi Upload Foto Utama
        uploadFotoProperti($conn, $property_id, 'image_primary', 'main', 1, $target_dir);

        // 4. Eksekusi Upload Foto Interior (Sesuai name di form admin)
        uploadFotoProperti($conn, $property_id, 'interior_tamu', 'int_tamu', 0, $target_dir);
        uploadFotoProperti($conn, $property_id, 'interior_dapur', 'int_dapur', 0, $target_dir);
        uploadFotoProperti($conn, $property_id, 'interior_mandi', 'int_mandi', 0, $target_dir);

        $_SESSION['success'] = "Properti dan semua foto interior berhasil diterbitkan!";
        header("Location: kelola_properti.php");
    } else {
        $_SESSION['error'] = "Gagal simpan data: " . mysqli_error($conn);
        header("Location: tambah_properti.php");
    }
    exit;
}