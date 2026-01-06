<?php
session_start();

/**
 * 1. PROTEKSI ADMIN (SISTEM SESI TERPISAH)
 * Dashboard tetap bisa terbuka untuk monitoring, namun status (Online/Offline) 
 * tergantung pada variabel $_SESSION['admin_login'].
 */
$is_admin = isset($_SESSION['admin_login']);

/**
 * 2. LOGIKA HAPUS PENGGUNA
 * Menghapus seluruh jejak data pengguna dari session global.
 */
if (isset($_GET['hapus_email']) && $is_admin) {
    $email_target = $_GET['hapus_email'];
    $email_admin_utama = 'admin@gmail.com'; 

    // Jangan izinkan menghapus akun admin utama
    if ($email_target !== $email_admin_utama) {
        // A. Hapus dari daftar akun (login data)
        if (isset($_SESSION['daftar_user'][$email_target])) {
            unset($_SESSION['daftar_user'][$email_target]);
        }
        
        // B. Hapus data alamat terkait
        if (isset($_SESSION['alamat_per_user'][$email_target])) {
            unset($_SESSION['alamat_per_user'][$email_target]);
        }

        // C. Hapus riwayat pesanan personal
        if (isset($_SESSION['riwayat_per_user'][$email_target])) {
            unset($_SESSION['riwayat_per_user'][$email_target]);
        }

        // D. Bersihkan dari Master Rekap Pesanan Admin
        if (isset($_SESSION['riwayat_pesanan'])) {
            foreach ($_SESSION['riwayat_pesanan'] as $id => $order) {
                if (($order['email_pembeli'] ?? '') === $email_target) {
                    unset($_SESSION['riwayat_pesanan'][$id]);
                }
            }
        }

        header("Location: admin_pengguna.php?status=deleted");
        exit;
    }
}

// 3. AMBIL DATA PENGGUNA
$daftar_pengguna = $_SESSION['daftar_user'] ?? [];
$email_saat_ini = $_SESSION['admin_login']['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - Cheeky Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --forest-green: #82ba6a; }
        body { background-color: #f4f7f6; display: flex; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; background: white; border-right: 1px solid #e0e0e0; padding: 25px; flex-shrink: 0; position: sticky; top: 0; height: 100vh; }
        .nav-link { color: #666; font-weight: 500; padding: 12px 15px; margin-bottom: 5px; border-radius: 10px; text-decoration: none; display: block; transition: 0.2s; }
        .nav-link:hover { background: #f8f9fa; color: var(--forest-green); }
        .nav-link.active { background: var(--forest-green); color: white !important; }
        .main-content { flex-grow: 1; padding: 40px; }
        .user-card { border: none; border-radius: 18px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: white; }
        .avatar-circle { width: 40px; height: 40px; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }
        
        .status-online { color: #28a745; font-weight: bold; }
        .status-offline { color: #6c757d; }
        .bg-online { background-color: var(--forest-green); border: 3px solid #e8f5e9; }
        .bg-offline { background-color: #adb5bd; border: 3px solid #f8f9fa; }
    </style>
</head>
<body>

<div class="sidebar d-none d-md-block shadow-sm">
    <div class="d-flex align-items-center mb-4 text-success">
        <span class="fs-4 me-2">🍎</span>
        <h5 class="fw-bold mb-0">CHEEKY ADMIN</h5>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="admin_dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a class="nav-link" href="admin_produk.php"><i class="bi bi-box-seam me-2"></i> Kelola Produk</a>
        <a class="nav-link" href="admin_pesanan.php"><i class="bi bi-cart-check me-2"></i> Pesanan</a>
        <a class="nav-link active" href="admin_pengguna.php"><i class="bi bi-people me-2"></i> Pengguna</a>
        <hr class="my-4">
        <a class="nav-link text-danger" href="javascript:void(0)" onclick="prosesLogout()">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-dark">Daftar Pengguna</h3>
            <p class="text-muted small">Kelola data akun pembeli dan pantau status aktif.</p>
        </div>
        <div class="bg-white p-2 px-3 rounded-pill shadow-sm border text-end">
            <small class="text-muted">Sesi Anda: </small>
            <span id="status-dot" class="fw-bold <?= $is_admin ? 'text-success' : 'text-danger' ?>">
                <i class="bi bi-circle-fill small"></i> 
                <span id="status-text"><?= $is_admin ? 'Online' : 'Offline' ?></span>
            </span>
        </div>
    </div>

    

    <div class="card user-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="ps-4 py-3">Profil Pengguna</th>
                        <th>Alamat Email</th>
                        <th>Hak Akses</th>
                        <th>Status</th>
                        <th class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($daftar_pengguna)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-2 opacity-25"></i>
                                Belum ada pengguna yang terdaftar di sistem.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($daftar_pengguna as $email => $user): 
                            $is_me = ($email === $email_saat_ini);
                            $status = $user['status_aktif'] ?? 'offline';
                        ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-3 shadow-sm <?= ($status == 'online') ? 'bg-online' : 'bg-offline' ?>">
                                        <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">
                                            <?= htmlspecialchars($user['nama']) ?>
                                            <?php if($is_me): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success ms-1 small fw-normal" style="font-size: 10px;">Login Sekarang</span>
                                            <?php endif; ?>
                                        </div>
                                        <small class="text-muted" style="font-size: 10px;">Terdaftar: <?= date('d/m/Y') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="text-muted small"><?= htmlspecialchars($email) ?></span></td>
                            <td>
                                <span class="badge <?= ($email === 'admin@gmail.com') ? 'bg-dark' : 'bg-light text-dark border' ?> fw-normal">
                                    <?= ($email === 'admin@gmail.com') ? 'Administrator' : 'Customer' ?>
                                </span>
                            </td>
                            <td>
                                <span class="<?= ($status == 'online') ? 'status-online' : 'status-offline' ?> small">
                                    <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> <?= ucfirst($status) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if(!$is_me && $email !== 'admin@gmail.com'): ?>
                                    <button onclick="konfirmasiHapus('<?= $email ?>')" class="btn btn-sm btn-outline-danger border-0">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php elseif($email === 'admin@gmail.com' && !$is_me): ?>
                                    <span class="text-muted small">Protected</span>
                                <?php else: ?>
                                    <i class="bi bi-shield-check text-success"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// FUNGSI LOGOUT AJAX (AGAR STATUS TERUPDATE)
function prosesLogout() {
    Swal.fire({
        title: 'Logout Admin?',
        text: "Anda akan keluar dari panel manajemen.",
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
                    window.location.href = 'login_admin.php';
                }
            });
        }
    })
}

// FUNGSI HAPUS PENGGUNA DENGAN SWEETALERT
function konfirmasiHapus(email) {
    Swal.fire({
        title: 'Hapus Akun?',
        html: "Menghapus <b>" + email + "</b> akan melenyapkan riwayat belanja dan alamatnya secara permanen!",
        icon: 'error',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Hapus Permanen',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'admin_pengguna.php?hapus_email=' + email;
        }
    })
}

// Auto-hide alert status if exists
const urlParams = new URLSearchParams(window.location.search);
if(urlParams.get('status') === 'deleted') {
    Swal.fire('Terhapus!', 'Data pengguna telah dibersihkan.', 'success');
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>