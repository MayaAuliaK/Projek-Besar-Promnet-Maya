<?php
session_start();

/**
 * 1. PROTEKSI HALAMAN (SESI CUSTOMER)
 */
if (!isset($_SESSION['customer_login'])) {
    header("Location: login.php");
    exit;
}

// 2. AMBIL DATA DARI SESSION CUSTOMER
$user_data  = $_SESSION['customer_login'];
$nama_user  = $user_data['nama'];
$email_user = $user_data['email'] ?? "Email tidak tersedia";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --apple-red: #a52323;
            --forest-green: #8db771;
        }
        .user-card { background: white; border-radius: 15px; margin-top: -50px; position: relative; border-bottom: 4px solid var(--apple-red); }
        .avatar-circle { width: 80px; height: 80px; background: var(--forest-green); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: -40px auto 10px; color: white; border: 4px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        
        .menu-item { transition: 0.2s; border-bottom: 1px solid #f1f1f1; color: #333; cursor: pointer; }
        .menu-item:hover { background-color: #fcfcfc; color: var(--forest-green); }
        .menu-item:last-child { border-bottom: none; }
        .section-label { font-size: 0.8rem; letter-spacing: 1px; color: #888; margin-top: 20px; }
        .icon-box { width: 35px; height: 35px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        
        .navbar-bottom { 
            height: 65px; 
            padding-bottom: env(safe-area-inset-bottom);
        }
        .nav-link-custom { color: #888; text-decoration: none; font-size: 0.75rem; }
        .nav-link-custom.active { color: var(--forest-green) !important; font-weight: bold; }
        
        footer { margin-bottom: 75px !important; }
    </style>
</head>
<body style="background-color: #FAF9F6 !important;">

<nav class="navbar navbar-expand-lg sticky-top shadow-sm" style="background-color: var(--forest-green);">
    <div class="container text-white fw-bold">🍎 CHEEKY APPLE - PROFIL</div>
</nav>

<div class="carousel slide">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="img/profil.png" class="d-block w-100" style="height: 200px; object-fit: cover; filter: brightness(0.7);">
        </div>
    </div>
</div>

<div class="container">
    <div class="user-card shadow-sm p-4 text-center mb-4">
        <div class="avatar-circle"><i class="bi bi-person-fill fs-2"></i></div>
        <h5 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($nama_user) ?></h5>
        <p class="text-muted small mb-2"><?= htmlspecialchars($email_user) ?></p>
        <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3">Member Silver</span>
    </div>

    <p class="section-label fw-bold mb-2 px-2 text-uppercase">Pengaturan Akun</p>
    <div class="bg-white rounded-3 shadow-sm border overflow-hidden mb-4">
        <a href="account_info.php" class="p-3 d-flex align-items-center text-decoration-none menu-item">
            <div class="icon-box bg-success bg-opacity-10 text-success me-3">
                <i class="bi bi-person-circle"></i>
            </div>
            <span class="flex-grow-1 fw-bold">Informasi Akun</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        
        <a href="address.php" class="p-3 d-flex align-items-center text-decoration-none menu-item">
            <div class="icon-box bg-success bg-opacity-10 text-success me-3">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
            <span class="flex-grow-1 fw-bold">Daftar Alamat</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>

        <div onclick="prosesLogout()" class="p-3 d-flex align-items-center text-decoration-none text-danger menu-item">
            <div class="icon-box bg-danger bg-opacity-10 text-danger me-3">
                <i class="bi bi-box-arrow-right"></i>
            </div>
            <span class="flex-grow-1 fw-bold">Keluar Akun (Logout)</span>
            <i class="bi bi-chevron-right text-muted"></i>
        </div>
    </div>

    <p class="section-label fw-bold mb-2 px-2 text-uppercase">Aktivitas Saya</p>
    <div class="bg-white rounded-3 shadow-sm border overflow-hidden mb-5">
        <a href="orders.php" class="p-3 d-flex align-items-center text-decoration-none menu-item">
            <div class="icon-box bg-primary bg-opacity-10 text-primary me-3">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div class="flex-grow-1">
                <div class="fw-bold">Pesanan Saya</div>
                <small class="text-muted">Lacak status pengiriman</small>
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="history.php" class="p-3 d-flex align-items-center text-decoration-none menu-item">
            <div class="icon-box bg-warning bg-opacity-10 text-warning me-3">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="flex-grow-1">
                <div class="fw-bold">Riwayat Pesanan</div>
                <small class="text-muted">Lihat barang yang pernah dibeli</small>
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
    </div>
</div>

<footer class="py-4 border-top" style="background-color: #f8f9fa;">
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

<script>
function prosesLogout() {
    if (confirm("Apakah Anda yakin ingin keluar dari akun?")) {
        // Panggil file logout_ajax yang sudah kita buat
        fetch('logout_ajax.php')
        .then(response => response.text())
        .then(data => {
            if (data === "success") {
                // REDIRECT KE LOGIN USER (Pintu masuk pembeli)
                window.location.href = 'login.php'; 
            }
        })
        .catch(err => console.error("Gagal logout:", err));
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>