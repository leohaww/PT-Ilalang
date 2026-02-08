<?php
// Connect without selecting database first
$conn = mysqli_connect('localhost', 'root', '');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if it doesn't exist
$db_name = 'ilalang_property';
if (mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $db_name")) {
    echo "Database '$db_name' created or already exists.\n";
} else {
    echo "Error creating database: " . mysqli_error($conn) . "\n";
}

// Select the database
mysqli_select_db($conn, $db_name);

// Execute CREATE TABLE statements first
$create_statements = [
    "CREATE TABLE IF NOT EXISTS properties (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_properti VARCHAR(255) NOT NULL,
        tipe VARCHAR(100),
        harga DECIMAL(15,2) NOT NULL,
        luas_tanah INT,
        luas_bangunan INT,
        kamar_tidur INT,
        kamar_mandi INT,
        deskripsi TEXT,
        alamat VARCHAR(255),
        latitude VARCHAR(50),
        longitude VARCHAR(50),
        status ENUM('tersedia', 'booking', 'terjual') DEFAULT 'tersedia',
        featured TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",

    "CREATE TABLE IF NOT EXISTS property_images (
        id INT AUTO_INCREMENT PRIMARY KEY,
        property_id INT NOT NULL,
        image_path VARCHAR(255) NOT NULL,
        is_primary TINYINT(1) DEFAULT 0,
        caption VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
    )",

    "CREATE TABLE IF NOT EXISTS facilities (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_fasilitas VARCHAR(100) NOT NULL,
        icon VARCHAR(50)
    )",

    "CREATE TABLE IF NOT EXISTS property_facilities (
        id INT AUTO_INCREMENT PRIMARY KEY,
        property_id INT NOT NULL,
        facility_id INT NOT NULL,
        FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
        FOREIGN KEY (facility_id) REFERENCES facilities(id) ON DELETE CASCADE
    )",

    "CREATE TABLE IF NOT EXISTS testimonials (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        jabatan VARCHAR(100),
        foto VARCHAR(255),
        testimoni TEXT NOT NULL,
        rating INT DEFAULT 5,
        status ENUM('approved', 'pending', 'rejected') DEFAULT 'approved',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",

    "CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        property_id INT,
        nama VARCHAR(100) NOT NULL,
        email VARCHAR(100),
        telepon VARCHAR(20) NOT NULL,
        pesan TEXT,
        status ENUM('baru', 'diproses', 'selesai') DEFAULT 'baru',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE SET NULL
    )",

    "CREATE TABLE IF NOT EXISTS articles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        judul VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL UNIQUE,
        konten TEXT NOT NULL,
        gambar VARCHAR(255),
        kategori VARCHAR(50),
        views INT DEFAULT 0,
        is_published TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",

    "CREATE TABLE IF NOT EXISTS progress (
        id INT AUTO_INCREMENT PRIMARY KEY,
        judul VARCHAR(255) NOT NULL,
        deskripsi TEXT,
        tanggal DATE,
        gambar VARCHAR(255),
        persentase INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

$success_count = 0;
$error_count = 0;

foreach ($create_statements as $statement) {
    if (mysqli_query($conn, $statement)) {
        $success_count++;
    } else {
        echo "Error creating table: " . mysqli_error($conn) . "\n";
        $error_count++;
    }
}

// Execute INSERT statements
$insert_statements = [
    "INSERT INTO facilities (nama_fasilitas, icon) VALUES
    ('Carport', 'fa-car'),
    ('Taman', 'fa-tree'),
    ('Mushola', 'fa-mosque'),
    ('Security 24 Jam', 'fa-shield-alt'),
    ('Listrik', 'fa-plug'),
    ('Air PDAM', 'fa-tint'),
    ('Akses Jalan Lebar', 'fa-road'),
    ('Dekat Sekolah', 'fa-school'),
    ('Dekat Rumah Sakit', 'fa-hospital'),
    ('Dekat Pasar', 'fa-shopping-cart')",

    "INSERT INTO properties (nama_properti, tipe, harga, luas_tanah, luas_bangunan, kamar_tidur, kamar_mandi, alamat, deskripsi, status, featured) VALUES
    ('Ilalang Residence Type A', 'Type 45/72', 450000000, 72, 45, 2, 1, 'Jl. Sulfat Agung, Malang', 'Rumah minimalis modern dengan desain elegan, cocok untuk keluarga muda. Dilengkapi dengan carport dan taman depan.', 'tersedia', 1),
    ('Ilalang Residence Type B', 'Type 60/90', 650000000, 90, 60, 3, 2, 'Jl. Sulfat Agung, Malang', 'Rumah dengan ruangan lebih luas, desain kontemporer dengan material berkualitas tinggi.', 'tersedia', 1),
    ('Ilalang Residence Type C', 'Type 70/120', 850000000, 120, 70, 3, 2, 'Jl. Sulfat Agung, Malang', 'Rumah premium dengan taman luas, desain mewah dan fasilitas lengkap.', 'tersedia', 1)",

    "INSERT INTO testimonials (nama, jabatan, testimoni, rating) VALUES
    ('Budi Santoso', 'Pengusaha', 'Sangat puas dengan pelayanan PT Ilalang Arsitek. Rumah yang dibangun sesuai harapan dengan kualitas terbaik.', 5),
    ('Siti Aminah', 'Ibu Rumah Tangga', 'Desain rumahnya cantik dan fungsional. Tim arsitek sangat profesional dan membantu!', 5),
    ('Ahmad Wijaya', 'Karyawan Swasta', 'Proses pembelian mudah, harga terjangkau, dan hasil memuaskan. Recommended!', 5)",

    "INSERT INTO articles (judul, slug, konten, kategori, is_published) VALUES
    ('Tips Memilih Rumah Pertama', 'tips-memilih-rumah-pertama', '<p>Membeli rumah pertama adalah keputusan penting dalam hidup. Berikut tips yang perlu diperhatikan...</p>', 'Tips', 1),
    ('Cara Mengajukan KPR dengan Mudah', 'cara-mengajukan-kpr', '<p>KPR (Kredit Pemilikan Rumah) adalah solusi bagi Anda yang ingin memiliki rumah. Simak panduan lengkapnya...</p>', 'Panduan', 1),
    ('Investasi Properti di Tahun 2025', 'investasi-properti-2025', '<p>Properti tetap menjadi investasi menarik. Berikut analisis dan tips investasi properti...</p>', 'Investasi', 1)"
];

foreach ($insert_statements as $statement) {
    if (mysqli_query($conn, $statement)) {
        $success_count++;
    } else {
        echo "Error inserting data: " . mysqli_error($conn) . "\n";
        $error_count++;
    }
}

echo "Database setup completed!\n";
echo "Successful statements: $success_count\n";
echo "Errors: $error_count\n";

mysqli_close($conn);
?>
