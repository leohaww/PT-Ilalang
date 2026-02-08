<?php
// Setup Progress Table and Data
// Run this file once to create the progress table and insert sample data

include 'includes/header.php'; // Include your database connection

// Create progress table
$create_table_sql = "
CREATE TABLE IF NOT EXISTS progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    persentase INT DEFAULT 0,
    gambar VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

if (mysqli_query($conn, $create_table_sql)) {
    echo "Table 'progress' created successfully.<br>";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "<br>";
}

// Insert sample progress data
$insert_data_sql = "
INSERT INTO progress (tanggal, judul, deskripsi, persentase, gambar) VALUES
('2026-01-15', 'Serah Terima Cluster B', '25 unit rumah tipe 45 siap huni dan diserah terimakan kepada pemilik. Proses serah terima berjalan lancar dengan kepuasan 100% dari penghuni.', 100, 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=600&h=400&fit=crop'),
('2025-12-20', 'Pembangunan Cluster C', 'Cluster C dengan 30 unit tipe 60 mencapai progres 75%. Pekerjaan struktur telah selesai, saat ini memasuki tahap finishing interior dan eksterior.', 75, 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=600&h=400&fit=crop'),
('2025-11-30', 'Fasilitas Umum Selesai', 'Taman bermain, jogging track, dan mushola telah selesai dibangun. Fasilitas ini siap digunakan oleh seluruh penghuni perumahan.', 100, 'https://images.unsplash.com/photo-1600607687644-c7171b42498b?w=600&h=400&fit=crop'),
('2025-10-15', 'Pembangunan Cluster A', 'Cluster A dengan 20 unit tipe 36 telah mencapai progres 90%. Hanya tinggal pemasangan pintu dan jendela.', 90, 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&h=400&fit=crop'),
('2025-09-10', 'Pondasi Cluster D', 'Pekerjaan pondasi untuk Cluster D telah selesai. Persiapan untuk pembangunan struktur utama sedang dilakukan.', 30, 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&h=400&fit=crop'),
('2025-08-05', 'Groundbreaking Ceremony', 'Upacara peletakan batu pertama telah dilaksanakan dengan lancar. Pembangunan perumahan Griya Harmoni resmi dimulai.', 10, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&h=400&fit=crop')
ON DUPLICATE KEY UPDATE
    judul = VALUES(judul),
    deskripsi = VALUES(deskripsi),
    persentase = VALUES(persentase),
    gambar = VALUES(gambar);
";

if (mysqli_query($conn, $insert_data_sql)) {
    echo "Sample progress data inserted successfully.<br>";
    echo "Total records inserted: " . mysqli_affected_rows($conn) . "<br>";
} else {
    echo "Error inserting data: " . mysqli_error($conn) . "<br>";
}

echo "<br><strong>Setup completed!</strong><br>";
echo "You can now access progres.php to view the progress timeline.<br>";
echo "<a href='progres.php'>View Progress Page</a>";
?>
