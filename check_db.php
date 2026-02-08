<?php
include 'includes/config.php';

echo "Checking database structure...\n\n";

// Check if properties table exists and its structure
$result = mysqli_query($conn, "DESCRIBE properties");
if ($result) {
    echo "Properties table structure:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
    echo "\n";
} else {
    echo "Properties table does not exist.\n\n";
}

// Check if categories table exists
$result = mysqli_query($conn, "DESCRIBE categories");
if ($result) {
    echo "Categories table structure:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
    echo "\n";
    
    // Check categories data
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM categories");
    $count = mysqli_fetch_assoc($result)['count'];
    echo "Number of categories: $count\n";
    if ($count > 0) {
        $result = mysqli_query($conn, "SELECT * FROM categories");
        echo "Categories:\n";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "- " . $row['id'] . ": " . $row['name'] . "\n";
        }
    }
    echo "\n";
} else {
    echo "Categories table does not exist.\n\n";
}

// Check sample data
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM properties");
if ($result) {
    $count = mysqli_fetch_assoc($result)['count'];
    echo "Number of properties: $count\n\n";

    if ($count > 0) {
        $result = mysqli_query($conn, "SELECT nama_properti, featured FROM properties LIMIT 5");
        echo "Sample properties:\n";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "- " . $row['nama_properti'] . " (featured: " . $row['featured'] . ")\n";
        }
    }
}

mysqli_close($conn);
?>
