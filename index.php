<?php
session_start();

/**
 * 1. CEK LOGIN & AMBIL DATA (SESI CUSTOMER)
 * Menggunakan $_SESSION['customer_login'] agar tidak tabrakan dengan Admin.
 */
if (!isset($_SESSION['customer_login'])) {
    header("Location: login.php");
    exit;
}

// Ambil data dari sesi customer yang baru
$user_data = $_SESSION['customer_login'];
$nama_saat_ini = $user_data['nama'];
$email_saat_ini = $user_data['email'] ?? '';

// --- DATA MASTER PRODUK (Tetap Milikmu) ---
$semua_produk = [
    'wanita' => [
        ['id' => 1, 'name' => 'Red Apple T-Shirt', 'price' => 120000, 'img' => 'img/red-apple.jpg'],
        ['id' => 2, 'name' => 'Yellow Apple T-Shirt', 'price' => 120000, 'img' => 'img/yellow-apple.jpg'],
        ['id' => 3, 'name' => 'Yellow Sea T-Shirt', 'price' => 125000, 'img' => 'img/yellow-sea.jpg'],
        ['id' => 4, 'name' => 'Modern Yellow T-Shirt', 'price' => 130000, 'img' => 'img/modern-yellow.jpg'],
        ['id' => 5, 'name' => 'Yellow Fruits T-Shirt', 'price' => 125000, 'img' => 'img/yellow-fruits.jpg'],
        ['id' => 6, 'name' => 'Green Star T-Shirt', 'price' => 115000, 'img' => 'img/green-star.jpg'],
    ],
    'pria' => [
        ['id' => 101, 'name' => 'Yellow Letter T-Shirt', 'price' => 125000, 'img' => 'img/letter.jpeg'],
        ['id' => 102, 'name' => 'Red Dog Sweater', 'price' => 185000, 'img' => 'img/puppy.jpeg'],
        ['id' => 103, 'name' => 'Orange Checkered Shirt', 'price' => 155000, 'img' => 'img/orange.jpeg'],
    ],
    'aksesoris' => [
        ['id' => 201, 'name' => 'Juminocore Hair Comb', 'price' => 35000, 'img' => 'img/sisir.png'],
        ['id' => 202, 'name' => 'Sumikko Keychain', 'price' => 25000, 'img' => 'img/sumiko.png'],
        ['id' => 203, 'name' => 'Apple Keychain', 'price' => 20000, 'img' => 'img/keychain.png'],
        ['id' => 204, 'name' => 'Apple Hair Clips', 'price' => 15000, 'img' => 'img/clip.png'],
        ['id' => 205, 'name' => 'Apple Ribbon Clips', 'price' => 18000, 'img' => 'img/ribbon.png'],
        ['id' => 206, 'name' => 'Apple Nails', 'price' => 45000, 'img' => 'img/kuku.png'],
        ['id' => 207, 'name' => 'Juminocore Bracelet', 'price' => 30000, 'img' => 'img/gelang.png'],
    ],
    'tas' => [
        ['id' => 401, 'name' => 'Juminocore Mini Cat Bag', 'price' => 150000, 'img' => 'img/cat.png'],
        ['id' => 402, 'name' => 'Apple Penguin Puffy Bag', 'price' => 175000, 'img' => 'img/puffy.png'],
        ['id' => 403, 'name' => 'Cherry Backpack', 'price' => 210000, 'img' => 'img/cherry.png'],
        ['id' => 404, 'name' => 'Tomato Jeans Sling Bag', 'price' => 135000, 'img' => 'img/tomato.png'],
        ['id' => 405, 'name' => 'Yellow Apple Backpack', 'price' => 195000, 'img' => 'img/yellow.png'],
    ],
    'sepatu' => [
        ['id' => 501, 'name' => 'White Strawberry Heels', 'price' => 350000, 'img' => 'img/strawberry-shoes.png'],
        ['id' => 502, 'name' => 'Fluffy Green Apple Shoes', 'price' => 280000, 'img' => 'img/green-shoes.png'],
        ['id' => 503, 'name' => 'Fluffy Red Apple Shoes', 'price' => 280000, 'img' => 'img/red-shoes.png'],
        ['id' => 504, 'name' => 'Red Ribbon Heels', 'price' => 320000, 'img' => 'img/ribbon-shoes.png'],
        ['id' => 505, 'name' => 'Star Sneakers', 'price' => 380000, 'img' => 'img/star-shoes.png'],
    ],
];

