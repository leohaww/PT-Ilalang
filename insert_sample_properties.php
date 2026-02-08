<?php
include 'includes/config.php';

echo "Inserting sample properties...\n";

// Insert sample properties
$properties = [
    [
        'nama_properti' => 'Ilalang Residence Type A',
        'tipe' => 'Type 45/72',
        'harga' => 450000000,
        'luas_tanah' => 72,
        'luas_bangunan' => 45,
        'kamar_tidur' => 2,
        'kamar_mandi' => 1,
        'alamat' => 'Jl. Sulfat Agung, Malang',
        'deskripsi' => 'Rumah minimalis modern dengan desain elegan, cocok untuk keluarga muda. Dilengkapi dengan carport dan taman depan.',
        'status' => 'tersedia',
        'featured' => 1
    ],
    [
        'nama_properti' => 'Ilalang Residence Type B',
        'tipe' => 'Type 60/90',
        'harga' => 650000000,
        'luas_tanah' => 90,
        'luas_bangunan' => 60,
        'kamar_tidur' => 3,
        'kamar_mandi' => 2,
        'alamat' => 'Jl. Sulfat Agung, Malang',
        'deskripsi' => 'Rumah dengan ruangan lebih luas, desain kontemporer dengan material berkualitas tinggi.',
        'status' => 'tersedia',
        'featured' => 1
    ],
    [
        'nama_properti' => 'Ilalang Residence Type C',
        'tipe' => 'Type 70/120',
        'harga' => 850000000,
        'luas_tanah' => 120,
        'luas_bangunan' => 70,
        'kamar_tidur' => 3,
        'kamar_mandi' => 2,
        'alamat' => 'Jl. Sulfat Agung, Malang',
        'deskripsi' => 'Rumah premium dengan taman luas, desain mewah dan fasilitas lengkap.',
        'status' => 'tersedia',
        'featured' => 1
    ]
];

$success_count = 0;
foreach ($properties as $property) {
    $query = "INSERT INTO properties (nama_properti, tipe, harga, luas_tanah, luas_bangunan, kamar_tidur, kamar_mandi, alamat, deskripsi, status, featured)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
              ON DUPLICATE KEY UPDATE
              nama_properti = VALUES(nama_properti),
              tipe = VALUES(tipe),
              harga = VALUES(harga),
              luas_tanah = VALUES(luas_tanah),
              luas_bangunan = VALUES(luas_bangunan),
              kamar_tidur = VALUES(kamar_tidur),
              kamar_mandi = VALUES(kamar_mandi),
              alamat = VALUES(alamat),
              deskripsi = VALUES(deskripsi),
              status = VALUES(status),
              featured = VALUES(featured)";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ssidiiiisssi',
        $property['nama_properti'],
        $property['tipe'],
        $property['harga'],
        $property['luas_tanah'],
        $property['luas_bangunan'],
        $property['kamar_tidur'],
        $property['kamar_mandi'],
        $property['alamat'],
        $property['deskripsi'],
        $property['status'],
        $property['featured']
    );

    if (mysqli_stmt_execute($stmt)) {
        $success_count++;
    } else {
        echo "Error inserting property: " . mysqli_error($conn) . "\n";
    }
    mysqli_stmt_close($stmt);
}

echo "Sample properties inserted: $success_count\n";

// Check final count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM properties");
$count = mysqli_fetch_assoc($result)['count'];
echo "Total properties in database: $count\n";

mysqli_close($conn);
?>
