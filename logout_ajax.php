<?php
session_start();

/**
 * LOGIKA LOGOUT AJAX - CHEEKY APPLE
 * Menangani penghapusan sesi Admin maupun Customer secara aman.
 */

// 1. CEK SESSION ADMIN
if (isset($_SESSION['admin_login'])) {
    // Admin tidak memiliki status_aktif di daftar_user (karena login terpisah), 
    // Jadi kita cukup hapus kuncinya saja.
    unset($_SESSION['admin_login']);
}

// 2. CEK SESSION CUSTOMER (PEMBELI)
if (isset($_SESSION['customer_login'])) {
    $email = $_SESSION['customer_login']['email'] ?? '';

    // Set status di daftar user global jadi offline agar Dashboard Admin terupdate
    if (!empty($email) && isset($_SESSION['daftar_user'][$email])) {
        $_SESSION['daftar_user'][$email]['status_aktif'] = 'offline';
    }

    // Hapus semua sesi terkait customer
    unset($_SESSION['customer_login']);
    unset($_SESSION['user_email']);
}

/**
 * 3. RESPON UNTUK JAVASCRIPT
 * Mengirimkan pesan "success" agar fungsi fetch() di halaman sebelumnya 
 * bisa menjalankan SweetAlert atau update UI (titik online jadi offline).
 */
echo "success";
exit;