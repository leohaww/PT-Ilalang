<?php
include 'includes/config.php';

echo "Inserting sample property images...\n";

// Get all properties
$result = mysqli_query($conn, "SELECT id, tipe FROM properties ORDER BY id");
$properties = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Sample images mapping
$images = [
    'assets/images/property-1.jpg',
    'assets/images/property-1-2.jpg',
    'assets/images/property-2.jpg',
    'assets/images/property-2-2.jpg',
    'assets/images/property-3.jpg',
    'assets/images/property-3-2.jpg'
];

$image_index = 0;
$success_count = 0;

foreach ($properties as $property) {
    // Insert primary image for each property
    $image_path = $images[$image_index % count($images)];

    $query = "INSERT INTO property_images (property_id, image_path, is_primary)
              VALUES (?, ?, 1)
              ON DUPLICATE KEY UPDATE
              image_path = VALUES(image_path),
              is_primary = VALUES(is_primary)";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'is', $property['id'], $image_path);

    if (mysqli_stmt_execute($stmt)) {
        $success_count++;
        echo "Added image for property ID {$property['id']} (Type: {$property['tipe']})\n";
    } else {
        echo "Error inserting image for property ID {$property['id']}: " . mysqli_error($conn) . "\n";
    }
    mysqli_stmt_close($stmt);

    $image_index++;
}

echo "Sample images inserted: $success_count\n";

// Check final count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM property_images");
$count = mysqli_fetch_assoc($result)['count'];
echo "Total property images in database: $count\n";

mysqli_close($conn);
?>
