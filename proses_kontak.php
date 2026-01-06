<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pesan = htmlspecialchars($_POST['pesan']);

    // Di sini biasanya ada kode untuk mengirim email atau simpan ke database
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="height: 100vh; background-color: var(--cream);">

<div class="text-center p-5 bg-white rounded-4 shadow-sm border">
    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
    <h2 class="fw-bold mt-3">Pesan Terkirim!</h2>
    <p class="text-muted">Halo <strong><?= $nama ?></strong>, terima kasih sudah menghubungi Cheeky Apple.<br>Kami akan membalas ke <strong><?= $email ?></strong> sesegera mungkin.</p>
    <a href="index.php" class="btn btn-success px-4 fw-bold mt-3">KEMBALI KE BERANDA</a>
</div>

</body>
</html>