<?php
session_start();

$error = "";

/**
 * 1. PROTEKSI HALAMAN (FLEKSIBEL)
 * Kita hanya lempar ke index kalau dia sudah login sebagai Customer.
 * Sesi Admin dibiarkan saja supaya kamu bisa ngetes kedua akun sekaligus.
 */
if (isset($_SESSION['customer_login'])) {
    header("Location: index.php");
    exit;
}

/**
 * 2. LOGIKA PROSES LOGIN CUSTOMER
 */
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // Cek apakah email ini adalah admin (Mengingatkan agar lewat pintu belakang)
    if ($email === 'admin@gmail.com') {
        $error = "Email admin terdeteksi. Silakan gunakan login_admin.php";
    } 
    // Cek data pendaftaran di dalam Session
    elseif (isset($_SESSION['daftar_user'][$email])) {
        $user_data = $_SESSION['daftar_user'][$email];
        
        // Verifikasi password
        if ($user_data['password'] == $pass) {
            
            // Set status online agar Admin bisa lihat di dashboard
            $_SESSION['daftar_user'][$email]['status_aktif'] = 'online';
            
            // Buat kunci sesi Customer
            $_SESSION['customer_login'] = [
                'nama'  => $user_data['nama'],
                'email' => $email,
                'role'  => 'Customer'
            ];
            
            // Sesi email untuk kebutuhan fitur lain (keranjang/alamat)
            $_SESSION['user_email'] = $email; 

            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah! Silakan cek kembali.";
        }
    } else {
        $error = "Email tidak terdaftar! Silakan Daftar Akun terlebih dahulu.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Member - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { 
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('img/login.png'); 
            background-size: cover; 
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
        }
        .auth-card { 
            background: rgba(255, 255, 255, 0.95); 
            border-radius: 20px; 
            width: 100%; 
            max-width: 400px; 
            padding: 40px; 
            margin: auto; 
            backdrop-filter: blur(5px);
            border-bottom: 5px solid #82ba6a;
        }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #ddd; }
        .form-control:focus { border-color: #82ba6a; box-shadow: none; }
        .btn-login { 
            background-color: #82ba6a; 
            color: white; 
            border-radius: 10px; 
            padding: 12px; 
            font-weight: bold; 
            border: none; 
            transition: 0.3s; 
        }
        .btn-login:hover { background-color: #6a9a55; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container">
    <div class="auth-card shadow-lg">
        <div class="text-center mb-4">
            <div style="font-size: 3rem;">🍎</div>
            <h2 class="fw-bold" style="color: #82ba6a;">LOGIN MEMBER</h2>
            <p class="text-muted small">Masuk untuk belanja produk segar!</p>
        </div>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'sukses_daftar'): ?>
            <div class="alert alert-success p-2 small text-center border-0" style="border-radius: 10px;">
                <i class="bi bi-check-circle-fill me-1"></i> Daftar berhasil! Silakan login.
            </div>
        <?php endif; ?>

        <?php if($error != ""): ?>
            <div class="alert alert-danger p-2 small text-center border-0" style="border-radius: 10px;">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="small fw-bold mb-1 text-dark">Email Pembeli</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0" style="border-radius: 10px 0 0 10px;"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" placeholder="nama@email.com" required style="border-radius: 0 10px 10px 0;">
                </div>
            </div>
            
            <div class="mb-2">
                <label class="small fw-bold mb-1 text-dark">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0" style="border-radius: 10px 0 0 10px;"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required style="border-radius: 0 10px 10px 0;">
                </div>
            </div>

            <div class="text-end mb-4">
                <a href="forgot_password.php" class="text-decoration-none small text-muted italic">Lupa Password?</a>
            </div>
            
            <button type="submit" name="login" class="btn btn-login w-100 shadow-sm">MASUK SEKARANG</button>
            
            <div class="text-center mt-4">
                <p class="small text-muted mb-0">Belum punya akun?</p>
                <a href="register.php" class="text-success fw-bold text-decoration-none">Daftar Akun Member</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>