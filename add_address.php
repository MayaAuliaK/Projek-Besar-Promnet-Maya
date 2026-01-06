<?php
session_start();

/**
 * 1. PROTEKSI HALAMAN (SINKRON DENGAN LOGIN)
 * Menggunakan customer_login agar sesuai dengan kunci login pembeli.
 */
if (!isset($_SESSION['customer_login'])) {
    header("Location: login.php");
    exit;
}

/**
 * 2. TANGKAP IDENTITAS USER
 * Mengambil email langsung dari array customer_login.
 */
$user_data = $_SESSION['customer_login'];
$email_user = $user_data['email'] ?? 'guest';

/**
 * 3. LOGIKA SIMPAN DATA
 */
if (isset($_POST['simpan_alamat'])) {
    $label    = $_POST['label'];
    $penerima = $_POST['penerima'];
    $telepon  = $_POST['telepon'];
    $detail   = $_POST['detail'];

    // Simpan ke dalam gudang data alamat berdasarkan email user yang aktif
    $_SESSION['alamat_per_user'][$email_user][] = [
        'label'    => $label,
        'penerima' => $penerima,
        'telepon'  => $telepon,
        'detail'   => $detail
    ];

    // Redirect kembali ke halaman daftar alamat
    header("Location: address.php?status=success");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Alamat - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --forest-green: #82ba6a; }
        body { background-color: #FAF9F6; font-family: 'Segoe UI', sans-serif; }
        .form-control:focus, .form-select:focus { 
            border-color: var(--forest-green); 
            box-shadow: 0 0 0 0.25rem rgba(130, 186, 106, 0.15); 
        }
        .btn-save { 
            background-color: var(--forest-green); 
            color: white; border: none; font-weight: bold;
            padding: 14px; border-radius: 12px; width: 100%; transition: 0.3s;
        }
        .btn-save:hover { background-color: #6a9a55; color: white; transform: translateY(-2px); }
        .card-form { border-radius: 20px; border: none; }
    </style>
</head>
<body>

<nav class="navbar sticky-top shadow-sm bg-white">
    <div class="container d-flex justify-content-start align-items-center">
        <a href="address.php" class="text-dark me-3 fs-4"><i class="bi bi-arrow-left"></i></a>
        <h6 class="mb-0 fw-bold">Tambah Alamat Baru</h6>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="card card-form shadow-sm p-4">
        <div class="text-center mb-4">
            <div class="bg-light d-inline-block p-3 rounded-circle mb-2">
                <i class="bi bi-geo-alt-fill text-success" style="font-size: 2rem;"></i>
            </div>
            <p class="text-muted small">Pastikan data pengiriman sudah benar agar paket sampai dengan selamat.</p>
        </div>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted text-uppercase">Label Alamat</label>
                <select name="label" class="form-select shadow-sm" required>
                    <option value="" disabled selected>Pilih Label...</option>
                    <option value="Rumah">Rumah</option>
                    <option value="Kantor">Kantor</option>
                    <option value="Apartemen">Apartemen</option>
                    <option value="Kos">Kos</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted text-uppercase">Nama Penerima</label>
                <input type="text" name="penerima" class="form-control shadow-sm" placeholder="Contoh: Budi Sudarsono" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted text-uppercase">Nomor Telepon</label>
                <input type="tel" name="telepon" class="form-control shadow-sm" placeholder="0812xxxx" required>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted text-uppercase">Alamat Lengkap</label>
                <textarea name="detail" class="form-control shadow-sm" rows="4" placeholder="Nama jalan, blok, nomor rumah, RT/RW, Kecamatan, Kota..." required></textarea>
            </div>

            <button type="submit" name="simpan_alamat" class="btn btn-save shadow">
                <i class="bi bi-plus-circle me-2"></i>SIMPAN ALAMAT SEKARANG
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>