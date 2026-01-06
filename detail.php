<?php
session_start();

/**
 * 1. PROTEKSI HALAMAN (SISTEM SESI TERPISAH)
 * Menggunakan $_SESSION['customer_login'] agar sinkron dengan sistem login baru.
 */
if (!isset($_SESSION['customer_login'])) {
    header("Location: login.php");
    exit;
}

// 2. TANGKAP IDENTITAS USER DARI SESI CUSTOMER
$user_data = $_SESSION['customer_login'];
$user_email = $user_data['email'] ?? 'guest';

// 2. DATA MASTER SEMUA PRODUK (Tetap seperti milikmu)
$products = [
    // Produk Wanita (ID 1-6)
    1 => ['name' => 'Red Apple T-Shirt', 'price' => 120000, 'img' => 'img/red.jpeg', 'cat' => 'Wanita'],
    2 => ['name' => 'Yellow Apple T-Shirt', 'price' => 120000, 'img' => 'img/yellow.jpeg', 'cat' => 'Wanita'],
    3 => ['name' => 'Yellow Sea T-Shirt', 'price' => 125000, 'img' => 'img/sea.jpeg', 'cat' => 'Wanita'],
    4 => ['name' => 'Modern Yellow T-Shirt', 'price' => 130000, 'img' => 'img/modern.jpeg', 'cat' => 'Wanita'],
    5 => ['name' => 'Yellow Fruits T-Shirt', 'price' => 106250, 'img' => 'img/fruit.jpeg', 'cat' => 'Wanita', 'promo' => true, 'old_price' => 125000, 'disc' => 15],
    6 => ['name' => 'Green Star T-Shirt', 'price' => 115000, 'img' => 'img/star.jpeg', 'cat' => 'Wanita'],

    // Produk Pria (ID 101-106)
    101 => ['name' => 'Yellow Letter T-Shirt', 'price' => 125000, 'img' => 'img/letter.jpeg', 'cat' => 'Pria'],
    102 => ['name' => 'Red Dog Sweater', 'price' => 185000, 'img' => 'img/puppy.jpeg', 'cat' => 'Pria'],
    103 => ['name' => 'Orange Checkered Shirt', 'price' => 131750, 'img' => 'img/orange.jpeg', 'cat' => 'Pria', 'promo' => true, 'old_price' => 155000, 'disc' => 15],
    104 => ['name' => 'Cold Day Sweater', 'price' => 195000, 'img' => 'img/cold.jpeg', 'cat' => 'Pria'],
    105 => ['name' => 'Cute Blue Sweater', 'price' => 180000, 'img' => 'img/cute.jpeg', 'cat' => 'Pria'],
    106 => ['name' => 'Blue Striped Dog Jacket', 'price' => 210000, 'img' => 'img/striped.jpeg', 'cat' => 'Pria'],

    // Aksesoris (ID 201-207)
    201 => ['name' => 'Juminocore Hair Comb', 'price' => 35000, 'img' => 'img/sisir.png', 'cat' => 'Aksesoris', 'options' => ['Hijau', 'Kuning']],
    202 => ['name' => 'Sumikko Keychain', 'price' => 25000, 'img' => 'img/sumiko.png', 'cat' => 'Aksesoris', 'options' => ['Merah']],
    203 => ['name' => 'Apple Keychain', 'price' => 20000, 'img' => 'img/keychain.png', 'cat' => 'Aksesoris', 'options' => ['Merah']],
    204 => ['name' => 'Apple Hair Clips', 'price' => 15000, 'img' => 'img/clip.png', 'cat' => 'Aksesoris', 'options' => ['Merah', 'Hijau']],
    205 => ['name' => 'Apple Ribbon Clips', 'price' => 18000, 'img' => 'img/ribbon.png', 'cat' => 'Aksesoris', 'options' => ['Merah', 'Hijau']],
    206 => ['name' => 'Apple Nails', 'price' => 45000, 'img' => 'img/kuku.png', 'cat' => 'Aksesoris', 'options' => ['Original', 'Kustom']],
    207 => ['name' => 'Juminocore Bracelet', 'price' => 27000, 'img' => 'img/gelang.png', 'cat' => 'Aksesoris', 'options' => ['Merah'], 'promo' => true, 'old_price' => 30000, 'disc' => 10],

    // Tas (ID 401-405)
    401 => ['name' => 'Juminocore Mini Cat Bag', 'price' => 150000, 'img' => 'img/cat.png', 'cat' => 'Tas', 'options' => ['Kuning', 'Merah']],
    402 => ['name' => 'Apple Penguin Puffy Bag', 'price' => 175000, 'img' => 'img/puffy.png', 'cat' => 'Tas', 'options' => ['Cream', 'Merah']],
    403 => ['name' => 'Cherry Backpack', 'price' => 210000, 'img' => 'img/cherry.png', 'cat' => 'Tas', 'options' => ['Merah']],
    404 => ['name' => 'Tomato Jeans Sling Bag', 'price' => 135000, 'img' => 'img/tomato.png', 'cat' => 'Tas', 'options' => ['Denim']],
    405 => ['name' => 'Yellow Apple Backpack', 'price' => 97500, 'img' => 'img/yellow.png', 'cat' => 'Tas', 'options' => ['Yellow'], 'promo' => true, 'old_price' => 195000, 'disc' => 50],

    // Sepatu (ID 501-505)
    501 => ['name' => 'White Strawberry Heels', 'price' => 350000, 'img' => 'img/strawberry-shoes.png', 'cat' => 'Sepatu', 'options' => ['36', '37', '38', '39', '40']],
    502 => ['name' => 'Fluffy Green Apple Shoes', 'price' => 280000, 'img' => 'img/green-shoes.png', 'cat' => 'Sepatu', 'options' => ['36', '37', '38', '39', '40']],
    503 => ['name' => 'Fluffy Red Apple Shoes', 'price' => 280000, 'img' => 'img/red-shoes.png', 'cat' => 'Sepatu', 'options' => ['36', '37', '38', '39', '40']],
    504 => ['name' => 'Red Ribbon Heels', 'price' => 288000, 'img' => 'img/ribbon-shoes.png', 'cat' => 'Sepatu', 'options' => ['36', '37', '38', '39', '40'], 'promo' => true, 'old_price' => 320000, 'disc' => 10],
    505 => ['name' => 'Star Sneakers', 'price' => 380000, 'img' => 'img/star-shoes.png', 'cat' => 'Sepatu', 'options' => ['38', '39', '40', '41', '42']],

    // Produk Couple (ID 301-304)
    301 => ['name' => 'Sweet Apple Couple', 'price' => 545000, 'img' => 'img/apple-couple.jpeg', 'cat' => 'Couple'],
    302 => ['name' => 'Soft Letter Couple', 'price' => 480000, 'img' => 'img/letter-couple.jpeg', 'cat' => 'Couple'],
    303 => ['name' => 'Soft Flower Couple', 'price' => 520000, 'img' => 'img/soft.jpeg', 'cat' => 'Couple'],
    304 => ['name' => 'Colorful Days Couple', 'price' => 495000, 'img' => 'img/colorful.jpeg', 'cat' => 'Couple'],
];

