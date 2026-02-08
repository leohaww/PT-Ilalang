<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'PT Ilalang Arsitek'; ?> | Hunian Modern</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .navbar { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .nav-link { font-weight: 600; color: #333; transition: 0.3s; }
        .nav-link:hover { color: #2c5f2d; }
        .navbar-brand { font-weight: 800; color: #2c5f2d; letter-spacing: 1px; }
        .btn-contact { background: #2c5f2d; color: white; border-radius: 50px; padding: 8px 25px; font-weight: 600; }
        .btn-contact:hover { background: #1e411f; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top py-3">
    <div class="container">
        <a class="navbar-brand" href="index.php">ILALANG ARSITEK</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#properti">Unit Kami</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="admin/login.php"><i class="fas fa-user-lock"></i></a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-contact" href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>">Konsultasi</a>
                </li>
            </ul>
        </div>
    </div>
</nav>