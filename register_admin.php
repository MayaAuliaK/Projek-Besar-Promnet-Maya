<?php
session_start();

$notif = "";

if (isset($_POST['register_admin'])) {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // Simpan di gudang data session khusus admin agar tidak tercampur pembeli
    $_SESSION['akun_admin_master'][$email] = [
        'nama'     => $nama,
        'email'    => $email,
        'password' => $pass
    ];

    $notif = "sukses";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Admin - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f8f9fa; /* Warna Netral */
            display: flex; 
            align-items: center; 
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .register-card { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .card-header-green {
            background-color: #82ba6a;
            color: white;
            padding: 30px;
            text-center;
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
        .btn-admin {
            background-color: #343a40;
            color: white;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
            border: none;
        }
        .btn-admin:hover {
            background-color: #212529;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card register-card mx-auto" style="max-width: 450px;">
        <div class="card-header-green text-center">
            <div style="font-size: 2.5rem;">🍎</div>
            <h4 class="fw-bold mb-0">ADMIN REGISTRATION</h4>
            <p class="small mb-0 opacity-75">Daftarkan akun pengelola toko</p>
        </div>
        <div class="card-body p-4">
            
            <?php if($notif == "sukses"): ?>
                <div class="alert alert-success border-0 shadow-sm text-center mb-4" style="border-radius: 12px;">
                    <i class="bi bi-check-circle-fill me-2"></i> Akun Admin Berhasil Dibuat!
                    <br><a href="login_admin.php" class="fw-bold text-success text-decoration-none">Klik Disini untuk Login</a>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-1">NAMA LENGKAP</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                        <input type="text" name="nama" class="form-control border-start-0" placeholder="Contoh: Admin Utama" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-1">EMAIL ADMIN</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control border-start-0" placeholder="admin@gmail.com" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="small fw-bold text-muted mb-1">PASSWORD</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" name="register_admin" class="btn btn-admin w-100 shadow-sm mb-3">
                    DAFTAR AKUN ADMIN
                </button>
                
                <div class="text-center">
                    <a href="login_admin.php" class="text-muted small text-decoration-none">Sudah punya akun? Login di sini</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>