<?php
session_start();

/**
 * 1. PROTEKSI ADMIN (SISTEM SESI TERPISAH)
 * Dashboard tetap bisa terbuka meski sudah logout (status Offline).
 */
$is_admin = isset($_SESSION['admin_login']);

/**
 * 2. LOGIKA PROSES KIRIM (SINKRONISASI DUA ARAH)
 * Admin mengupdate master data DAN folder data user yang bersangkutan.
 */
if (isset($_POST['konfirmasi_kirim'])) {
    $id_target = $_POST['id_order'];
    $no_resi = $_POST['no_resi'];

    // Update di Gudang Master (Untuk Tampilan Admin)
    if (isset($_SESSION['riwayat_pesanan'][$id_target])) {
        $_SESSION['riwayat_pesanan'][$id_target]['status'] = 'Dikirim';
        $_SESSION['riwayat_pesanan'][$id_target]['resi'] = $no_resi;
        
        // Cari email pemilik pesanan ini
        $email_pembeli = $_SESSION['riwayat_pesanan'][$id_target]['email_pembeli'] ?? '';

        // --- UPDATE DI GUDANG USER (SINKRON KE HALAMAN ORDERS USER) ---
        if (!empty($email_pembeli) && isset($_SESSION['riwayat_per_user'][$email_pembeli][$id_target])) {
            $_SESSION['riwayat_per_user'][$email_pembeli][$id_target]['status'] = 'Dikirim';
            $_SESSION['riwayat_per_user'][$email_pembeli][$id_target]['resi'] = $no_resi;
        }
    }
    header("Location: admin_pesanan.php?status=success_sent");
    exit;
}

