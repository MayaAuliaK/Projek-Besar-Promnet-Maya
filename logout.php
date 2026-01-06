<?php
session_start();

/**
 * 1. IDENTIFIKASI SIAPA YANG LOGOUT
 * Kita cek apakah yang menekan logout adalah Customer.
 * Admin memiliki proses logout sendiri (AJAX) di dashboard agar tidak pindah halaman.
 */

if (isset($_SESSION['customer_login'])) {
    // Ambil email dari data login customer
    $email = $_SESSION['customer_login']['email'] ?? '';

    // Update status menjadi offline di database session agar Admin bisa melihat
    if (!empty($email) && isset($_SESSION['daftar_user'][$email])) {
        $_SESSION['daftar_user'][$email]['status_aktif'] = 'offline';
    }

    /**
     * 2. HAPUS TANDA LOGIN CUSTOMER SAJA
     * Kita menggunakan unset() pada kunci spesifik 'customer_login'.
     * Ini memastikan $_SESSION['admin_login'] TETAP AMAN dan tidak terhapus.
     */
    unset($_SESSION['customer_login']);
    unset($_SESSION['user_email']); // Hapus email pendukung jika ada
}

/**
 * 3. ARAHKAN KEMBALI KE HALAMAN LOGIN
 * Setelah sesi customer dihapus, arahkan mereka ke gerbang login.
 */
header("Location: login.php");
exit;