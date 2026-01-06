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

// 2. AMBIL IDENTITAS USER DARI SESI CUSTOMER
$user_data = $_SESSION['customer_login'];
$user_email = $user_data['email'] ?? 'guest';

/**
 * 3. AMBIL ALAMAT DARI SESSION (Sinkron dengan loker email)
 * Memanggil data dari $_SESSION['alamat_per_user'] milik user spesifik.
 */
$daftar_alamat = $_SESSION['alamat_per_user'][$user_email] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --forest-green: #82ba6a; }
        body { background-color: #FAF9F6; padding-bottom: 100px; font-family: 'Segoe UI', sans-serif; }
        .section-title { font-size: 0.75rem; font-weight: bold; color: #888; margin-bottom: 10px; display: block; letter-spacing: 1px; }
        .card-checkout { border-radius: 12px; border: none; background: white; }
        .btn-bayar { background-color: var(--forest-green); color: white; border-radius: 10px; font-weight: bold; padding: 15px; width: 100%; border: none; transition: 0.3s; }
        .btn-bayar:hover { background-color: #6a9a55; }
        .btn-bayar:disabled { background-color: #ccc; cursor: not-allowed; }
    </style>
</head>
<body>

<nav class="navbar sticky-top bg-white shadow-sm">
    <div class="container d-flex align-items-center">
        <a href="cart.php" class="text-dark me-3 fs-4"><i class="bi bi-arrow-left"></i></a>
        <h6 class="mb-0 fw-bold">Konfirmasi Pembayaran</h6>
    </div>
</nav>

<div class="container mt-4">
    <span class="section-title text-uppercase"><i class="bi bi-geo-alt-fill me-1"></i> Alamat Pengiriman</span>
    <div class="card card-checkout shadow-sm p-3 mb-4 border-start border-4 border-success">
        <?php if (empty($daftar_alamat)): ?>
            <div class="text-center py-2">
                <p class="small text-muted mb-2">Kamu belum menambahkan alamat pengiriman.</p>
                <a href="add_address.php" class="btn btn-sm btn-success rounded-pill px-3">Tambah Alamat</a>
            </div>
        <?php else: ?>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($daftar_alamat[0]['penerima']) ?> <small class="text-muted">(<?= htmlspecialchars($daftar_alamat[0]['label']) ?>)</small></h6>
                    <p class="small mb-0 text-secondary"><?= htmlspecialchars($daftar_alamat[0]['telepon']) ?></p>
                    <p class="small text-muted mb-0"><?= htmlspecialchars($daftar_alamat[0]['detail']) ?></p>
                </div>
                <a href="address.php" class="text-success small fw-bold text-decoration-none">Ubah</a>
            </div>
        <?php endif; ?>
    </div>

    <span class="section-title text-uppercase"><i class="bi bi-bag-check-fill me-1"></i> Produk Yang Dibeli</span>
    <div id="checkout-render"></div>

    <span class="section-title text-uppercase mt-4"><i class="bi bi-wallet2 me-1"></i> Metode Pembayaran</span>
    <div class="card card-checkout shadow-sm p-3 mb-4">
        <div class="form-check mb-2">
            <input class="form-check-input" type="radio" name="pay" id="pay1" checked>
            <label class="form-check-label small fw-bold" for="pay1">Transfer Bank (BCA/Mandiri)</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="pay" id="pay2">
            <label class="form-check-label small fw-bold" for="pay2">E-Wallet (GoPay/OVO/Dana)</label>
        </div>
    </div>
</div>

<form id="form-history" action="history.php" method="POST" style="display: none;">
    <input type="hidden" name="checkout_data" id="checkout_data_input">
    <input type="hidden" name="total_pembayaran" id="total_pembayaran_input">
</form>

<div class="fixed-bottom bg-white border-top p-3 shadow-lg">
    <div class="container" style="max-width: 500px;">
        <div class="d-flex justify-content-between mb-2">
            <span class="small text-muted fw-bold">Total Pembayaran</span>
            <span id="checkout-total" class="fw-bold text-danger h5">Rp 0</span>
        </div>
        <button onclick="prosesBayar()" class="btn-bayar" <?= empty($daftar_alamat) ? 'disabled' : '' ?>>
            KONFIRMASI & BAYAR
        </button>
        <?php if(empty($daftar_alamat)): ?>
            <small class="text-danger d-block text-center mt-1" style="font-size: 0.7rem;">Silakan tambah alamat dulu</small>
        <?php endif; ?>
    </div>
</div>

<script>
// Kunci unik berdasarkan email user agar keranjang tidak tertukar dengan akun lain
const USER_CART_KEY = "cheeky_cart_<?= htmlspecialchars($user_email) ?>";

function renderCheckout() {
    const box = document.getElementById('checkout-render');
    const totalBox = document.getElementById('checkout-total');
    
    // Ambil keranjang milik user ini saja dari localStorage
    let cart = JSON.parse(localStorage.getItem(USER_CART_KEY)) || [];
    
    if (cart.length === 0) {
        window.location.href = 'index.php';
        return;
    }

    let total = 0;
    box.innerHTML = cart.map(item => {
        total += (item.price * item.qty);
        return `
        <div class="card card-checkout shadow-sm p-2 mb-2 border-0">
            <div class="d-flex align-items-center">
                <img src="${item.img}" style="width:50px; height:50px; object-fit:cover;" class="rounded border">
                <div class="ms-3">
                    <h6 class="mb-0 fw-bold" style="font-size:0.85rem;">${item.name}</h6>
                    <small class="text-muted">${item.qty} x Rp ${item.price.toLocaleString('id-ID')}</small>
                </div>
                <div class="ms-auto fw-bold text-dark small">
                    Rp ${(item.price * item.qty).toLocaleString('id-ID')}
                </div>
            </div>
        </div>`;
    }).join('');

    totalBox.innerText = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('total_pembayaran_input').value = total;
}

function prosesBayar() {
    let cart = JSON.parse(localStorage.getItem(USER_CART_KEY)) || [];
    if(cart.length === 0) return;

    Swal.fire({
        title: 'Konfirmasi Pembayaran',
        text: "Pesanan Anda akan segera diproses setelah pembayaran.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#82ba6a',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Bayar Sekarang!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // 1. Masukkan data keranjang user ini ke input hidden sebelum dikirim ke server
            document.getElementById('checkout_data_input').value = JSON.stringify(cart);
            
            // 2. Bersihkan keranjang belanja KHUSUS user ini saja
            localStorage.removeItem(USER_CART_KEY);
            
            // 3. Kirim Form ke history.php untuk disimpan ke Sesi PHP (Riwayat)
            document.getElementById('form-history').submit();
        }
    });
}

// Inisialisasi tampilan checkout
document.addEventListener('DOMContentLoaded', renderCheckout);
</script>
</body>
</html>