// 3. AMBIL DATA PESANAN MASTER
$daftar_pesanan = $_SESSION['riwayat_pesanan'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk - Admin Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --forest-green: #82ba6a; }
        body { background-color: #f4f7f6; display: flex; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: white; border-right: 1px solid #e0e0e0; padding: 25px; flex-shrink: 0; position: sticky; top: 0; height: 100vh; }
        .nav-link { color: #666; font-weight: 500; padding: 12px 15px; margin-bottom: 5px; border-radius: 10px; transition: 0.2s; text-decoration: none; display: block; }
        .nav-link:hover { background: #f8f9fa; color: var(--forest-green); }
        .nav-link.active { background: var(--forest-green); color: white !important; }
        
        /* Main Content */
        .main-content { flex-grow: 1; padding: 40px; }
        .order-detail-card { border-radius: 18px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); overflow: hidden; background: white; transition: 0.3s; }
        .product-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
        .address-box { background: #f8f9fa; border-radius: 12px; border: 1px dashed #ddd; }
    </style>
</head>
<body>

<div class="sidebar d-none d-md-block shadow-sm">
    <div class="d-flex align-items-center mb-4">
        <span class="fs-4 me-2">🍎</span>
        <h5 class="fw-bold text-success mb-0">CHEEKY ADMIN</h5>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="admin_dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a class="nav-link" href="admin_produk.php"><i class="bi bi-box-seam me-2"></i> Kelola Produk</a>
        <a class="nav-link active" href="admin_pesanan.php"><i class="bi bi-cart-check me-2"></i> Pesanan Masuk</a>
        <a class="nav-link" href="admin_pengguna.php"><i class="bi bi-people me-2"></i> Pengguna</a>
        <hr class="my-4">
        <a class="nav-link text-danger" href="javascript:void(0)" onclick="prosesLogout()">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-dark">Pesanan Masuk</h3>
            <p class="text-muted">Kelola pengiriman produk kepada pelanggan.</p>
        </div>
        <div class="bg-white p-2 px-3 rounded-pill shadow-sm border">
            <small class="text-muted">Status: </small>
            <span id="status-dot" class="fw-bold <?= $is_admin ? 'text-success' : 'text-danger' ?>">
                <i class="bi bi-circle-fill small"></i> 
                <span id="status-text"><?= $is_admin ? 'Online' : 'Offline' ?></span>
            </span>
        </div>
    </div>

    <?php if (empty($daftar_pesanan)): ?>
        <div class="card border-0 shadow-sm p-5 text-center rounded-4">
            <i class="bi bi-inbox text-muted fs-1"></i>
            <p class="mt-2 text-muted">Belum ada pesanan yang masuk.</p>
        </div>
    <?php else: ?>
        <?php foreach (array_reverse($daftar_pesanan) as $id => $order): 
            $status = $order['status'] ?? 'Diproses';
            $email_buyer = $order['email_pembeli'] ?? '';
            
            // Ambil alamat dari pembeli
            $alamat = $_SESSION['alamat_per_user'][$email_buyer][0] ?? null;

            $badge_class = 'bg-warning text-dark'; 
            if ($status == 'Dikirim') $badge_class = 'bg-primary text-white';
            if ($status == 'Sampai') $badge_class = 'bg-success text-white';
        ?>
        <div class="card order-detail-card mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <span class="fw-bold text-success"><i class="bi bi-hash"></i><?= $order['id_order'] ?></span>
                    <br><small class="text-muted" style="font-size: 11px;">Pembeli: <?= $email_buyer ?></small>
                </div>
                <span class="badge <?= $badge_class ?> rounded-pill px-3 py-2">
                    <i class="bi bi-info-circle me-1"></i> <?= $status ?>
                </span>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="row">
                    <div class="col-md-7 border-end">
                        <p class="small fw-bold text-muted text-uppercase mb-3">Item Belanja</p>
                        <?php foreach ($order['item'] as $item): ?>
                        <div class="d-flex align-items-center mb-3">
                            <img src="<?= $item['img'] ?>" class="product-thumb border shadow-sm">
                            <div class="ms-3">
                                <div class="small fw-bold text-dark"><?= $item['name'] ?></div>
                                <div class="small text-muted"><?= $item['qty'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <hr class="opacity-50">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Bayar:</span>
                            <span class="fw-bold text-danger fs-5">Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                    
                    <div class="col-md-5 ps-md-4 mt-3 mt-md-0 d-flex flex-column">
                        <p class="small fw-bold text-muted text-uppercase mb-3">Tujuan Pengiriman</p>
                        <?php if($alamat): ?>
                            <div class="p-3 address-box mb-3">
                                <h6 class="mb-0 fw-bold small text-dark"><?= $alamat['penerima'] ?></h6>
                                <p class="small mb-1 text-dark"><?= $alamat['telepon'] ?></p>
                                <p class="small text-muted mb-0" style="font-size: 11px;"><?= $alamat['detail'] ?></p>
                            </div>
                        <?php else: ?>
                            <div class="p-3 address-box mb-3 text-center">
                                <small class="text-muted italic">Alamat tidak ditemukan / User belum setting alamat</small>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-auto">
                            <?php if ($status == 'Sampai'): ?>
                                <div class="alert alert-success py-2 rounded-pill text-center border-0 small fw-bold mb-0 shadow-sm">
                                    <i class="bi bi-check-all me-1"></i> DITERIMA OLEH PELANGGAN
                                </div>
                            <?php elseif ($status == 'Dikirim'): ?>
                                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 text-center border border-primary border-opacity-25">
                                    <small class="d-block fw-bold"><i class="bi bi-truck me-1"></i> SEDANG DIKIRIM</small>
                                    <small class="small">No. Resi: <strong><?= $order['resi'] ?></strong></small>
                                </div>
                            <?php else: ?>
                                <button class="btn btn-success w-100 fw-bold rounded-pill py-2 shadow" 
                                        data-bs-toggle="modal" data-bs-target="#modalResi<?= str_replace('-', '', $order['id_order']) ?>">
                                    <i class="bi bi-send me-1"></i> INPUT RESI & KIRIM
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalResi<?= str_replace('-', '', $order['id_order']) ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="fw-bold">Proses Pengiriman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="" method="POST">
                        <div class="modal-body">
                            <input type="hidden" name="id_order" value="<?= $order['id_order'] ?>">
                            <div class="mb-3">
                                <label class="small fw-bold text-muted mb-2">MASUKKAN NOMOR RESI</label>
                                <input type="text" name="no_resi" class="form-control rounded-3 py-2 border-success shadow-sm" placeholder="Contoh: JNE12345678..." required>
                                <div class="mt-3 p-3 bg-light rounded-3" style="font-size: 11px;">
                                    <i class="bi bi-lightning-fill text-warning me-1"></i> <strong>Sistem Otomatis:</strong> Setelah konfirmasi, status di halaman <strong>"Lacak Pesanan"</strong> milik pelanggan akan otomatis berubah.
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="konfirmasi_kirim" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">Konfirmasi & Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
// FUNGSI LOGOUT AJAX (AGAR TIDAK PINDAH HALAMAN)
function prosesLogout() {
    Swal.fire({
        title: 'Logout?',
        text: "Dashboard admin akan tetap terbuka, namun status Anda berubah menjadi Offline.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#82ba6a',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Logout'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('logout_ajax.php')
            .then(response => response.text())
            .then(data => {
                if (data === "success") {
                    document.getElementById('status-text').innerText = "Offline";
                    document.getElementById('status-dot').classList.replace('text-success', 'text-danger');
                    Swal.fire('Berhasil!', 'Sesi login telah dihapus.', 'success');
                }
            });
        }
    })
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>