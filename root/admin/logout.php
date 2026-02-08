<?php
// Memulai sesi
session_start();

// Menghapus semua data variabel sesi
$_SESSION = array();

// Jika ingin menghapus cookie sesi juga (opsional tapi lebih aman)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Menghancurkan sesi secara total
session_destroy();

// Mengalihkan pengguna kembali ke halaman login admin atau beranda website
header("Location: ../index.php");
exit;
?>