<?php
session_start();

/**
 * 1. PROTEKSI HALAMAN (SISTEM SESI TERPISAH)
 * Menggunakan $_SESSION['customer_login'] agar sinkron dengan index dan profil.
 */
if (!isset($_SESSION['customer_login'])) {
    header("Location: login.php");
    exit;
}

// 2. AMBIL IDENTITAS USER DARI SESI CUSTOMER
$user_data = $_SESSION['customer_login'];
$email_user = $user_data['email'] ?? '';

/**
 * 3. LOGIKA TERIMA PESANAN (SINKRONISASI DUA ARAH)
 */
if (isset($_POST['terima_pesanan'])) {
    $id_target = $_POST['id_order'];
    
    // A. Update di Riwayat Khusus User (Loker Pribadi)
    if (isset($_SESSION['riwayat_per_user'][$email_user][$id_target])) {
        $_SESSION['riwayat_per_user'][$email_user][$id_target]['status'] = 'Sampai';
    }

    // B. Update di Riwayat Master Admin (Agar Dashboard Admin ikut terupdate)
    if (isset($_SESSION['riwayat_pesanan'][$id_target])) {
        $_SESSION['riwayat_pesanan'][$id_target]['status'] = 'Sampai';
    }
    
    header("Location: orders.php?status=received");
    exit;
}

// 4. AMBIL DATA PESANAN KHUSUS USER INI (Agar tidak tercampur akun lain)
$daftar_pesanan = $_SESSION['riwayat_per_user'][$email_user] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Pesanan - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --forest-green: #82ba6a; }
        body { background-color: #FAF9F6; font-family: 'Segoe UI', sans-serif; }
        
        /* STEPPER DESIGN */
        .stepper-wrapper { display: flex; justify-content: space-between; margin-top: 20px; position: relative; }
        .stepper-wrapper::before { content: ""; position: absolute; top: 15px; left: 0; right: 0; height: 2px; background: #ddd; z-index: 1; }
        .stepper-item { position: relative; z-index: 2; display: flex; flex-direction: column; align-items: center; flex: 1; }
        .step-counter { width: 30px; height: 30px; border-radius: 50%; background: #ccc; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 12px; margin-bottom: 6px; transition: 0.3s; }
        .step-name { font-size: 10px; color: #888; text-align: center; font-weight: bold; }
        
        .stepper-item.active .step-counter { background: var(--forest-green); }
        .stepper-item.active .step-name { color: var(--forest-green); }
        
        /* Garis progres aktif */
        .stepper-item.active + .stepper-item.active::after {
            content: ""; position: absolute; height: 2px; background: var(--forest-green);
            width: 100%; top: 15px; left: -50%; z-index: -1;
        }
        
        .card-order { border-radius: 15px; border: none; background: white; }
        .product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 10px; border: 1px solid #eee; }
    </style>
</head>
<body>

<nav class="navbar sticky-top bg-white shadow-sm">
    <div class="container d-flex align-items-center">
        <a href="profile.php" class="text-dark me-3 fs-4"><i class="bi bi-arrow-left"></i></a>
        <h6 class="mb-0 fw-bold">Lacak Pengiriman</h6>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <?php if (empty($daftar_pesanan)): ?>
        <div class="text-center py-5 mt-5">
            <i class="bi bi-box-seam text-muted" style="font-size: 4rem;"></i>
            <h5 class="fw-bold mt-3 text-secondary">Tidak Ada Pengiriman</h5>
            <p class="small text-muted">Pesanan yang sedang berjalan akan muncul di sini.</p>
            <a href="index.php" class="btn btn-success rounded-pill px-4 mt-2" style="background-color: var(--forest-green); border: none;">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <?php foreach (array_reverse($daftar_pesanan) as $order): 
            $status = $order['status'] ?? 'Diproses';
        ?>
        <div class="card card-order shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span class="small fw-bold text-success"><?= htmlspecialchars($order['id_order']) ?></span>
                    <span class="small text-muted"><?= htmlspecialchars($order['tanggal']) ?></span>
                </div>
                
                <div class="d-flex align-items-center mb-3">
                    <img src="<?= $order['item'][0]['img'] ?>" class="product-img shadow-sm">
                    <div class="ms-3">
                        <h6 class="mb-0 fw-bold small text-truncate" style="max-width: 200px;"><?= htmlspecialchars($order['item'][0]['name']) ?></h6>
                        <small class="text-muted"><?= count($order['item']) ?> Produk • <strong>Rp <?= number_format($order['total'], 0, ',', '.') ?></strong></small>
                    </div>
                </div>

                <hr class="opacity-50">

                
                <div class="stepper-wrapper">
                    <div class="stepper-item active">
                        <div class="step-counter"><i class="bi bi-check-lg"></i></div>
                        <div class="step-name">Dibayar</div>
                    </div>
                    <div class="stepper-item active">
                        <div class="step-counter"><i class="bi bi-box-seam"></i></div>
                        <div class="step-name">Diproses</div>
                    </div>
                    <div class="stepper-item <?= ($status == 'Dikirim' || $status == 'Sampai') ? 'active' : '' ?>">
                        <div class="step-counter"><i class="bi bi-truck"></i></div>
                        <div class="step-name">Dikirim</div>
                    </div>
                    <div class="stepper-item <?= ($status == 'Sampai') ? 'active' : '' ?>">
                        <div class="step-counter"><i class="bi bi-house-check"></i></div>
                        <div class="step-name">Sampai</div>
                    </div>
                </div>

                <div class="mt-4">
                    <?php if ($status == 'Sampai'): ?>
                        <div class="alert alert-success border-0 small mb-0 rounded-3 text-center py-3 shadow-sm">
                            <i class="bi bi-check-circle-fill me-2"></i> <strong>Selesai!</strong> Barang telah Anda terima.
                        </div>
                    <?php elseif ($status == 'Dikirim'): ?>
                        <div class="bg-light p-3 rounded-3 mb-3 text-center border">
                            <p class="small mb-1 text-muted">Paket sedang dalam perjalanan</p>
                            <p class="small mb-0 text-dark">No. Resi: <strong><?= htmlspecialchars($order['resi'] ?? 'PROSES-AUTO') ?></strong></p>
                        </div>
                        <form method="POST" onsubmit="return confirm('Konfirmasi bahwa Anda sudah menerima paket ini?')">
                            <input type="hidden" name="id_order" value="<?= $order['id_order'] ?>">
                            <button type="submit" name="terima_pesanan" class="btn btn-success w-100 rounded-pill fw-bold py-2 shadow-sm">
                                <i class="bi bi-box-arrow-in-down me-2"></i> PESANAN DITERIMA
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="bg-light p-3 rounded-3 small text-muted text-center border">
                            <i class="bi bi-info-circle me-1 text-success"></i> Pesanan sedang dikemas & menunggu kurir...
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>