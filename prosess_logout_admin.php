<?php
session_start();

if (isset($_SESSION['user_login']['email'])) {
    $email = $_SESSION['user_login']['email'];
    // Ubah status jadi offline agar dashboard admin tetap sinkron
    $_SESSION['daftar_user'][$email]['status_aktif'] = 'offline';
}

// Hapus sesi login saja, jangan gunakan session_destroy agar data lain tidak hilang
unset($_SESSION['user_login']);
unset($_SESSION['user_email']);

// Kirim respon sukses ke JavaScript
echo "success";
exit;