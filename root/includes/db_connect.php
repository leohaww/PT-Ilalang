<?php
/**
 * Konfigurasi Database & Global Settings
 * PT Ilalang Arsitek
 */

// 1. Pengaturan Database
$host     = "localhost";
$username = "root";
$password = "";
$database = "ilalang_property";

// 2. Membuat Koneksi dengan Mode Pelaporan Error yang Lebih Baik
// mysqli_report digunakan agar jika ada error query di file lain, PHP akan memberitahu detailnya
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($host, $username, $password, $database);
    
    // Set Charset ke UTF-8 agar karakter spesial (seperti simbol Rp atau m²) tampil sempurna
    mysqli_set_charset($conn, "utf8mb4");
    
} catch (mysqli_sql_exception $e) {
    // Jika koneksi gagal, tampilkan pesan yang lebih rapi tapi tetap informatif
    die("Koneksi database gagal. Silakan cek konfigurasi Anda: " . $e->getMessage());
}

// 3. Pengaturan Waktu & Lokasi
date_default_timezone_set('Asia/Jakarta');
setlocale(LC_MONETARY, 'id_ID'); // Berguna untuk format mata uang Rp otomatis nantinya

// 4. Definisi Konstanta Perusahaan
// Menggunakan 'defined' untuk mencegah error jika konstanta didefinisikan ulang
if (!defined('COMPANY_NAME'))     define('COMPANY_NAME', 'PT Ilalang Arsitek');
if (!defined('COMPANY_TAGLINE'))  define('COMPANY_TAGLINE', 'Modern & Elegant Architecture');
if (!defined('COMPANY_WHATSAPP')) define('COMPANY_WHATSAPP', '628123456789');
if (!defined('COMPANY_PHONE'))    define('COMPANY_PHONE', '0341-123456');

// 5. Base URL (Opsional tapi SANGAT membantu untuk urusan Path Gambar)
// Ini akan mendeteksi otomatis alamat website Anda (misal: http://localhost/Gen4/)
$base_url = "http://" . $_SERVER['HTTP_HOST'] . "/Gen4/";
if (!defined('BASE_URL')) define('BASE_URL', $base_url);

?>