$couples = [
    ['id' => 301, 'name' => 'Sweet Apple Couple', 'price' => 545000, 'img' => 'img/apple-couple.jpeg'],
    ['id' => 302, 'name' => 'Soft Letter Couple', 'price' => 480000, 'img' => 'img/letter-couple.jpeg'],
    ['id' => 303, 'name' => 'Soft Flower Couple', 'price' => 520000, 'img' => 'img/soft.jpeg'],
    ['id' => 304, 'name' => 'Colorful Days Couple', 'price' => 495000, 'img' => 'img/colorful.jpeg']
];

$cozy_deals = [
    ['id' => 207, 'name' => 'Juminocore Bracelet', 'price' => 30000, 'disc' => 10, 'img' => 'img/gelang.png'],
    ['id' => 504, 'name' => 'Red Ribbon Heels', 'price' => 320000, 'disc' => 10, 'img' => 'img/ribbon-shoes.png'],
    ['id' => 103, 'name' => 'Orange Checkered Shirt', 'price' => 155000, 'disc' => 15, 'img' => 'img/orange.jpeg'],
    ['id' => 5, 'name' => 'Yellow Fruits T-Shirt', 'price' => 125000, 'disc' => 15, 'img' => 'img/fruit.jpeg'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cheeky Apple - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .super-deal-card { 
            background: linear-gradient(45deg, #ff7675, #fab1a0); 
            color: white; 
            transition: 0.3s; 
            border: none !important;
        }
        .super-deal-card:hover { transform: translateY(-5px); }
        .divider-line { margin: 50px auto; width: 80%; border-top: 2px solid #eee; }
        .user-greeting { color: white; font-size: 0.9rem; margin-right: 15px; }
        footer a:hover { color: #82ba6a !important; }
    </style>
</head>
<body style="background-color: #FAF9F6 !important;">

<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
    <div class="container d-flex justify-content-between">
        <div class="d-flex align-items-center">
            <a class="navbar-brand text-white fw-bold me-3" href="index.php">🍎 CHEEKY APPLE</a>
            <span class="user-greeting d-none d-md-inline">Halo, <b><?= htmlspecialchars($nama_saat_ini) ?></b>!</span>
        </div>
        
        <div class="d-flex align-items-center">
            <form action="search.php" method="GET" class="d-flex align-items-center me-3">
                <input type="text" name="query" class="form-control form-control-sm" placeholder="Cari..." style="width: 150px; border-radius: 200px;" required>
                <button type="submit" class="btn btn-sm text-white border-0"><i class="bi bi-search fs-5"></i></button>
            </form>
            <a href="cart.php" class="text-white position-relative me-3">
                <i class="bi bi-cart3 fs-4"></i>
                <span id="cart-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
            </a>
            <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3">Logout</a>
        </div>
    </div>
</nav>

<div id="heroCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active"><img src="img/find.png" class="d-block w-100" style="height: 450px; object-fit: cover;"></div>
        <div class="carousel-item"><img src="img/up.png" class="d-block w-100" style="height: 450px; object-fit: cover;"></div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
</div>

<div class="container mt-5 text-center" id="kategori">
    <h5 class="fw-bold mb-4">JELAJAHI KOLEKSI <?= strtoupper(htmlspecialchars($nama_saat_ini)) ?></h5>
    <div class="row justify-content-center">
        <?php 
        $nav_cats = [
            ['t' => 'pria', 'n' => 'PRIA', 'i' => 'img/Pria.png'],
            ['t' => 'wanita', 'n' => 'WANITA', 'i' => 'img/Wanita.png'],
            ['t' => 'aksesoris', 'n' => 'AKSESORIS', 'i' => 'img/Aksesoris.png'],
            ['t' => 'tas', 'n' => 'TAS', 'i' => 'img/Tas.png'],
            ['t' => 'sepatu', 'n' => 'SEPATU', 'i' => 'img/Sepatu.png']
        ];
        foreach($nav_cats as $nc): ?>
        <div class="col-4 col-md-2 mb-4">
            <a href="category.php?type=<?= $nc['t'] ?>" class="text-decoration-none text-dark">
                <div class="cat-circle mb-2 shadow-sm border"><img src="<?= $nc['i'] ?>" class="img-fluid"></div>
                <small class="fw-bold"><?= $nc['n'] ?></small>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<hr class="divider-line">

<div class="container mb-5">
    <div class="super-deal-card position-relative overflow-hidden rounded-4 shadow">
        <div class="row align-items-center g-0">
            <div class="col-md-7">
                <img src="img/yellow.png" alt="Yellow Apple Backpack" class="w-100" style="height: 400px; object-fit: cover;">
            </div>
            <div class="col-md-5 p-4 text-center text-md-start">
                <span class="badge bg-danger mb-2 p-2">🔥 SUPER HOT DEAL</span>
                <h2 class="fw-bold mb-1">Yellow Apple Backpack</h2>
                <p class="small opacity-75">Dapatkan tas ikonik ini dengan harga setengah harga! Stok terbatas!</p>
                <div class="mb-3">
                    <span class="text-decoration-line-through opacity-50 fs-5">Rp 195.000</span>
                    <h1 class="fw-bold display-5">Rp 97.500</h1>
                    <span class="badge bg-white text-danger fw-bold">-50% OFF</span>
                </div>
                <a href="detail.php?id=405" class="btn btn-light btn-lg fw-bold text-danger rounded-pill px-4 shadow">BELI SEKARANG</a>
            </div>
        </div>
    </div>
</div>

<hr class="divider-line">

<div class="container mb-5">
    <h4 class="fw-bold mb-0 text-success">New Arrivals</h4>
    <small class="text-muted">Koleksi Paket Couple Cheeky Apple</small>
    <div class="row g-3 mt-2">
        <?php foreach($couples as $c): ?>
        <div class="col-6 col-md-3">
            <a href="detail.php?id=<?= $c['id'] ?>" class="text-decoration-none text-dark">
                <div class="img-square-container shadow-sm border rounded-3 overflow-hidden">
                    <img src="<?= $c['img'] ?>" class="img-fluid">
                </div>
                <div class="mt-2 text-center">
                    <h6 class="mb-1 text-truncate fw-bold"><?= $c['name'] ?></h6>
                    <p class="text-danger fw-bold mb-1">Rp <?= number_format($c['price'], 0, ',', '.') ?></p>
                    <span class="badge bg-info text-dark" style="font-size: 10px;">PAKET COUPLE</span>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<hr class="divider-line">

<div class="container mb-5">
    <div class="d-flex align-items-center mb-3">
        <h4 class="fw-bold mb-0" style="color: #e67e22;">🔥 Cozy Deals</h4>
        <span class="badge bg-danger ms-2">PROMO TERBATAS</span>
    </div>
    <div class="row g-3">
        <?php foreach($cozy_deals as $item): 
            $harga_diskon = $item['price'] - ($item['price'] * ($item['disc'] / 100));
        ?>
        <div class="col-6 col-md-3">
            <a href="detail.php?id=<?= $item['id'] ?>" class="text-decoration-none text-dark">
                <div class="img-square-container shadow-sm border position-relative rounded-3 overflow-hidden">
                    <div class="position-absolute top-0 start-0 bg-danger text-white px-2 py-1 small fw-bold" style="z-index: 1; border-bottom-right-radius: 10px;">-<?= $item['disc'] ?>%</div>
                    <img src="<?= $item['img'] ?>" class="w-100 h-100" style="object-fit: cover;">
                </div>
                <div class="mt-2 text-center">
                    <h6 class="mb-1 text-truncate fw-bold"><?= $item['name'] ?></h6>
                    <small class="text-muted text-decoration-line-through">Rp <?= number_format($item['price'], 0, ',', '.') ?></small>
                    <p class="text-danger fw-bold mb-0">Rp <?= number_format($harga_diskon, 0, ',', '.') ?></p>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<hr class="divider-line">

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-end">
        <h4 class="fw-bold mb-0 text-success">Koleksi Aksesoris</h4>
        <a href="category.php?type=aksesoris" class="text-success text-decoration-none fw-bold small">Lihat Semua</a>
    </div>
    <div class="row g-3 mt-2">
        <?php foreach(array_slice($semua_produk['aksesoris'], 0, 4) as $aks): ?>
        <div class="col-6 col-md-3">
            <a href="detail.php?id=<?= $aks['id'] ?>" class="text-decoration-none text-dark">
                <div class="img-square-container shadow-sm border rounded-3 overflow-hidden">
                    <img src="<?= $aks['img'] ?>" class="img-fluid">
                </div>
                <div class="mt-2 text-center">
                    <h6 class="fw-bold"><?= $aks['name'] ?></h6>
                    <p class="text-danger fw-bold">Rp <?= number_format($aks['price'], 0, ',', '.') ?></p>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<hr class="divider-line">

<div class="container mb-5 pt-5 border-top">
    <div class="row align-items-center g-4">
        <div class="col-md-5 order-2 order-md-1">
            <div class="contact-box p-4 rounded-4 shadow-sm border bg-white">
                <h4 class="fw-bold mb-3">Hubungi Kami</h4>
                <form action="proses_kontak.php" method="POST">
                    <input type="text" name="nama" class="form-control mb-2" value="<?= htmlspecialchars($nama_saat_ini) ?>" required>
                    <input type="email" name="email" class="form-control mb-2" value="<?= htmlspecialchars($email_saat_ini) ?>" required>
                    <textarea name="pesan" class="form-control mb-3" rows="3" placeholder="Pesan Anda" required></textarea>
                    <button type="submit" class="btn btn-success w-100 fw-bold py-2">KIRIM PESAN</button>
                </form>
            </div>
        </div>
        <div class="col-md-7 order-1 order-md-2 text-center">
            <div class="video-wrapper shadow rounded-4 overflow-hidden border">
                <video autoplay muted loop playsinline class="w-100">
                    <source src="video1.mp4" type="video/mp4">
                </video>
            </div>
        </div>
    </div>
</div>

<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 text-center mb-4 mb-md-0">
                <div class="display-3 text-success">🍎</div>
                <h4 class="fw-bold mt-2">CHEEKY APPLE</h4>
                <small class="text-muted">Fresh Fashion, Fresh You.</small>
            </div>
            <div class="col-md-8">
                <h5 class="fw-bold mb-3 text-success">Tentang Cheeky Apple</h5>
                <p class="text-muted" style="line-height: 1.8; text-align: justify;">
                    Selamat datang di <strong>Cheeky Apple</strong>, destinasi fashion utama yang menghadirkan perpaduan sempurna antara gaya modern, kenyamanan, dan kualitas. Kami berdedikasi untuk menyediakan koleksi pakaian dan aksesoris terbaik yang dipilih khusus untuk mengekspresikan karakter unik Anda. Mulai dari pakaian pria, wanita, hingga koleksi couple yang ikonik, kami memastikan setiap produk memberikan kepuasan maksimal bagi pelanggan setia kami.
                </p>
                <div class="d-flex gap-4 mt-3 justify-content-center justify-content-md-start">
                    <div class="text-center">
                        <i class="bi bi-patch-check fs-2 text-success"></i>
                        <p class="small fw-bold mb-0">Original</p>
                    </div>
                    <div class="text-center">
                        <i class="bi bi-truck fs-2 text-success"></i>
                        <p class="small fw-bold mb-0">Cepat</p>
                    </div>
                    <div class="text-center">
                        <i class="bi bi-shield-lock fs-2 text-success"></i>
                        <p class="small fw-bold mb-0">Aman</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="py-4" style="background-color: #f8f9fa; margin-bottom: 70px;">
    <div class="container text-center">
        <div class="mb-3">
            <a href="#" class="text-dark me-3 fs-5"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-dark me-3 fs-5"><i class="bi bi-tiktok"></i></a>
            <a href="#" class="text-dark me-3 fs-5"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-dark fs-5"><i class="bi bi-whatsapp"></i></a>
        </div>
        <p class="text-muted small mb-1">
            &copy; 2026 <strong>Cheeky Apple Store</strong>. All Rights Reserved.
        </p>
        <p class="text-muted" style="font-size: 10px; letter-spacing: 1px; text-transform: uppercase;">
            Didesain dengan <i class="bi bi-heart-fill text-danger"></i> untuk Pecinta Fashion
        </p>
    </div>
</footer>

<nav class="navbar-bottom fixed-bottom bg-white border-top shadow-lg">
    <div class="container d-flex justify-content-around align-items-center h-100 py-2">
        <a href="index.php" class="nav-link-custom active text-center text-decoration-none">
            <i class="bi bi-house-door fs-5 d-block"></i><small>Home</small>
        </a>
        
        <a href="#kategori" class="nav-link-custom text-center text-decoration-none" onclick="setActive(this)">
            <i class="bi bi-grid fs-5 d-block"></i><small>Kategori</small>
        </a>
        
        <a href="profile.php" class="nav-link-custom text-center text-decoration-none">
            <i class="bi bi-person fs-5 d-block"></i><small>Akun</small>
        </a>
    </div>
</nav>

<script>
// Fungsi agar warna 'active' pindah ke Kategori saat ditekan
function setActive(element) {
    // Hapus class active dari semua link
    document.querySelectorAll('.nav-link-custom').forEach(link => {
        link.classList.remove('active');
        link.style.color = "#888"; // Warna abu-abu (statis)
    });
    // Tambah class active ke yang diklik
    element.classList.add('active');
    element.style.color = "#8db771"; // Warna Forest Green
}
</script>

<script>
// Logika sinkronisasi badge keranjang per user
function updateBadge() {
    const userEmail = "<?= htmlspecialchars($email_saat_ini) ?>";
    const cartKey = "cheeky_cart_" + userEmail;
    const badge = document.getElementById('cart-count-badge');
    
    let cart = JSON.parse(localStorage.getItem(cartKey)) || [];
    
    if (cart.length > 0) {
        badge.innerText = cart.length;
        badge.style.display = 'inline-block';
    } else {
        badge.style.display = 'none';
    }
}

// Jalankan saat halaman dimuat
document.addEventListener('DOMContentLoaded', updateBadge);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>