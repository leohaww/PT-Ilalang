<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ilalang_property');

// Koneksi Database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

// Informasi Perusahaan
define('COMPANY_NAME', 'PT Ilalang Arsitek');
define('COMPANY_TAGLINE', 'Better Design, Better Value');
define('COMPANY_ADDRESS', 'Jl. Sulfat Agung IV No.11, Purwantoro, Kec. Blimbing, Kota Malang, Jawa Timur 65126');
define('COMPANY_PHONE', '0811 319 8800');
define('COMPANY_EMAIL', 'ilalang.corp@gmail.com');
define('COMPANY_INSTAGRAM', '@ilalang.architect');
define('COMPANY_WHATSAPP', '6281131988800');

// Base URL
define('BASE_URL', 'http://localhost/ilalang-property/');

// Admin URL
define('ADMIN_URL', BASE_URL . 'admin');

// Admin Functions
function require_admin() {
    session_start();
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: ' . ADMIN_URL . '/login.php');
        exit;
    }
}

function log_activity($activity) {
    // Simple activity logging - you can extend this to save to database
    $log_file = __DIR__ . '/../admin/logs/activity.log';
    $log_dir = dirname($log_file);

    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }

    $timestamp = date('Y-m-d H:i:s');
    $user = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Unknown';
    $log_entry = "[$timestamp] $user: $activity" . PHP_EOL;

    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function format_price($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}
?>
