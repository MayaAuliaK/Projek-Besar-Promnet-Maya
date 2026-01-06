<?php
session_start();

if (!isset($_SESSION['user_login'])) {
    header("Location: login.php");
    exit;
}

$id_invoice = isset($_GET['id']) ? trim($_GET['id']) : '';
$daftar_pesanan = $_SESSION['riwayat_pesanan'] ?? [];
$pesanan_dipilih = null;

foreach ($daftar_pesanan as $order) {
    if (trim($order['id_order']) === $id_invoice) {
        $pesanan_dipilih = $order;
        break;
    }
}

if (!$pesanan_dipilih) {
    header("Location: admin_dashboard.php");
    exit;
}

$alamat_user = $_SESSION['user_addresses'][0] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?= htmlspecialchars($id_invoice) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --forest-green: #82ba6a; }
        body { background-color: #f4f7f6; padding: 40px 0; }
        .invoice-box { background: white; border-radius: 20px; border: none; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .invoice-header { background: var(--forest-green); color: white; padding: 30px; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="admin_dashboard.php" class="btn btn-link text-decoration-none text-dark mb-3 p-0">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>

            <div class="card invoice-box" id="invoiceCard">
                <div class="invoice-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-1">Rincian Pesanan</h4>
                        <p class="mb-0 small opacity-75"><?= $pesanan_dipilih['id_order'] ?> • <?= $pesanan_dipilih['tanggal'] ?></p>
                    </div>
                    <div id="statusBadge" class="badge bg-white text-success rounded-pill px-3">DIPROSES</div>
                </div>

                <div class="card-body p-4">
                    <div class="mb-4">
                        <h6 class="fw-bold text-muted small text-uppercase mb-2">Alamat Pengiriman:</h6>
                        <div class="p-3 bg-light rounded-3 border">
                            <?php if($alamat_user): ?>
                                <p class="mb-0 fw-bold"><?= $alamat_user['penerima'] ?></p>
                                <p class="mb-0 small text-secondary"><?= $alamat_user['telepon'] ?></p>
                                <p class="mb-0 small text-muted"><?= $alamat_user['detail'] ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <h6 class="fw-bold text-muted small text-uppercase mb-3">Item:</h6>
                    <div class="table-responsive mb-4">
                        <table class="table align-middle">
                            <tbody>
                                <?php foreach($pesanan_dipilih['item'] as $item): ?>
                                <tr>
                                    <td><img src="<?= $item['img'] ?>" class="rounded border" style="width: 45px; height: 45px; object-fit: cover;"></td>
                                    <td><span class="small fw-bold"><?= $item['name'] ?></span></td>
                                    <td class="text-center small"><?= $item['qty'] ?>x</td>
                                    <td class="text-end fw-bold small">Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span class="h4 fw-bold text-danger mb-0">Rp <?= number_format($pesanan_dipilih['total'], 0, ',', '.') ?></span>
                    </div>

                    <div class="d-flex gap-2">
                        <button onclick="window.print()" class="btn btn-outline-dark px-4 rounded-pill fw-bold">
                            <i class="bi bi-printer me-2"></i> Cetak
                        </button>
                        <button id="btnSelesai" onclick="selesaikanPesanan()" class="btn btn-success flex-grow-1 rounded-pill fw-bold" style="background-color: var(--forest-green); border: none;">
                            <i class="bi bi-check-circle me-2"></i> Selesaikan Pesanan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selesaikanPesanan() {
    Swal.fire({
        title: 'Selesaikan Pesanan?',
        text: "Pesanan akan ditandai sebagai 'Sudah Dikirim'!",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#82ba6a',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Kirim Sekarang!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Simulasi Perubahan Status di UI
            document.getElementById('statusBadge').innerHTML = "SUDAH DIKIRIM";
            document.getElementById('statusBadge').className = "badge bg-dark text-white rounded-pill px-3";
            document.getElementById('btnSelesai').disabled = true;
            document.getElementById('btnSelesai').innerHTML = "<i class='bi bi-check-all me-2'></i> Pesanan Selesai";
            
            Swal.fire(
                'Berhasil!',
                'Status pesanan telah diperbarui.',
                'success'
            );
        }
    })
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>