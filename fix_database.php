<?php
include 'includes/config.php';

echo "Fixing database schema and inserting sample data...\n";

// Disable foreign key checks to allow dropping tables
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

// Drop tables in reverse dependency order
$drop_tables = [
    "DROP TABLE IF EXISTS property_facilities",
    "DROP TABLE IF EXISTS property_images",
    "DROP TABLE IF EXISTS bookings",
    "DROP TABLE IF EXISTS properties",
    "DROP TABLE IF EXISTS categories",
    "DROP TABLE IF EXISTS facilities",
    "DROP TABLE IF EXISTS testimonials",
    "DROP TABLE IF EXISTS articles",
    "DROP TABLE IF EXISTS progress"
];

foreach ($drop_tables as $drop) {
    mysqli_query($conn, $drop);
}

// Re-enable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

// Create categories table
$create_categories = "CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $create_categories)) {
    echo "Categories table created.\n";
} else {
    echo "Error creating categories table: " . mysqli_error($conn) . "\n";
}

// Create properties table with correct schema
$create_properties = "CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    category_id INT,
    price DECIMAL(15,2) NOT NULL,
    land_area INT,
    building_area INT,
    bedrooms INT,
    bathrooms INT,
    address VARCHAR(255),
    description TEXT,
    latitude VARCHAR(50),
    longitude VARCHAR(50),
    status ENUM('tersedia', 'booking', 'terjual') DEFAULT 'tersedia',
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
)";

if (mysqli_query($conn, $create_properties)) {
    echo "Properties table created.\n";
} else {
    echo "Error creating properties table: " . mysqli_error($conn) . "\n";
}

// Create property_images table
$create_images = "CREATE TABLE property_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) DEFAULT 0,
    caption VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $create_images)) {
    echo "Property images table created.\n";
} else {
    echo "Error creating property images table: " . mysqli_error($conn) . "\n";
}

// Create facilities table
$create_facilities = "CREATE TABLE facilities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_fasilitas VARCHAR(100) NOT NULL,
    icon VARCHAR(50)
)";

if (mysqli_query($conn, $create_facilities)) {
    echo "Facilities table created.\n";
} else {
    echo "Error creating facilities table: " . mysqli_error($conn) . "\n";
}

// Create property_facilities table
$create_property_facilities = "CREATE TABLE property_facilities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    facility_id INT NOT NULL,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (facility_id) REFERENCES facilities(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $create_property_facilities)) {
    echo "Property facilities table created.\n";
} else {
    echo "Error creating property facilities table: " . mysqli_error($conn) . "\n";
}

// Insert categories
$insert_categories = "INSERT INTO categories (name, slug, description) VALUES
('Ilalang Residence', 'ilalang-residence', 'Perumahan berkualitas dari PT Ilalang Arsitek')";

if (mysqli_query($conn, $insert_categories)) {
    echo "Categories inserted.\n";
} else {
    echo "Error inserting categories: " . mysqli_error($conn) . "\n";
}

// Insert facilities
$insert_facilities = "INSERT INTO facilities (nama_fasilitas, icon) VALUES
('Carport', 'fa-car'),
('Taman', 'fa-tree'),
('Mushola', 'fa-mosque'),
('Security 24 Jam', 'fa-shield-alt'),
('Listrik', 'fa-plug'),
('Air PDAM', 'fa-tint'),
('Akses Jalan Lebar', 'fa-road'),
('Dekat Sekolah', 'fa-school'),
('Dekat Rumah Sakit', 'fa-hospital'),
('Dekat Pasar', 'fa-shopping-cart')";

if (mysqli_query($conn, $insert_facilities)) {
    echo "Facilities inserted.\n";
} else {
    echo "Error inserting facilities: " . mysqli_error($conn) . "\n";
}