// 3. AMBIL ID DARI URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$p = isset($products[$id]) ? $products[$id] : $products[1];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - <?= htmlspecialchars($p['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: #f8f9fa;">

<header class="header-nav-fixed">
    <div class="container d-flex justify-content-between align-items-center w-100">
        <a href="javascript:history.back()" class="text-white fs-4 text-decoration-none"><i class="bi bi-arrow-left"></i></a>
        <h6 class="text-white mb-0 fw-bold">DETAIL PRODUK</h6>
        <a href="cart.php" class="text-white fs-4 position-relative text-decoration-none">
            <i class="bi bi-cart3"></i>
            <span id="cart-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
        </a>
    </div>
</header>

<div class="container" style="padding-top: 100px; padding-bottom: 50px;">
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="rounded shadow-sm overflow-hidden border bg-white position-relative">
                <?php if(isset($p['promo'])): ?>
                    <div class="position-absolute top-0 start-0 bg-danger text-white px-3 py-2 fw-bold" style="z-index:10; border-bottom-right-radius: 15px;">
                        SAVE <?= $p['disc'] ?>%
                    </div>
                <?php endif; ?>
                <img src="<?= $p['img'] ?>" class="d-block w-100" style="height: 500px; object-fit: cover;">
            </div>
        </div>

        <div class="col-md-6 p-4 bg-white rounded shadow-sm border">
            <h2 class="fw-bold mb-1"><?= htmlspecialchars($p['name']) ?></h2>
            
            <p class="text-muted small mb-3">
                Kategori: <?= ($p['cat'] == 'Aksesoris' || $p['cat'] == 'Tas' || $p['cat'] == 'Sepatu') ? $p['cat'] : 'Pakaian '.$p['cat'] ?>
            </p>
            
            <div class="price-section mb-4">
                <?php if(isset($p['promo'])): ?>
                    <small class="text-muted text-decoration-line-through fs-5">Rp <?= number_format($p['old_price'], 0, ',', '.') ?></small>
                    <h3 class="text-danger fw-bold display-6">Rp <?= number_format($p['price'], 0, ',', '.') ?></h3>
                    <span class="badge bg-warning text-dark">PROMO TERBATAS</span>
                <?php else: ?>
                    <h3 class="text-danger fw-bold">Rp <?= number_format($p['price'], 0, ',', '.') ?></h3>
                <?php endif; ?>
            </div>
            
            <hr>

            <div class="my-4">
                <?php if ($p['cat'] == 'Aksesoris' || $p['cat'] == 'Tas' || $p['cat'] == 'Sepatu'): ?>
                    <h6 class="fw-bold">Pilih <?= ($p['cat'] == 'Sepatu') ? 'Ukuran (Size)' : 'Warna / Varian' ?>:</h6>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <?php foreach($p['options'] as $key => $optValue): ?>
                            <input type="radio" class="btn-check" name="opt" id="v<?= $key ?>" value="<?= $optValue ?>" <?= $key == 0 ? 'checked' : '' ?>>
                            <label class="btn btn-outline-dark px-4" for="v<?= $key ?>"><?= $optValue ?></label>
                        <?php endforeach; ?>
                    </div>

                <?php elseif ($p['cat'] == 'Couple'): ?>
                    <h6 class="fw-bold">Ukuran:</h6>
                    <div class="mt-2">
                        <input type="radio" class="btn-check" name="opt" id="allsize" value="All Size" checked>
                        <label class="btn btn-dark px-4" for="allsize">All Size (Fit to L)</label>
                    </div>

                <?php else: ?>
                    <h6 class="fw-bold">Pilih Ukuran:</h6>
                    <div class="d-flex gap-2 mt-2">
                        <input type="radio" class="btn-check" name="opt" id="s" value="S"><label class="btn btn-outline-dark px-4" for="s">S</label>
                        <input type="radio" class="btn-check" name="opt" id="m" value="M" checked><label class="btn btn-outline-dark px-4" for="m">M</label>
                        <input type="radio" class="btn-check" name="opt" id="l" value="L"><label class="btn btn-outline-dark px-4" for="l">L</label>
                        <input type="radio" class="btn-check" name="opt" id="xl" value="XL"><label class="btn btn-outline-dark px-4" for="xl">XL</label>
                    </div>
                <?php endif; ?>
            </div>

            <button class="btn btn-success w-100 py-3 fw-bold mt-4 shadow-sm" 
                onclick="addLocalCart('<?= $id ?>', '<?= addslashes($p['name']) ?>', <?= $p['price'] ?>, '<?= $p['img'] ?>')">
                <i class="bi bi-bag-plus me-2"></i> TAMBAH KE KERANJANG
            </button>

            <div class="mt-4 p-3 bg-light rounded border">
                <small class="text-muted d-block mb-1"><i class="bi bi-truck me-2 text-success"></i> Pengiriman ke seluruh Indonesia</small>
                <small class="text-muted d-block"><i class="bi bi-arrow-repeat me-2 text-success"></i> Garansi retur 7 hari</small>
            </div>
        </div>
    </div>
