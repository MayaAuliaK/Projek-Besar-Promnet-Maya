<?php
session_start();

$error = "";

if (isset($_POST['verifikasi'])) {
    $email = $_POST['email'];
    $nama  = $_POST['nama']; // Kita gunakan nama lengkap sebagai kunci verifikasi

    // Cek apakah email ada di gudang data
    if (isset($_SESSION['daftar_user'][$email])) {
        $user_data = $_SESSION['daftar_user'][$email];
        
        // Verifikasi apakah nama yang diinput sama dengan nama di session (case insensitive)
        if (strtolower($user_data['nama']) === strtolower($nama)) {
            // Lolos verifikasi, simpan email ke session sementara untuk reset
            $_SESSION['email_untuk_reset'] = $email;
            header("Location: reset_password.php");
            exit;
        } else {
            $error = "Data tidak cocok. Pastikan nama lengkap sesuai saat mendaftar.";
        }
    } else {
        $error = "Email tidak terdaftar dalam sistem kami.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FAF9F6; display: flex; align-items: center; justify-content: center; height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .card-forgot { width: 100%; max-width: 400px; border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-green { background-color: #82ba6a; color: white; border-radius: 12px; font-weight: bold; border: none; }
        .btn-green:hover { background-color: #6a9a55; color: white; }
    </style>
</head>
<body>

<div class="card card-forgot p-4 mx-3">
    <div class="text-center mb-4">
        <h4 class="fw-bold text-success">Verifikasi Akun</h4>
        <p class="text-muted small">Masukkan data Anda untuk meriset password.</p>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger small border-0 py-2"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Email</label>
            <input type="email" name="email" class="form-control" placeholder="akun@mail.com" required>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold">Nama Lengkap Sesuai Akun</label>
            <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
        </div>
        <button type="submit" name="verifikasi" class="btn btn-green w-100 py-2 shadow-sm">LANJUTKAN</button>
        <div class="text-center mt-3">
            <a href="login.php" class="text-decoration-none small text-muted">Batal & Kembali</a>
        </div>
    </form>
</div>

</body>
</html>