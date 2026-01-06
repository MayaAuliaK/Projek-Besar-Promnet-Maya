<?php
session_start();

// 1. PROTEKSI HALAMAN
if (!isset($_SESSION['user_login'])) {
    header("Location: login.php");
    exit;
}

$email_user = $_SESSION['user_email'] ?? '';
$id_alamat = $_GET['id'] ?? null;

// 2. AMBIL DATA LAMA
// Pastikan alamat yang diedit memang ada di laci user ini
if ($id_alamat === null || !isset($_SESSION['alamat_per_user'][$email_user][$id_alamat])) {
    header("Location: address.php");
    exit;
}

$data_lama = $_SESSION['alamat_per_user'][$email_user][$id_alamat];

// 3. LOGIKA SIMPAN PERUBAHAN
if (isset($_POST['update_alamat'])) {
    $label    = $_POST['label'];
    $penerima = $_POST['penerima'];
    $telepon  = $_POST['telepon'];
    $detail   = $_POST['detail'];

    // Timpa data lama di index yang sama
    $_SESSION['alamat_per_user'][$email_user][$id_alamat] = [
        'label'    => $label,
        'penerima' => $penerima,
        'telepon'  => $telepon,
        'detail'   => $detail
    ];

    header("Location: address.php?status=updated");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alamat - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --forest-green: #82ba6a; }
        body { background-color: #FAF9F6; font-family: 'Segoe UI', sans-serif; }
        .form-control:focus, .form-select:focus { 
            border-color: var(--forest-green); 
            box-shadow: 0 0 0 0.25rem rgba(130, 186, 106, 0.15); 
        }
        .btn-update { 
            background-color: var(--forest-green); 
            color: white; 
            border: none; 
            font-weight: bold;
            padding: 14px;
            border-radius: 12px;
            width: 100%;
        }
    </style>
</head>
<body>

<nav class="navbar sticky-top shadow-sm bg-white">
    <div class="container d-flex justify-content-start align-items-center">
        <a href="address.php" class="text-dark me-3 fs-4"><i class="bi bi-arrow-left"></i></a>
        <h6 class="mb-0 fw-bold">Edit Alamat Pengiriman</h6>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted text-uppercase">Label Alamat</label>
                <select name="label" class="form-select shadow-sm" required>
                    <?php 
                    $labels = ["Rumah", "Kantor", "Apartemen", "Kos", "Lainnya"];
                    foreach($labels as $l): ?>
                        <option value="<?= $l ?>" <?= ($data_lama['label'] == $l) ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted text-uppercase">Nama Penerima</label>
                <input type="text" name="penerima" class="form-control shadow-sm" value="<?= htmlspecialchars($data_lama['penerima']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted text-uppercase">Nomor Telepon</label>
                <input type="tel" name="telepon" class="form-control shadow-sm" value="<?= htmlspecialchars($data_lama['telepon']) ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted text-uppercase">Alamat Lengkap</label>
                <textarea name="detail" class="form-control shadow-sm" rows="4" required><?= htmlspecialchars($data_lama['detail']) ?></textarea>
            </div>

            <button type="submit" name="update_alamat" class="btn btn-update shadow">
                <i class="bi bi-save me-2"></i>SIMPAN PERUBAHAN
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>