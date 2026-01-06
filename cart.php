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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Saya - Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .qty-btn {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
        }
        .qty-number {
            width: 30px;
            text-align: center;
            font-weight: bold;
        }
        /* Penyesuaian header agar fix dan rapi */
        .header-nav-fixed {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
    </style>
</head>
<body style="background-color: #FAF9F6 !important;">

<header class="header-nav-fixed" style="background-color: #8db771;">
    <div class="container d-flex justify-content-between align-items-center w-100 py-3">
        <a href="index.php" class="text-white fs-4 text-decoration-none"><i class="bi bi-arrow-left"></i></a>
        <h6 class="text-white mb-0 fw-bold">KERANJANG SAYA</h6>
        <div style="width: 30px;"></div>
    </div>
</header>

<div class="container" style="padding-top: 80px; padding-bottom: 120px;">
    <div id="cart-render"></div>

    <div id="cart-footer" class="p-3 bg-white shadow-sm mt-4 rounded-3 border-top border-4 border-success fixed-bottom container mb-3" style="display:none; left: 0; right: 0; max-width: 500px;">
        <div class="d-flex justify-content-between fw-bold mb-3">
            <span>Total Pembayaran:</span>
            <span id="total-text" class="text-danger">Rp 0</span>
        </div>
        <a href="checkout.php" class="btn btn-success w-100 fw-bold py-3 text-uppercase" style="background: #8db771; border: none;">
            CHECKOUT
        </a>
    </div>
</div>

<script>
// Kunci unik berdasarkan email user yang login (LocalStorage)
const USER_CART_KEY = "cheeky_cart_<?= htmlspecialchars($user_email) ?>";

function render() {
    const box = document.getElementById('cart-render');
    const footer = document.getElementById('cart-footer');
    
    // Mengambil data berdasarkan kunci unik user yang sedang aktif
    let cart = JSON.parse(localStorage.getItem(USER_CART_KEY)) || [];
    
    if (cart.length === 0) {
        box.innerHTML = `
            <div class="text-center mt-5 py-5">
                <i class="bi bi-cart-x fs-1 text-muted" style="font-size: 4rem !important;"></i>
                <p class="mt-3 fw-bold">Keranjangmu Kosong</p>
                <small class="text-muted">Yuk, cari koleksi favoritmu!</small>
                <br>
                <a href="index.php" class="btn btn-sm btn-outline-success mt-3 rounded-pill">Mulai Belanja</a>
            </div>`;
        footer.style.display = 'none';
        return;
    }

    footer.style.display = 'block';
    let total = 0;
    
    box.innerHTML = cart.map((item, idx) => {
        total += (item.price * item.qty);
        return `
        <div class="card mb-3 border-0 shadow-sm p-2" style="border-radius: 12px;">
            <div class="d-flex align-items-center">
                <img src="${item.img}" style="width:70px; height:70px; object-fit:cover;" class="rounded">
                
                <div class="ms-3 flex-grow-1">
                    <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">${item.name}</h6>
                    <small class="text-muted">Opsi: ${item.opt}</small>
                    <p class="text-danger fw-bold mb-0">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</p>
                </div>

                <div class="d-flex align-items-center me-2">
                    <button class="qty-btn" onclick="updateQty(${idx}, -1)"><i class="bi bi-dash"></i></button>
                    <div class="qty-number">${item.qty}</div>
                    <button class="qty-btn" onclick="updateQty(${idx}, 1)"><i class="bi bi-plus"></i></button>
                </div>

                <button class="btn text-danger p-1" onclick="hapus(${idx})"><i class="bi bi-trash"></i></button>
            </div>
        </div>`;
    }).join('');
    
    document.getElementById('total-text').innerText = 'Rp ' + total.toLocaleString('id-ID');
}

function updateQty(idx, change) {
    let cart = JSON.parse(localStorage.getItem(USER_CART_KEY));
    cart[idx].qty += change;
    if (cart[idx].qty <= 0) {
        cart.splice(idx, 1);
    }
    localStorage.setItem(USER_CART_KEY, JSON.stringify(cart));
    render(); 
}

function hapus(idx) {
    if(confirm("Hapus barang dari keranjang?")) {
        let cart = JSON.parse(localStorage.getItem(USER_CART_KEY));
        cart.splice(idx, 1);
        localStorage.setItem(USER_CART_KEY, JSON.stringify(cart));
        render(); 
    }
}

// Inisialisasi awal saat halaman dibuka
document.addEventListener('DOMContentLoaded', render);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>