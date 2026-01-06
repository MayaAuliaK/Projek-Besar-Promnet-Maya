<?php
session_start();

/**
 * 1. PROTEKSI HALAMAN (SISTEM SESI TERPISAH)
 */
if (!isset($_SESSION['customer_login'])) {
    header("Location: login.php");
    exit;
}

// Ambil email dari sesi customer yang sedang aktif
$user_data = $_SESSION['customer_login'];
$email_user = $user_data['email'] ?? '';

/**
 * 2. LOGIKA HAPUS ALAMAT
 */
if (isset($_GET['delete'])) {
    $id_target = $_GET['delete'];
    if (isset($_SESSION['alamat_per_user'][$email_user][$id_target])) {
        unset($_SESSION['alamat_per_user'][$email_user][$id_target]);
        
        // Re-index array agar urutan index tetap konsisten
        $_SESSION['alamat_per_user'][$email_user] = array_values($_SESSION['alamat_per_user'][$email_user]);
    }
    header("Location: address.php?status=deleted");
    exit;
}

/**
 * 3. AMBIL DATA ALAMAT KHUSUS USER INI
 * Pastikan mengambil dari gudang data alamat berdasarkan email user.
 */
$daftar_alamat = $_SESSION['alamat_per_user'][$email_user] ?? []; 

// Sinkronisasi untuk fitur checkout
$_SESSION['user_addresses'] = $daftar_alamat;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alamat - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { 
            --forest-green: #8db771; 
            --apple-red: #a52323;
        }
        body { background-color: #FAF9F6; font-family: 'Segoe UI', sans-serif; }
        .navbar-custom { background-color: var(--forest-green); padding: 15px 0; color: white; }
        .empty-state { padding: 100px 20px; text-align: center; }
        .empty-icon { font-size: 5rem; color: #e0e0e0; }
        .btn-add-main { 
            background-color: var(--forest-green); color: white; border-radius: 12px; 
            font-weight: bold; padding: 12px 30px; border: none; text-decoration: none;
            display: inline-block; transition: 0.3s;
        }
        .btn-add-main:hover { background-color: #6a9a55; color: white; transform: translateY(-2px); }
        .address-card { 
            border: none; border-radius: 15px; transition: 0.3s; background: white;
            border-left: 0px solid var(--forest-green);
        }
        .address-card:hover { transform: translateY(-3px); border-left-width: 5px; }
        .badge-label { background-color: rgba(130, 186, 106, 0.1); color: var(--forest-green); font-size: 0.75rem; }
        .address-detail-box { background: #fdfdfd; border-radius: 10px; border: 1px dashed #ddd; padding: 10px; }
    </style>
</head>
<body>

<nav class="navbar-custom sticky-top shadow-sm">
    <div class="container d-flex align-items-center">
        <a href="profile.php" class="text-white me-3 fs-4 text-decoration-none">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h6 class="mb-0 fw-bold">🍎 CHEEKY APPLE - DAFTAR ALAMAT</h6>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <?php if (empty($daftar_alamat)): ?>
        <div class="empty-state">
            <div class="empty-icon mb-3"><i class="bi bi-geo-alt"></i></div>
            <h5 class="fw-bold text-dark">Alamat Belum Diatur</h5>
            <p class="text-muted small">Tambahkan alamat pengiriman agar proses belanja Anda lebih mudah.</p>
            <a href="add_address.php" class="btn btn-add-main mt-3 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Tambah Alamat Baru
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-12 mb-3">
                <div class="d-flex justify-content-between align-items-center px-2">
                    <small class="fw-bold text-muted text-uppercase" style="letter-spacing: 1px;">Alamat Tersimpan</small>
                    <small class="badge bg-secondary rounded-pill"><?= count($daftar_alamat) ?> Alamat</small>
                </div>
            </div>

            <?php foreach ($daftar_alamat as $index => $alamat): ?>
                <div class="col-12 mb-3 px-3 px-md-0">
                    <div class="card address-card shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <span class="badge badge-label mb-2 px-3 py-2 rounded-pill fw-bold">
                                    <i class="bi bi-tag-fill me-1"></i><?= htmlspecialchars($alamat['label']) ?>
                                </span>
                                <h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($alamat['penerima']) ?></h6>
                                <p class="small text-muted mb-2"><i class="bi bi-telephone me-2"></i><?= htmlspecialchars($alamat['telepon']) ?></p>
                                <div class="address-detail-box">
                                    <p class="small text-dark mb-0" style="line-height: 1.5;"><?= htmlspecialchars($alamat['detail']) ?></p>
                                </div>
                            </div>
                            <div class="ms-3 d-flex flex-column gap-2">
                                <a href="edit_address.php?id=<?= $index ?>" class="btn btn-sm btn-light border rounded-circle shadow-sm">
                                    <i class="bi bi-pencil-square text-success"></i>
                                </a>
                                <a href="address.php?delete=<?= $index ?>" class="btn btn-sm btn-light border rounded-circle shadow-sm" onclick="return confirm('Hapus alamat ini?')">
                                    <i class="bi bi-trash text-danger"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div class="col-12 mt-3 px-3 px-md-0">
                <a href="add_address.php" class="btn btn-outline-success w-100 fw-bold py-3 shadow-sm" style="border-radius: 15px; border-style: dashed; background: white;">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Alamat Lainnya
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>