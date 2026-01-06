<?php
session_start();

$error = "";

/**
 * LOGIKA LOGIN ADMIN
 */
if (isset($_POST['login_admin'])) {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // 1. Cek apakah database admin (session) sudah ada
    if (isset($_SESSION['akun_admin_master'][$email])) {
        $data = $_SESSION['akun_admin_master'][$email];
        
        // 2. Verifikasi Password
        if ($data['password'] === $pass) {
            // Berikan kunci sesi login admin
            $_SESSION['admin_login'] = [
                'nama'  => $data['nama'],
                'email' => $email,
                'role'  => 'Admin'
            ];
            
            // Redirect ke dashboard admin
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Password yang Anda masukkan salah!";
        }
    } else {
        $error = "Email admin tidak terdaftar di sistem!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f8f9fa; /* Latar Belakang Netral */
            display: flex; 
            align-items: center; 
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            overflow: hidden;
            background: white;
        }
        .card-header-admin {
            background-color: #343a40; /* Header Gelap Profesional */
            color: white;
            padding: 30px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #e0e0e0;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #82ba6a;
        }
        .btn-login-admin {
            background-color: #82ba6a; /* Hijau Khas Cheeky Apple */
            color: white;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
            border: none;
        }
        .btn-login-admin:hover {
            background-color: #6a9a55;
            transform: translateY(-2px);
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card login-card mx-auto" style="max-width: 400px;">
        <div class="card-header-admin text-center">
            <div style="font-size: 2.5rem;">🔐</div>
            <h4 class="fw-bold mb-0">ADMIN LOGIN</h4>
            <p class="small mb-0 opacity-75">Panel Kendali Toko</p>
        </div>
        <div class="card-body p-4">
            
            <?php if($error != ""): ?>
                <div class="alert alert-danger border-0 small text-center mb-4" style="border-radius: 12px;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-1">EMAIL ADMIN</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control border-start-0" placeholder="admin@email.com" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="small fw-bold text-muted mb-1">PASSWORD</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" name="login_admin" class="btn btn-login-admin w-100 shadow-sm mb-3">
                    MASUK KE PANEL
                </button>
                
                <div class="text-center">
                    <p class="small text-muted mb-0">Belum punya akun pengelola?</p>
                    <a href="register_admin.php" class="text-dark fw-bold small text-decoration-none">Daftar Admin Baru</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>