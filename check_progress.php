<?php
include 'includes/config.php';

$query = "SHOW TABLES LIKE 'progress'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    echo "Table 'progress' exists.<br>";

    // Check if data exists
    $count_query = "SELECT COUNT(*) as count FROM progress";
    $count_result = mysqli_query($conn, $count_query);
    $count = mysqli_fetch_assoc($count_result)['count'];
    echo "Records in progress table: " . $count . "<br>";

    if ($count > 0) {
        echo "Progress data is available. You can now access progres.php";
    } else {
        echo "Table exists but no data. You may need to run setup_progress.php";
    }
} else {
    echo "Table 'progress' does not exist. Please run setup_progress.php";
}

mysqli_close($conn);
?>
