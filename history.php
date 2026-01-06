<?php
session_start();

/**
 * 1. PROTEKSI HALAMAN (SISTEM SESI TERPISAH)
 * Menggunakan $_SESSION['customer_login'] agar sinkron dengan index, profil, dan orders.
 */
if (!isset($_SESSION['customer_login'])) {
    header("Location: login.php");
    exit;
}

// 2. AMBIL IDENTITAS USER DARI SESI CUSTOMER
$user_data = $_SESSION['customer_login'];
$email_user = $user_data['email'] ?? 'guest';

/**
 * 3. TANGKAP DATA DARI CHECKOUT
 * Data diproses dan disimpan di dua tempat: folder per user dan folder global admin.
 */
if (isset($_POST['checkout_data'])) {
    $item_dibeli = json_decode($_POST['checkout_data'], true);
    
    if (!empty($item_dibeli)) {
        $id_baru = 'INV-' . time(); 
        $total_bayar = 0;
        foreach ($item_dibeli as $item) {
            $total_bayar += ($item['price'] * $item['qty']);
        }

        $pesanan_baru = [
            'id_order' => $id_baru,
            'tanggal'  => date('d M Y, H:i'),
            'item'     => $item_dibeli,
            'total'    => $total_bayar,
            'status'   => 'Diproses',
            'resi'     => '-',
            'email_pembeli' => $email_user // Agar admin tahu siapa pemilik pesanan ini
        ];

        // --- SINKRONISASI LOKER DATA ---
        // A. Simpan ke riwayat KHUSUS user ini saja
        $_SESSION['riwayat_per_user'][$email_user][$id_baru] = $pesanan_baru;

        // B. Simpan ke riwayat GLOBAL (Untuk Dashboard Admin)
        $_SESSION['riwayat_pesanan'][$id_baru] = $pesanan_baru;
        
        header("Location: history.php");
        exit;
    }
}

/**
 * 4. AMBIL DATA KHUSUS USER INI SAJA
 */
$raw_data = $_SESSION['riwayat_per_user'][$email_user] ?? [];
$daftar_riwayat = array_reverse($raw_data); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --forest-green: #82ba6a; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .header-nav { background-color: var(--forest-green); color: white; padding: 15px 0; }
        .card-order { border: none; border-radius: 15px; margin-bottom: 15px; transition: 0.3s; }
        .card-order:hover { transform: translateY(-3px); }
        .status-badge { font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; font-weight: bold; }
        .status-Diproses { background-color: #fff3cd; color: #856404; }
        .status-Dikirim { background-color: #cfe2ff; color: #084298; }
        .status-Sampai { background-color: #d1e7dd !important; color: #0f5132 !important; }
        .btn-print { border: 1px solid #ddd; color: #666; transition: 0.2s; background: white; }
        .btn-print:hover { background-color: #f0f0f0; }
    </style>
</head>
<body>

<header class="header-nav shadow-sm sticky-top">
    <div class="container d-flex align-items-center">
        <a href="profile.php" class="text-white fs-4 me-3"><i class="bi bi-arrow-left"></i></a>
        <h6 class="mb-0 fw-bold text-uppercase">Riwayat Pesanan Saya</h6>
    </div>
</header>

<div class="container mt-4 mb-5">
    <?php if (empty($daftar_riwayat)): ?>
        <div class="text-center mt-5 py-5">
            <i class="bi bi-bag-x text-muted" style="font-size: 4rem;"></i>
            <h5 class="fw-bold mt-3 text-secondary">Belum Ada Pesanan</h5>
            <p class="small text-muted">Ayo temukan apel favoritmu sekarang!</p>
            <a href="index.php" class="btn btn-success rounded-pill px-4 mt-2" style="background-color: var(--forest-green); border: none;">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <?php foreach ($daftar_riwayat as $order): ?>
        <div class="card card-order shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="fw-bold text-dark small"><?= htmlspecialchars($order['id_order']) ?></div>
                        <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-calendar3 me-1"></i><?= htmlspecialchars($order['tanggal']) ?></small>
                    </div>
                    <span class="status-badge status-<?= htmlspecialchars($order['status']) ?>">
                        <i class="bi bi-info-circle me-1"></i><?= htmlspecialchars($order['status']) ?>
                    </span>
                </div>
                <hr class="opacity-50">
                
                <?php foreach ($order['item'] as $prod): ?>
                <div class="d-flex align-items-center mb-2">
                    <img src="<?= htmlspecialchars($prod['img']) ?>" class="rounded border" style="width: 50px; height: 50px; object-fit: cover;">
                    <div class="ms-3 flex-grow-1">
                        <h6 class="mb-0 fw-bold small text-dark"><?= htmlspecialchars($prod['name']) ?></h6>
                        <small class="text-muted"><?= (int)$prod['qty'] ?> x Rp <?= number_format($prod['price'], 0, ',', '.') ?></small>
                    </div>
                    <div class="text-end fw-bold small">
                        Rp <?= number_format($prod['price'] * $prod['qty'], 0, ',', '.') ?>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <hr class="opacity-50">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small text-muted fw-bold">Total Pembayaran:</span>
                    <span class="fw-bold text-danger fs-5">Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
                </div>
                
                <div class="d-flex gap-2">
                    <a href="orders.php" class="btn btn-outline-success btn-sm w-100 rounded-pill fw-bold" style="border-color: var(--forest-green); color: var(--forest-green);">
                        Lacak Pengiriman
                    </a>
                    <a href="print_invoice.php?id=<?= urlencode($order['id_order'] ?? '') ?>" class="btn btn-print btn-sm rounded-pill px-3 shadow-sm">
                        <i class="bi bi-printer-fill"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>