</div>

<script>
// Ambil email dari PHP untuk memisahkan keranjang per user (LocalStorage)
const USER_CART_KEY = "cheeky_cart_<?= htmlspecialchars($user_email) ?>";

function addLocalCart(id, name, price, img) {
    // Ambil pilihan varian/ukuran yang dicek
    const selectedOpt = document.querySelector('input[name="opt"]:checked');
    if (!selectedOpt) {
        alert("Silakan pilih varian/ukuran terlebih dahulu!");
        return;
    }
    const option = selectedOpt.value;

    // Ambil data keranjang khusus user ini
    let cart = JSON.parse(localStorage.getItem(USER_CART_KEY)) || [];

    // Cek apakah produk dengan varian yang sama sudah ada
    const existingIndex = cart.findIndex(item => item.id === id && item.opt === option);

    if (existingIndex !== -1) {
        cart[existingIndex].qty += 1;
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            img: img,
            opt: option,
            qty: 1
        });
    }

    // Simpan kembali ke localStorage dengan kunci unik user
    localStorage.setItem(USER_CART_KEY, JSON.stringify(cart));
    
    // Update tampilan badge
    updateBadge();
    
    alert("Produk berhasil ditambahkan ke keranjang!");
}

function updateBadge() {
    const badge = document.getElementById('cart-count-badge');
    let cart = JSON.parse(localStorage.getItem(USER_CART_KEY)) || [];
    
    if (cart.length > 0) {
        badge.innerText = cart.length;
        badge.style.display = 'inline-block';
    } else {
        badge.style.display = 'none';
    }
}

// Jalankan update badge saat halaman dimuat
updateBadge();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>