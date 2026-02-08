<?php
session_start();
include '../includes/db_connect.php';

// Jika sudah login, langsung lempar ke dashboard
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Query cek admin (Asumsi tabel 'users' atau 'admins')
    $query = "SELECT * FROM admins WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Menggunakan password_verify untuk keamanan
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['nama_lengkap'];
            
            header("Location: index.php");
            exit;
        } else {
            $error = "Password yang Anda masukkan salah.";
        }
    } else {
        $error = "Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Ilalang Arsitek</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(rgba(44, 95, 45, 0.8), rgba(44, 95, 45, 0.9)), 
                        url('../img/hero-bg.jpg') center/cover no-repeat;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            color: white;
        }
        .login-card h2 {
            font-weight: 800;
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 20px;
        }
        .btn-login {
            background: #f39c12; /* Warna emas/kuning aksen */
            border: none;
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: #e67e22;
            transform: translateY(-2px);
        }
        .brand-logo {
            text-align: center;
            font-size: 2rem;
            font-weight: 900;
            margin-bottom: 10px;
        }
        .error-msg {
            background: rgba(255, 82, 82, 0.2);
            border: 1px solid #ff5252;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-logo">ILALANG</div>
    <h2>Admin Login</h2>

    <?php if ($error): ?>
        <div class="error-msg">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label small">Username</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-0"><i class="fas fa-user text-muted"></i></span>
                <input type="text" name="username" class="form-control mb-0" placeholder="Masukkan username" required>
            </div>
        </div>
        
        <div class="mb-4">
            <label class="form-label small">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-0"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" name="password" class="form-control mb-0" placeholder="Masukkan password" required>
            </div>
        </div>

        <button type="submit" class="btn btn-login">Masuk ke Panel</button>
    </form>
    
    <div class="mt-4 text-center">
        <a href="../index.php" class="text-white-50 text-decoration-none small">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Website
        </a>
    </div>
</div>

</body>
</html>