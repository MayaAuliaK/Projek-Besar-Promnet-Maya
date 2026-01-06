<?php
session_start();

/**
 * 1. PROTEKSI HALAMAN (SESI CUSTOMER)
 * Memastikan hanya pembeli yang login yang bisa buka.
 */
if (!isset($_SESSION['customer_login'])) {
    header("Location: login.php");
    exit;
}

// 2. AMBIL DATA DARI SESSION TERBARU
$user_data = $_SESSION['customer_login'];
$nama_user = $user_data['nama'];
$email_user = $user_data['email'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Akun - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --forest-green: #8db771; --apple-red: #a52323; }
        body { background-color: #FAF9F6; font-family: 'Segoe UI', sans-serif; }
        
        /* Navbar Header Seragam dengan Daftar Alamat & Profil */
        .navbar-top { background-color: var(--forest-green); padding: 15px 0; color: white; }
        
        .info-card { 
            background: white; 
            border-radius: 20px; 
            border: none; 
            border-bottom: 4px solid var(--apple-red);
        }
        .info-label { font-size: 0.75rem; color: #888; font-weight: bold; text-transform: uppercase; }
        .info-value { font-size: 1rem; color: #333; font-weight: 500; }
        
        .avatar-preview {
            width: 100px;
            height: 100px;
            background: var(--forest-green);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 20px;
            border: 5px solid white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Footer & Nav Bawah */
        .navbar-bottom { height: 65px; padding-bottom: env(safe-area-inset-bottom); }
        .nav-link-custom { color: #888; text-decoration: none; font-size: 0.75rem; }
        .nav-link-custom.active { color: var(--forest-green) !important; font-weight: bold; }
        footer { margin-bottom: 75px !important; }
    </style>
</head>
<body>

<nav class="navbar-top sticky-top shadow-sm">
    <div class="container d-flex align-items-center">
        <a href="profile.php" class="text-white me-3 fs-4 text-decoration-none"><i class="bi bi-arrow-left"></i></a>
        <div class="fw-bold">🍎 CHEEKY APPLE - INFORMASI AKUN</div>
    </div>
</nav>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 px-4">
            <div class="card info-card shadow-sm p-4">
                <div class="avatar-preview">
                    <?= strtoupper(substr($nama_user, 0, 1)) ?>
                </div>
                
                <h5 class="text-center fw-bold mb-4">Detail Pengguna</h5>
                
                <div class="mb-4 pb-3 border-bottom">
                    <p class="info-label mb-1">Nama Lengkap</p>
                    <p class="info-value mb-0"><?= htmlspecialchars($nama_user) ?></p>
                </div>

                <div class="mb-4 pb-3 border-bottom">
                    <p class="info-label mb-1">Alamat Email</p>
                    <p class="info-value mb-0"><?= htmlspecialchars($email_user) ?></p>
                </div>

                <div class="mb-4 pb-3 border-bottom">
                    <p class="info-label mb-1">Status Keanggotaan</p>
                    <p class="info-value mb-0 text-success"><i class="bi bi-patch-check-fill me-1"></i> Member Silver</p>
                </div>

                <div class="alert alert-light border-0 small text-muted">
                    <i class="bi bi-info-circle me-1"></i> Untuk saat ini, perubahan data akun hanya dapat dilakukan melalui layanan pelanggan.
                </div>

                <a href="logout.php" class="btn btn-outline-danger w-100 rounded-pill fw-bold mt-3">
                    <i class="bi bi-box-arrow-right me-2"></i> KELUAR AKUN
                </a>
            </div>
        </div>
    </div>
</div>

<footer class="py-4 border-top">
    <div class="container text-center">
        <p class="text-muted" style="font-size: 11px;">
            &copy; 2026 <strong>Cheeky Apple Store</strong>. All Rights Reserved.
        </p>
    </div>
</footer>

<nav class="navbar-bottom fixed-bottom bg-white border-top shadow-lg">
    <div class="container d-flex justify-content-around align-items-center h-100 py-2">
        <a href="index.php" class="nav-link-custom text-center text-decoration-none">
            <i class="bi bi-house-door fs-5 d-block"></i><small>Home</small>
        </a>
        <a href="index.php#kategori" class="nav-link-custom text-center text-decoration-none">
            <i class="bi bi-grid fs-5 d-block"></i><small>Kategori</small>
        </a>
        <a href="profile.php" class="nav-link-custom active text-center text-decoration-none">
            <i class="bi bi-person-fill fs-5 d-block"></i><small>Akun</small>
        </a>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>