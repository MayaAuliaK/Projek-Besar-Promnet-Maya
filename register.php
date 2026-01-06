<?php
session_start();

// 1. Buat gudang user jika belum ada
if (!isset($_SESSION['daftar_user'])) {
    $_SESSION['daftar_user'] = [];
}

// 2. LOGIKA REGISTER
if (isset($_POST['register'])) {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // Validasi apakah email sudah ada
    if (isset($_SESSION['daftar_user'][$email])) {
        $error = "Email ini sudah terdaftar!";
    } else {
        // SIMPAN KE SESSION (Menambahkan status_aktif untuk Admin)
        $_SESSION['daftar_user'][$email] = [
            'nama' => $nama,
            'email' => $email,
            'password' => $pass,
            'status_aktif' => 'offline', // Default saat baru daftar
            'tgl_daftar' => date('d M Y')
        ];

        header("Location: login.php?status=sukses_daftar");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('img/login.png'); 
            background-size: cover; 
            background-position: center;
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            font-family: 'Segoe UI', sans-serif;
        }
        .auth-card { 
            background: white; 
            border-radius: 20px; 
            width: 100%; 
            max-width: 400px; 
            padding: 40px; 
            margin: auto; 
        }
        .btn-danger { background: #ff4d4d; border: none; transition: 0.3s; }
        .btn-danger:hover { background: #ff3333; transform: translateY(-2px); }
        .form-control { border-radius: 10px; background: #f8f9fa; }
    </style>
</head>
<body>
<div class="container">
    <div class="auth-card shadow-lg">
        <h2 class="text-center fw-bold text-danger mb-4">🍎 REGISTER</h2>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger small py-2 border-0 shadow-sm"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="small fw-bold mb-1">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold mb-1">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@gmail.com" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold mb-1">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            
            <button type="submit" name="register" class="btn btn-danger w-100 fw-bold py-2 shadow-sm mt-2">
                DAFTAR SEKARANG
            </button>
            
            <p class="text-center mt-4 small text-muted">
                Sudah punya akun? <a href="login.php" class="text-danger text-decoration-none fw-bold">Login</a>
            </p>
        </form>
    </div>
</div>



</body>
</html>