// Insert properties
$insert_properties = "INSERT INTO properties (title, slug, category_id, price, land_area, building_area, bedrooms, bathrooms, address, description, status, featured) VALUES
('Ilalang Residence Type A', 'ilalang-residence-type-a', 1, 450000000, 72, 45, 2, 1, 'Jl. Sulfat Agung, Malang', 'Rumah minimalis modern dengan desain elegan, cocok untuk keluarga muda. Dilengkapi dengan carport dan taman depan.', 'tersedia', 1),
('Ilalang Residence Type B', 'ilalang-residence-type-b', 1, 650000000, 90, 60, 3, 2, 'Jl. Sulfat Agung, Malang', 'Rumah dengan ruangan lebih luas, desain kontemporer dengan material berkualitas tinggi.', 'tersedia', 1),
('Ilalang Residence Type C', 'ilalang-residence-type-c', 1, 850000000, 120, 70, 3, 2, 'Jl. Sulfat Agung, Malang', 'Rumah premium dengan taman luas, desain mewah dan fasilitas lengkap.', 'tersedia', 1)";

if (mysqli_query($conn, $insert_properties)) {
    echo "Properties inserted.\n";
} else {
    echo "Error inserting properties: " . mysqli_error($conn) . "\n";
}

// Insert property images
$insert_images = "INSERT INTO property_images (property_id, image_path, is_primary, caption) VALUES
(1, 'assets/images/property-1.jpg', 1, 'Tampak depan Type A'),
(1, 'assets/images/property-1-2.jpg', 0, 'Ruang tamu Type A'),
(2, 'assets/images/property-2.jpg', 1, 'Tampak depan Type B'),
(2, 'assets/images/property-2-2.jpg', 0, 'Kamar tidur Type B'),
(3, 'assets/images/property-3.jpg', 1, 'Tampak depan Type C'),
(3, 'assets/images/property-3-2.jpg', 0, 'Taman Type C')";

if (mysqli_query($conn, $insert_images)) {
    echo "Property images inserted.\n";
} else {
    echo "Error inserting property images: " . mysqli_error($conn) . "\n";
}

// Insert testimonials (keep existing table structure)
$insert_testimonials = "INSERT INTO testimonials (nama, jabatan, testimoni, rating) VALUES
('Budi Santoso', 'Pengusaha', 'Sangat puas dengan pelayanan PT Ilalang Arsitek. Rumah yang dibangun sesuai harapan dengan kualitas terbaik.', 5),
('Siti Aminah', 'Ibu Rumah Tangga', 'Desain rumahnya cantik dan fungsional. Tim arsitek sangat profesional dan membantu!', 5),
('Ahmad Wijaya', 'Karyawan Swasta', 'Proses pembelian mudah, harga terjangkau, dan hasil memuaskan. Recommended!', 5)";

if (mysqli_query($conn, $insert_testimonials)) {
    echo "Testimonials inserted.\n";
} else {
    echo "Error inserting testimonials: " . mysqli_error($conn) . "\n";
}

// Insert articles (keep existing table structure)
$insert_articles = "INSERT INTO articles (judul, slug, konten, kategori, is_published) VALUES
('Tips Memilih Rumah Pertama', 'tips-memilih-rumah-pertama', '<p>Membeli rumah pertama adalah keputusan penting dalam hidup. Berikut tips yang perlu diperhatikan...</p>', 'Tips', 1),
('Cara Mengajukan KPR dengan Mudah', 'cara-mengajukan-kpr', '<p>KPR (Kredit Pemilikan Rumah) adalah solusi bagi Anda yang ingin memiliki rumah. Simak panduan lengkapnya...</p>', 'Panduan', 1),
('Investasi Properti di Tahun 2025', 'investasi-properti-2025', '<p>Properti tetap menjadi investasi menarik. Berikut analisis dan tips investasi properti...</p>', 'Investasi', 1)";

if (mysqli_query($conn, $insert_articles)) {
    echo "Articles inserted.\n";
} else {
    echo "Error inserting articles: " . mysqli_error($conn) . "\n";
}

echo "Database fix completed!\n";

// Check final counts
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM properties");
$count = mysqli_fetch_assoc($result)['count'];
echo "Total properties: $count\n";

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM property_images");
$count = mysqli_fetch_assoc($result)['count'];
echo "Total property images: $count\n";

mysqli_close($conn);
?>
