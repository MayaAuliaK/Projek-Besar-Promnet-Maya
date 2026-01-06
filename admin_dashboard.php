<?php
session_start();

/**
 * 1. PROTEKSI HALAMAN (SANGAT PENTING)
 * Agar Admin tidak "mental", kita cek kunci spesifik admin_login.
 */
if (!isset($_SESSION['admin_login'])) {
    // Jika tidak ada sesi admin, arahkan ke login khusus admin, bukan login user biasa
    header("Location: login_admin.php");
    exit;
}

$is_admin = true; // Karena sudah melewati proteksi di atas

// 2. AMBIL DATA DARI SESSION
$daftar_pesanan = $_SESSION['riwayat_pesanan'] ?? [];
$daftar_user    = $_SESSION['daftar_user'] ?? [];

// 3. LOGIKA PENGHITUNGAN DINAMIS
$pendapatan = 0;
$perlu_dikirim = 0;
$sudah_sampai = 0;
$user_online = 0; 

// A. Hitung Statistik User (Pembeli yang sedang online)
foreach ($daftar_user as $user) {
    if (($user['status_aktif'] ?? '') === 'online') {
        $user_online++;
    }
}

// B. Hitung Statistik Pesanan
if (!empty($daftar_pesanan)) {
    foreach ($daftar_pesanan as $p) {
        $pendapatan += $p['total'] ?? 0;
        $st = $p['status'] ?? 'Diproses';

        if ($st === 'Diproses') {
            $perlu_dikirim++;
        } elseif ($st === 'Sampai') {
            $sudah_sampai++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --forest-green: #82ba6a; --dark-green: #5a8a44; }
        body { background-color: #f4f7f6; display: flex; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; background: white; border-right: 1px solid #e0e0e0; padding: 25px; flex-shrink: 0; position: sticky; top: 0; height: 100vh; }
        .nav-link { color: #666; font-weight: 500; padding: 12px 15px; margin-bottom: 5px; border-radius: 10px; transition: 0.2s; text-decoration: none; display: block; }
        .nav-link:hover { background: #f8f9fa; color: var(--forest-green); }
        .nav-link.active { background: var(--forest-green); color: white !important; }
        .main-content { flex-grow: 1; padding: 40px; }
        .stat-card { border: none; border-radius: 18px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: 0.3s; background: white; }
        .stat-card:hover { transform: translateY(-5px); }
        .icon-box { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
    </style>
</head>
<body>

<div class="sidebar d-none d-md-block shadow-sm">
    <div class="d-flex align-items-center mb-4">
        <span class="fs-4 me-2">🍎</span>
        <h5 class="fw-bold text-success mb-0">CHEEKY ADMIN</h5>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link active" href="admin_dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a class="nav-link" href="admin_produk.php"><i class="bi bi-box-seam me-2"></i> Kelola Produk</a>
        <a class="nav-link" href="admin_pesanan.php"><i class="bi bi-cart-check me-2"></i> Pesanan Masuk</a>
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
            <h3 class="fw-bold mb-0 text-dark">Ringkasan Toko</h3>
            <p class="text-muted small">Halo Admin, berikut aktivitas toko hari ini.</p>
        </div>
        <div class="bg-white p-2 px-3 rounded-pill shadow-sm border text-end">
            <small class="text-muted">Status: </small>
            <span id="status-dot" class="fw-bold text-success">
                <i class="bi bi-circle-fill small"></i> 
                <span id="status-text">Online</span>
            </span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-success bg-opacity-10 text-success me-3"><i class="bi bi-wallet2"></i></div>
                    <div>
                        <small class="text-muted d-block">Total Pendapatan</small>
                        <span class="fw-bold">Rp <?= number_format($pendapatan, 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary me-3"><i class="bi bi-people"></i></div>
                    <div>
                        <small class="text-muted d-block">Customer Online</small>
                        <span class="fw-bold text-primary"><?= $user_online ?> Aktif</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-warning bg-opacity-10 text-warning me-3"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <small class="text-muted d-block">Perlu Dikirim</small>
                        <span class="fw-bold"><?= $perlu_dikirim ?> Pesanan</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-info bg-opacity-10 text-info me-3"><i class="bi bi-check2-all"></i></div>
                    <div>
                        <small class="text-muted d-block">Selesai</small>
                        <span class="fw-bold"><?= $sudah_sampai ?> Pesanan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Pesanan Masuk Terbaru</h5>
            <a href="admin_pesanan.php" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold">Lihat Semua</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($daftar_pesanan)): ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada pesanan masuk.</td></tr>
                        <?php else: ?>
                            <?php 
                            $pesanan_terbaru = array_slice(array_reverse($daftar_pesanan), 0, 5);
                            foreach($pesanan_terbaru as $order): 
                                $current_status = $order['status'] ?? 'Diproses';
                                $badge_color = 'bg-warning text-dark';
                                if($current_status == 'Dikirim') $badge_color = 'bg-primary text-white';
                                if($current_status == 'Sampai') $badge_color = 'bg-success text-white';
                            ?>
                            <tr>
                                <td class="ps-4 fw-bold text-success"><?= htmlspecialchars($order['id_order']) ?></td>
                                <td><?= htmlspecialchars($order['tanggal']) ?></td>
                                <td class="fw-bold">Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                                <td><span class="badge rounded-pill <?= $badge_color ?> px-3 small"><?= $current_status ?></span></td>
                                <td class="text-center">
                                    <a href="admin_pesanan.php" class="btn btn-sm btn-light border rounded-pill px-3">Kelola</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function prosesLogout() {
    Swal.fire({
        title: 'Keluar dari Admin?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#82ba6a',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Keluar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('logout_ajax.php')
            .then(() => {
                // ARAHKAN KE LOGIN KHUSUS ADMIN
                window.location.href = 'login_admin.php'; 
            });
        }
    })
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>