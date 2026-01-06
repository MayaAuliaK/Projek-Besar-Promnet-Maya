<?php 
// 1. Ambil info kategori dari URL (index.php?type=...)
$type = $_GET['type'] ?? 'wanita'; 

// 2. Data Master Promo (Sesuai permintaan Cozy Deals & Super Deal 50%)
$promo_items = [
    207 => ['disc' => 10, 'old' => 30000],  // Juminocore Bracelet
    504 => ['disc' => 10, 'old' => 320000], // Red Ribbon Heels
    103 => ['disc' => 15, 'old' => 155000], // Orange Checkered Shirt
    5   => ['disc' => 15, 'old' => 125000], // Yellow Fruits T-Shirt
    405 => ['disc' => 50, 'old' => 195000], // Yellow Apple Backpack (Super Deal)
];

// 3. Fungsi Helper untuk merender Produk (Otomatis hitung diskon & tampilkan UI)
function renderProduct($id, $name, $price, $img, $promo_items) {
    $is_promo = array_key_exists($id, $promo_items);
    $final_price = $price;
    $discount_label = "";

    if ($is_promo) {
        $old_price = $promo_items[$id]['old'];
        $disc_percent = $promo_items[$id]['disc'];
        $final_price = $old_price - ($old_price * ($disc_percent / 100));
        $discount_label = '<div class="position-absolute top-0 start-0 bg-danger text-white px-2 py-1 small fw-bold" style="z-index: 1; border-bottom-right-radius: 10px; font-size: 0.7rem;">-'.$disc_percent.'%</div>';
    }
    ?>
    <div class="col-6 col-md-3">
        <a href="detail.php?id=<?= $id ?>" class="text-decoration-none text-dark">
            <div class="img-square-container shadow-sm border position-relative">
                <?= $discount_label ?>
                <img src="<?= $img ?>" class="w-100 h-100" style="object-fit: cover;">
            </div>
            <div class="mt-2 text-center">
                <h6 class="mb-1 text-truncate fw-bold"><?= $name ?></h6>
                <?php if($is_promo): ?>
                    <div class="d-flex justify-content-center align-items-center gap-1">
                        <small class="text-muted text-decoration-line-through" style="font-size: 0.75rem;">Rp <?= number_format($promo_items[$id]['old'], 0, ',', '.') ?></small>
                    </div>
                    <p class="text-danger fw-bold mb-0">Rp <?= number_format($final_price, 0, ',', '.') ?></p>
                <?php else: ?>
                    <p class="text-danger fw-bold mb-0">Rp <?= number_format($price, 0, ',', '.') ?></p>
                <?php endif; ?>
            </div>
        </a>
    </div>
    <?php
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi <?= ucfirst($type) ?> - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header-nav-fixed">
    <div class="container d-flex justify-content-between align-items-center w-100">
        <a href="index.php" class="text-white fs-4 text-decoration-none"><i class="bi bi-arrow-left"></i></a>
        <h6 class="text-white mb-0 fw-bold"><?= strtoupper($type) ?> COLLECTION</h6>
        <a href="cart.php" class="text-white fs-4 position-relative text-decoration-none">
            <i class="bi bi-cart3"></i>
            <span id="cart-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
        </a>
    </div>
</header>

<div class="container mb-5" style="margin-top: 100px;">
    
    <?php if($type == 'wanita'): ?>
        <h4 class="fw-bold mb-0" style="color: var(--forest-green);">Koleksi Wanita</h4>
        <small class="text-muted">Kaos Apple Series & Terbaru</small>
        <div class="row g-3 mt-2">
            <?php 
            renderProduct(1, 'Red Apple T-Shirt', 120000, 'img/red.jpeg', $promo_items);
            renderProduct(2, 'Yellow Apple T-Shirt', 120000, 'img/yellow.jpeg', $promo_items);
            renderProduct(3, 'Yellow Sea T-Shirt', 125000, 'img/sea.jpeg', $promo_items);
            renderProduct(4, 'Modern Yellow T-Shirt', 130000, 'img/modern.jpeg', $promo_items);
            renderProduct(5, 'Yellow Fruits T-Shirt', 125000, 'img/fruit.jpeg', $promo_items); // Diskon 15%
            renderProduct(6, 'Green Star T-Shirt', 115000, 'img/star.jpeg', $promo_items);
            ?>
        </div>

    <?php elseif($type == 'pria'): ?>
        <h4 class="fw-bold mb-0" style="color: var(--forest-green);">Koleksi Pria</h4>
        <small class="text-muted">T-Shirt & Sweater Koleksi Terbaru</small>
        <div class="row g-3 mt-2">
            <?php 
            renderProduct(101, 'Yellow Letter T-Shirt', 125000, 'img/letter.jpeg', $promo_items);
            renderProduct(102, 'Red Dog Sweater', 185000, 'img/puppy.jpeg', $promo_items);
            renderProduct(103, 'Orange Checkered Shirt', 155000, 'img/orange.jpeg', $promo_items); // Diskon 15%
            renderProduct(104, 'Cold Day Sweater', 195000, 'img/cold.jpeg', $promo_items);
            renderProduct(105, 'Cute Blue Sweater', 180000, 'img/cute.jpeg', $promo_items);
            renderProduct(106, 'Blue Striped Dog Jacket', 210000, 'img/striped.jpeg', $promo_items);
            ?>
        </div>

    <?php elseif($type == 'aksesoris'): ?>
        <h4 class="fw-bold mb-0" style="color: var(--forest-green);">Koleksi Aksesoris</h4>
        <small class="text-muted">Lengkapi gayamu dengan aksesoris Cheeky Apple</small>
        <div class="row g-3 mt-2">
            <?php 
            renderProduct(201, 'Juminocore Hair Comb', 35000, 'img/sisir.png', $promo_items);
            renderProduct(202, 'Sumikko Keychain', 25000, 'img/sumiko.png', $promo_items);
            renderProduct(203, 'Apple Keychain', 20000, 'img/keychain.png', $promo_items);
            renderProduct(204, 'Apple Hair Clips', 15000, 'img/clip.png', $promo_items);
            renderProduct(205, 'Apple Ribbon Clips', 18000, 'img/ribbon.png', $promo_items);
            renderProduct(206, 'Apple Nails', 45000, 'img/kuku.png', $promo_items);
            renderProduct(207, 'Juminocore Bracelet', 30000, 'img/gelang.png', $promo_items); // Diskon 10%
            ?>
        </div>

    <?php elseif($type == 'tas'): ?>
        <h4 class="fw-bold mb-0" style="color: var(--forest-green);">Koleksi Tas</h4>
        <small class="text-muted">Koleksi tas unik dan menggemaskan</small>
        <div class="row g-3 mt-2">
            <?php 
            renderProduct(401, 'Juminocore Mini Cat Bag', 150000, 'img/cat.png', $promo_items);
            renderProduct(402, 'Apple Penguin Puffy Bag', 175000, 'img/puffy.png', $promo_items);
            renderProduct(403, 'Cherry Backpack', 210000, 'img/cherry.png', $promo_items);
            renderProduct(404, 'Tomato Jeans Sling Bag', 135000, 'img/tomato.png', $promo_items);
            renderProduct(405, 'Yellow Apple Backpack', 195000, 'img/yellow.png', $promo_items); // Diskon 50%
            ?>
        </div>

    <?php elseif($type == 'sepatu'): ?>
        <h4 class="fw-bold mb-0" style="color: var(--forest-green);">Koleksi Sepatu</h4>
        <small class="text-muted">Langkah cantik dengan koleksi terbaru</small>
        <div class="row g-3 mt-2">
            <?php 
            renderProduct(501, 'White Strawberry Heels', 350000, 'img/strawberry-shoes.png', $promo_items);
            renderProduct(502, 'Fluffy Green Apple Shoes', 280000, 'img/green-shoes.png', $promo_items);
            renderProduct(503, 'Fluffy Red Apple Shoes', 280000, 'img/red-shoes.png', $promo_items);
            renderProduct(504, 'Red Ribbon Heels', 320000, 'img/ribbon-shoes.png', $promo_items); // Diskon 10%
            renderProduct(505, 'Star Sneakers', 380000, 'img/star-shoes.png', $promo_items);
            ?>
        </div>

    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-search fs-1 text-muted"></i>
            <h4 class="mt-3">Koleksi <?= ucfirst($type) ?> Belum Tersedia</h4>
            <a href="index.php" class="btn btn-success">Kembali ke Beranda</a>
        </div>
    <?php endif; ?>

</div>

<script src="script.js"></script>
</body>
</html>