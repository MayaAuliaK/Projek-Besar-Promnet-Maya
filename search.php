<?php
// 1. DATA MASTER SEMUA PRODUK (Gabungan dari seluruh kategori)
$all_products = [
    // Wanita (1-6)
    ['id' => 1, 'name' => 'Red Apple T-Shirt', 'price' => 120000, 'img' => 'img/red.jpeg'],
    ['id' => 2, 'name' => 'Yellow Apple T-Shirt', 'price' => 120000, 'img' => 'img/yellow.jpeg'],
    ['id' => 3, 'name' => 'Yellow Sea T-Shirt', 'price' => 125000, 'img' => 'img/sea.jpeg'],
    ['id' => 4, 'name' => 'Modern Yellow T-Shirt', 'price' => 130000, 'img' => 'img/modern.jpeg'],
    ['id' => 5, 'name' => 'Yellow Fruits T-Shirt', 'price' => 125000, 'img' => 'img/fruit.jpeg'],
    ['id' => 6, 'name' => 'Green Star T-Shirt', 'price' => 115000, 'img' => 'img/star.jpeg'],
    
    // Pria (101-106)
    ['id' => 101, 'name' => 'Yellow Letter T-Shirt', 'price' => 125000, 'img' => 'img/letter.jpeg'],
    ['id' => 102, 'name' => 'Red Dog Sweater', 'price' => 185000, 'img' => 'img/puppy.jpeg'],
    
    // Aksesoris (201-207)
    ['id' => 201, 'name' => 'Juminocore Hair Comb', 'price' => 35000, 'img' => 'img/sisir.png'],
    ['id' => 202, 'name' => 'Sumikko Keychain', 'price' => 25000, 'img' => 'img/sumiko.png'],
    ['id' => 203, 'name' => 'Apple Keychain', 'price' => 20000, 'img' => 'img/keychain.png'],
    ['id' => 204, 'name' => 'Apple Hair Clips', 'price' => 15000, 'img' => 'img/clip.png'],
    ['id' => 205, 'name' => 'Apple Ribbon Clips', 'price' => 18000, 'img' => 'img/ribbon.png'],
    ['id' => 206, 'name' => 'Apple Nails', 'price' => 45000, 'img' => 'img/kuku.png'],
    ['id' => 207, 'name' => 'Juminocore Bracelet', 'price' => 30000, 'img' => 'img/gelang.png'],
    
    // Tas (401-405)
    ['id' => 401, 'name' => 'Juminocore Mini Cat Bag', 'price' => 150000, 'img' => 'img/cat.png'],
    ['id' => 402, 'name' => 'Apple Penguin Puffy Bag', 'price' => 175000, 'img' => 'img/puffy.png'],
    ['id' => 403, 'name' => 'Cherry Backpack', 'price' => 210000, 'img' => 'img/cherry.png'],
    ['id' => 404, 'name' => 'Tomato Jeans Sling Bag', 'price' => 135000, 'img' => 'img/tomato.png'],
    ['id' => 405, 'name' => 'Yellow Apple Backpack', 'price' => 195000, 'img' => 'img/yellow.png'],

    // Sepatu (501-505)
    ['id' => 501, 'name' => 'White Strawberry Heels', 'price' => 350000, 'img' => 'img/strawberry-shoes.png'],
    ['id' => 502, 'name' => 'Fluffy Green Apple Shoes', 'price' => 280000, 'img' => 'img/green-shoes.png'],
    ['id' => 503, 'name' => 'Fluffy Red Apple Shoes', 'price' => 280000, 'img' => 'img/red-shoes.png'],
    ['id' => 504, 'name' => 'Red Ribbon Heels', 'price' => 320000, 'img' => 'img/ribbon-shoes.png'],
    ['id' => 505, 'name' => 'Star Sneakers', 'price' => 380000, 'img' => 'img/star-shoes.png'],

    // Couple (301-304)
    ['id' => 301, 'name' => 'Sweet Apple Couple', 'price' => 545000, 'img' => 'img/apple-couple.jpeg'],
    ['id' => 302, 'name' => 'Soft Letter Couple', 'price' => 480000, 'img' => 'img/letter-couple.jpeg'],
    ['id' => 303, 'name' => 'Soft Flower Couple', 'price' => 520000, 'img' => 'img/soft.jpeg'],
    ['id' => 304, 'name' => 'Colorful Days Couple', 'price' => 495000, 'img' => 'img/colorful.jpeg'],
];

// 2. LOGIKA PENCARIAN
$query = isset($_GET['query']) ? trim($_GET['query']) : '';
$results = [];

if ($query !== '') {
    foreach ($all_products as $product) {
        // Mencari nama produk yang mengandung kata kunci (Case Insensitive)
        if (stripos($product['name'], $query) !== false) {
            $results[] = $product;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari: <?= htmlspecialchars($query) ?> - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: #f8f9fa;">

<header class="header-nav-fixed bg-success py-3 shadow-sm">
    <div class="container d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <a href="index.php" class="text-white fs-4 me-3 text-decoration-none"><i class="bi bi-arrow-left"></i></a>
            <h6 class="text-white mb-0 fw-bold">HASIL PENCARIAN: "<?= strtoupper(htmlspecialchars($query)) ?>"</h6>
        </div>
        <a href="cart.php" class="text-white fs-4 position-relative">
            <i class="bi bi-cart3"></i>
            <span id="cart-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">0</span>
        </a>
    </div>
</header>

<div class="container" style="margin-top: 100px; padding-bottom: 50px;">
    
    <?php if (empty($results)): ?>
        <div class="text-center py-5">
            <i class="bi bi-emoji-frown fs-1 text-muted"></i>
            <h4 class="mt-3 text-muted">Aduh, produk tidak ditemukan!</h4>
            <p class="text-secondary">Coba cari dengan kata kunci lain seperti "Apple", "Heels", atau "Bag".</p>
            <a href="index.php" class="btn btn-success mt-3 px-4 rounded-pill">Kembali ke Beranda</a>
        </div>
    
    <?php else: ?>
        <p class="text-muted mb-4 small">Menampilkan <?= count($results) ?> produk ditemukan</p>
        <div class="row g-3">
            <?php foreach ($results as $p): ?>
                <div class="col-6 col-md-3">
                    <a href="detail.php?id=<?= $p['id'] ?>" class="text-decoration-none text-dark card-product">
                        <div class="img-square-container shadow-sm border rounded bg-white overflow-hidden">
                            <img src="<?= $p['img'] ?>" class="w-100 h-100" style="object-fit: cover;">
                        </div>
                        <div class="mt-2 text-center">
                            <h6 class="mb-1 text-truncate fw-bold"><?= $p['name'] ?></h6>
                            <p class="text-danger fw-bold mb-0">Rp <?= number_format($p['price'], 0, ',', '.') ?></p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>