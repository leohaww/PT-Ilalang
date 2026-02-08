<?php
session_start();
include '../includes/db_connect.php';

// 1. Proteksi Halaman: Pastikan hanya admin yang bisa menghapus
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// 2. Cek apakah ada ID yang dikirim melalui URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 3. Ambil nama file gambar sebelum data di database dihapus
    // Ini penting agar file gambar di folder 'uploads' juga ikut terhapus (biar tidak nyampah)
    $query_img = "SELECT image_path FROM property_images WHERE property_id = '$id'";
    $result_img = mysqli_query($conn, $query_img);

    while ($img = mysqli_fetch_assoc($result_img)) {
        $file_path = "../uploads/properties/" . $img['image_path'];
        if (file_exists($file_path)) {
            unlink($file_path); // Menghapus file fisik dari folder
        }
    }

    // 4. Hapus data dari database
    // Karena kita pakai 'ON DELETE CASCADE' di SQL kemarin, 
    // menghapus di tabel properties akan otomatis menghapus di tabel property_images.
    $query_delete = "DELETE FROM properties WHERE id = '$id'";

    if (mysqli_query($conn, $query_delete)) {
        $_SESSION['success'] = "Properti dan gambar terkait berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus properti: " . mysqli_error($conn);
    }
} else {
    $_SESSION['error'] = "ID Properti tidak ditemukan.";
}

// 5. Kembalikan ke halaman kelola_properti
header("Location: kelola_properti.php");
exit;
?>