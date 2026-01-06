<?php
session_start();

// 1. PROTEKSI AKSES
if (!isset($_SESSION['user_login'])) {
    header("Location: login.php");
    exit;
}

$id_target = $_GET['id'] ?? '';
$order = null;

// 2. CARI DATA PESANAN DI SESSION
if (isset($_SESSION['riwayat_pesanan'][$id_target])) {
    $order = $_SESSION['riwayat_pesanan'][$id_target];
} else {
    foreach ($_SESSION['riwayat_pesanan'] as $item) {
        if ($item['id_order'] === $id_target) {
            $order = $item;
            break;
        }
    }
}

if (!$order) {
    echo "<div class='alert alert-danger'>Pesanan tidak ditemukan.</div>";
    exit;
}

$alamat = $_SESSION['user_addresses'][0] ?? ['penerima' => 'Pelanggan', 'telepon' => '-', 'detail' => 'Alamat tidak diatur'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice - <?= $order['id_order'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: white; font-family: 'Segoe UI', sans-serif; padding: 20px; }
        .invoice-box { padding: 30px; border: 1px solid #eee; max-width: 800px; margin: auto; }
        .table th { background-color: #f8f9fa !important; }
        
        /* Pengaturan Cetak */
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
            .invoice-box { border: none; padding: 0; box-shadow: none !important; }
            @page { margin: 1cm; }
        }
    </style>
</head>
<body>

<div class="container my-4">
    <div class="no-print mb-4 text-center">
        <button onclick="window.print()" class="btn btn-success px-4 rounded-pill fw-bold">
            <i class="bi bi-printer me-2"></i>Cetak Sekarang
        </button>
        <button onclick="window.close()" class="btn btn-secondary px-4 rounded-pill fw-bold">Tutup</button>
    </div>

    <div class="invoice-box shadow-sm">
        <div class="row mb-4">
            <div class="col-6">
                <h2 class="fw-bold text-success mb-0">CHEEKY APPLE</h2>
                <p class="text-muted small">Toko Apel Segar & Produk Apple Terbaik</p>
            </div>
            <div class="col-6 text-end">
                <h4 class="fw-bold mb-0">INVOICE</h4>
                <p class="mb-0 text-success fw-bold"><?= $order['id_order'] ?></p>
                <p class="text-muted small"><?= $order['tanggal'] ?></p>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-6">
                <p class="small text-muted mb-1 text-uppercase fw-bold">Tujuan Pengiriman:</p>
                <h6 class="fw-bold mb-0"><?= $alamat['penerima'] ?></h6>
                <p class="small mb-0 text-dark"><?= $alamat['telepon'] ?></p>
                <p class="small text-muted italic"><?= $alamat['detail'] ?></p>
            </div>
            <div class="col-6 text-end">
                <p class="small text-muted mb-1 text-uppercase fw-bold">Info Pembayaran:</p>
                <h6 class="text-success fw-bold">LUNAS</h6>
                <p class="small text-muted mb-0">Status Pesanan: <strong><?= $order['status'] ?></strong></p>
                <p class="small text-muted mb-0">Metode: Saldo App / Transfer</p>
            </div>
        </div>

        <table class="table table-striped table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Item Pesanan</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order['item'] as $prod): ?>
                <tr>
                    <td class="fw-bold"><?= $prod['name'] ?></td>
                    <td class="text-center"><?= $prod['qty'] ?></td>
                    <td class="text-end">Rp <?= number_format($prod['price'], 0, ',', '.') ?></td>
                    <td class="text-end">Rp <?= number_format($prod['qty'] * $prod['price'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-group-divider">
                <tr>
                    <th colspan="3" class="text-end">Total Pembayaran</th>
                    <th class="text-end text-danger fs-5">Rp <?= number_format($order['total'], 0, ',', '.') ?></th>
                </tr>
            </tfoot>
        </table>

        <div class="mt-5 text-center">
            <p class="small text-muted">
                Terima kasih telah berbelanja di <strong>Cheeky Apple</strong>!<br>
                Simpan invoice ini sebagai bukti pembelian yang sah.
            </p>
            <div class="mt-4 opacity-25">
                <h1 class="fw-bold">PAID</h1>
            </div>
        </div>
    </div>
</div>

</body>
</html>