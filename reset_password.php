<?php
session_start();

// Proteksi: Jika tidak ada session reset, tendang balik ke forgot_password
if (!isset($_SESSION['email_untuk_reset'])) {
    header("Location: forgot_password.php");
    exit;
}

$email_target = $_SESSION['email_untuk_reset'];

if (isset($_POST['update_password'])) {
    $pass_baru = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if ($pass_baru === $konfirmasi) {
        // UPDATE PASSWORD DI GUDANG UTAMA
        $_SESSION['daftar_user'][$email_target]['password'] = $pass_baru;
        
        // Bersihkan session sementara
        unset($_SESSION['email_untuk_reset']);
        
        // Redirect ke login dengan pesan sukses
        header("Location: login.php?status=reset_success");
        exit;
    } else {
        $error = "Konfirmasi password tidak cocok!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #FAF9F6; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card-reset { width: 100%; max-width: 400px; border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="card card-reset p-4 mx-3">
    <h4 class="fw-bold text-center text-success mb-3">Buat Password Baru</h4>
    <p class="text-center text-muted small mb-4">Email: <strong><?= $email_target ?></strong></p>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger small py-2"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Password Baru</label>
            <input type="password" name="password" class="form-control" placeholder="Min 6 karakter" required minlength="6">
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold">Konfirmasi Password Baru</label>
            <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password" required>
        </div>
        <button type="submit" name="update_password" class="btn btn-success w-100 fw-bold py-2 rounded-pill shadow-sm">SIMPAN PASSWORD</button>
    </form>
</div>

</body>
</html>