<?php
include 'includes/config.php';

// Function to execute SQL file
function execute_sql_file($file_path) {
    $sql = file_get_contents($file_path);
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    $success_count = 0;
    $error_count = 0;

    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            if (mysqli_query($conn, $statement)) {
                $success_count++;
            } else {
                $error_count++;
                echo "Error: " . mysqli_error($conn) . "<br>";
            }
        }
    }

    return ['success' => $success_count, 'errors' => $error_count];
}

// Execute database setup
if (isset($_GET['setup'])) {
    $result = execute_sql_file('database.sql');
    echo "<h2>Database Setup Results:</h2>";
    echo "Successful statements: " . $result['success'] . "<br>";
    echo "Errors: " . $result['errors'] . "<br>";
    echo "<a href='setup_complete.php?insert_data'>Next: Insert Sample Data</a>";
}

// Insert sample articles
if (isset($_GET['insert_data'])) {
    $articles = [
        [
            'title' => 'Tips Memilih Rumah Pertama',
            'slug' => 'tips-memilih-rumah-pertama',
            'content' => '<p>Membeli rumah pertama adalah keputusan penting dalam hidup. Berikut tips yang perlu diperhatikan...</p><p>Pertama, tentukan budget yang realistis. Hitung semua biaya yang terkait dengan pembelian rumah, termasuk biaya KPR, pajak, dan biaya notaris.</p><p>Kedua, pilih lokasi yang strategis. Pastikan akses transportasi mudah, dekat dengan fasilitas umum seperti sekolah, rumah sakit, dan pasar.</p><p>Ketiga, periksa kondisi bangunan. Lakukan survei menyeluruh untuk memastikan tidak ada masalah struktural.</p>',
            'excerpt' => 'Panduan lengkap memilih rumah pertama yang tepat untuk keluarga Anda.',
            'status' => 'published'
        ],
        [
            'title' => 'Cara Mengajukan KPR dengan Mudah',
            'slug' => 'cara-mengajukan-kpr',
            'content' => '<p>KPR (Kredit Pemilikan Rumah) adalah solusi bagi Anda yang ingin memiliki rumah. Simak panduan lengkapnya...</p><p>Persyaratan utama: KTP, NPWP, slip gaji, dan rekening koran 3 bulan terakhir.</p><p>Proses pengajuan: Pilih bank, ajukan aplikasi, survey properti, akad kredit, dan pencairan dana.</p><p>Tips: Bandingkan suku bunga dari beberapa bank dan hitung kemampuan bayar cicilan.</p>',
            'excerpt' => 'Panduan step by step mengajukan KPR untuk rumah impian Anda.',
            'status' => 'published'
        ],
        [
            'title' => 'Investasi Properti di Era Digital',
            'slug' => 'investasi-properti-era-digital',
            'content' => '<p>Properti tetap menjadi investasi menarik di era digital. Berikut analisis dan tips investasi properti...</p><p>Keuntungan investasi properti: Capital gain, rental income, dan hedging terhadap inflasi.</p><p>Strategi investasi: Flip properti, buy and hold, atau development.</p><p>Teknologi dalam properti: Virtual tour, proptech, dan marketplace online.</p>',
            'excerpt' => 'Pelajari strategi investasi properti modern dengan memanfaatkan teknologi digital.',
            'status' => 'published'
        ]
    ];

    $success_count = 0;
    foreach ($articles as $article) {
        $title = mysqli_real_escape_string($conn, $article['title']);
        $slug = mysqli_real_escape_string($conn, $article['slug']);
        $content = mysqli_real_escape_string($conn, $article['content']);
        $excerpt = mysqli_real_escape_string($conn, $article['excerpt']);
        $status = $article['status'];

        $query = "INSERT INTO articles (title, slug, content, excerpt, status, published_at, created_at, updated_at)
                  VALUES ('$title', '$slug', '$content', '$excerpt', '$status', NOW(), NOW(), NOW())
                  ON DUPLICATE KEY UPDATE
                  title = VALUES(title),
                  content = VALUES(content),
                  excerpt = VALUES(excerpt),
                  status = VALUES(status)";

        if (mysqli_query($conn, $query)) {
            $success_count++;
        } else {
            echo "Error inserting article '$title': " . mysqli_error($conn) . "<br>";
        }
    }

    echo "<h2>Sample Data Insertion Results:</h2>";
    echo "Articles inserted: $success_count<br>";
    echo "<a href='artikel.php'>View Articles Page</a><br>";
    echo "<a href='admin/pages/articles.php'>Go to Admin Articles</a>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database - PT Ilalang Arsitek</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .btn { padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>Database Setup for Articles</h1>

    <?php if (!isset($_GET['setup']) && !isset($_GET['insert_data'])): ?>
    <p>Click the button below to set up the database tables:</p>
    <a href="?setup" class="btn">Setup Database Tables</a>
    <?php endif; ?>

    <p><strong>What has been done:</strong></p>
    <ul>
        <li>Fixed artikel.php query to use correct column name</li>
        <li>Created admin/pages/articles.php for article management</li>
        <li>Prepared database setup and sample data insertion</li>
    </ul>

    <p><strong>Next steps:</strong></p>
    <ol>
        <li>Run database setup</li>
        <li>Insert sample articles</li>
        <li>Test the articles page</li>
    </ol>
</body>
</html>

<?php mysqli_close($conn); ?>
