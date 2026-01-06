<?php
session_start();

/**
 * 1. PROTEKSI ADMIN (SISTEM SESI TERPISAH)
 * Dashboard tetap bisa terbuka meski sudah logout (status Offline).
 */
$is_admin = isset($_SESSION['admin_login']);

// DATA PRODUK LENGKAP
$produk_admin = [
    ['id' => 1, 'nama' => 'Red Apple T-Shirt', 'kategori' => 'Wanita', 'harga' => 120000, 'stok' => 20, 'img' => 'img/red.jpeg'],
    ['id' => 2, 'nama' => 'Yellow Apple T-Shirt', 'kategori' => 'Wanita', 'harga' => 120000, 'stok' => 15, 'img' => 'img/yellow.jpeg'],
    ['id' => 3, 'nama' => 'Yellow Sea T-Shirt', 'kategori' => 'Wanita', 'harga' => 125000, 'stok' => 10, 'img' => 'img/sea.jpeg'],
    ['id' => 4, 'nama' => 'Modern Yellow T-Shirt', 'kategori' => 'Wanita', 'harga' => 130000, 'stok' => 12, 'img' => 'img/modern.jpeg'],
    ['id' => 5, 'nama' => 'Yellow Fruits T-Shirt', 'kategori' => 'Wanita', 'harga' => 125000, 'stok' => 18, 'img' => 'img/fruit.jpeg'],
    ['id' => 6, 'nama' => 'Green Star T-Shirt', 'kategori' => 'Wanita', 'harga' => 115000, 'stok' => 25, 'img' => 'img/star.jpeg'],
    ['id' => 101, 'nama' => 'Yellow Letter T-Shirt', 'kategori' => 'Pria', 'harga' => 125000, 'stok' => 14, 'img' => 'img/letter.jpeg'],
    ['id' => 102, 'nama' => 'Red Dog Sweater', 'kategori' => 'Pria', 'harga' => 185000, 'stok' => 7, 'img' => 'img/puppy.jpeg'],
    ['id' => 103, 'nama' => 'Orange Checkered Shirt', 'kategori' => 'Pria', 'harga' => 155000, 'stok' => 9, 'img' => 'img/orange.jpeg'],
    ['id' => 201, 'nama' => 'Juminocore Hair Comb', 'kategori' => 'Aksesoris', 'harga' => 35000, 'stok' => 50, 'img' => 'img/sisir.png'],
    ['id' => 202, 'nama' => 'Sumikko Keychain', 'kategori' => 'Aksesoris', 'harga' => 25000, 'stok' => 40, 'img' => 'img/sumiko.png'],
    ['id' => 401, 'nama' => 'Juminocore Mini Cat Bag', 'kategori' => 'Tas', 'harga' => 150000, 'stok' => 5, 'img' => 'img/cat.png'],
    ['id' => 405, 'nama' => 'Yellow Apple Backpack', 'kategori' => 'Tas', 'harga' => 195000, 'stok' => 2, 'img' => 'img/yellow.png'],
    ['id' => 501, 'nama' => 'White Strawberry Heels', 'kategori' => 'Sepatu', 'harga' => 350000, 'stok' => 3, 'img' => 'img/strawberry-shoes.png'],
    ['id' => 301, 'nama' => 'Sweet Apple Couple', 'kategori' => 'Couple', 'harga' => 545000, 'stok' => 5, 'img' => 'img/apple-couple.jpeg']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin Cheeky Apple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --forest-green: #82ba6a; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: #f4f7f6; min-height: 100vh; display: flex; font-family: 'Segoe UI', sans-serif; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: white; border-right: 1px solid #e0e0e0; padding: 25px; flex-shrink: 0; position: sticky; top: 0; height: 100vh; }
        .nav-link { color: #666; font-weight: 500; padding: 12px 15px; margin-bottom: 5px; border-radius: 10px; transition: 0.2s; text-decoration: none; display: flex; align-items: center; }
        .nav-link:hover { background: #f8f9fa; color: var(--forest-green); }
        .nav-link.active { background: var(--forest-green); color: white !important; }
        
        /* Main Content */
        .main-content { flex: 1; padding: 40px; min-width: 0; }
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; }
        .card-custom { border: none; border-radius: 18px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: white; }
    </style>
</head>
<body>

<div class="sidebar shadow-sm">
    <div class="d-flex align-items-center mb-4">
        <span class="fs-4 me-2">🍎</span>
        <h5 class="fw-bold text-success mb-0">CHEEKY ADMIN</h5>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="admin_dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a class="nav-link active" href="admin_produk.php"><i class="bi bi-box-seam me-2"></i> Kelola Produk</a>
        <a class="nav-link" href="admin_pesanan.php"><i class="bi bi-cart-check me-2"></i> Pesanan Masuk</a>
        <a class="nav-link" href="admin_pengguna.php"><i class="bi bi-people me-2"></i> Pengguna</a>
        <hr class="my-4">
        <a class="nav-link text-danger" href="javascript:void(0)" onclick="prosesLogout()">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-dark">Kelola Produk</h3>
            <p class="text-muted mb-0">Status: 
                <span id="status-dot" class="fw-bold <?= $is_admin ? 'text-success' : 'text-danger' ?>">
                    <i class="bi bi-circle-fill small"></i> 
                    <span id="status-text"><?= $is_admin ? 'Online' : 'Offline' ?></span>
                </span>
            </p>
        </div>
        <button class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalProduk" onclick="resetForm()">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </button>
    </div>

    <div class="card card-custom overflow-hidden shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelProduk">
                    <thead class="bg-light text-muted small fw-bold">
                        <tr>
                            <th class="ps-4" style="width: 80px;">FOTO</th>
                            <th>NAMA PRODUK</th>
                            <th>KATEGORI</th>
                            <th>HARGA</th>
                            <th>STOK</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($produk_admin as $p): ?>
                        <tr id="row-<?= $p['id'] ?>">
                            <td class="ps-4"><img src="<?= $p['img'] ?>" class="product-img"></td>
                            <td><span class="fw-bold name-tag text-dark"><?= $p['nama'] ?></span></td>
                            <td><span class="badge rounded-pill bg-light text-dark border px-3 cat-tag"><?= $p['kategori'] ?></span></td>
                            <td class="fw-bold text-success price-tag">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                            <td><span class="text-muted stock-tag"><?= $p['stok'] ?> Pcs</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light border rounded-circle me-1" onclick="editProduk(<?= $p['id'] ?>, '<?= $p['nama'] ?>', '<?= $p['kategori'] ?>', <?= $p['harga'] ?>, <?= $p['stok'] ?>)">
                                    <i class="bi bi-pencil text-primary"></i>
                                </button>
                                <button class="btn btn-sm btn-light border rounded-circle" onclick="hapusProduk(<?= $p['id'] ?>)">
                                    <i class="bi bi-trash text-danger"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="modal-title fw-bold" id="modalTitle">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formProduk" onsubmit="simpanProduk(event)">
                <input type="hidden" id="prodId">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">NAMA PRODUK</label>
                        <input type="text" id="prodNama" class="form-control shadow-sm" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">KATEGORI</label>
                            <select id="prodKategori" class="form-select shadow-sm">
                                <option>Wanita</option><option>Pria</option><option>Aksesoris</option><option>Tas</option><option>Sepatu</option><option>Couple</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">HARGA (Rp)</label>
                            <input type="number" id="prodHarga" class="form-control shadow-sm" required>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">STOK</label>
                        <input type="number" id="prodStok" class="form-control shadow-sm" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold shadow-sm">SIMPAN DATA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// FUNGSI LOGOUT AJAX (AGAR TIDAK PINDAH HALAMAN)
function prosesLogout() {
    Swal.fire({
        title: 'Logout?',
        text: "Status Anda akan berubah menjadi Offline.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#82ba6a',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Logout'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('logout_ajax.php')
            .then(response => response.text())
            .then(data => {
                if (data === "success") {
                    document.getElementById('status-text').innerText = "Offline";
                    document.getElementById('status-dot').classList.replace('text-success', 'text-danger');
                    Swal.fire('Berhasil!', 'Sesi telah dihapus.', 'success');
                }
            });
        }
    })
}

// FUNGSI CRUD PRODUK
function resetForm() {
    document.getElementById('modalTitle').innerText = "Tambah Produk";
    document.getElementById('formProduk').reset();
    document.getElementById('prodId').value = "";
}

function editProduk(id, nama, kategori, harga, stok) {
    document.getElementById('modalTitle').innerText = "Edit Produk";
    document.getElementById('prodId').value = id;
    document.getElementById('prodNama').value = nama;
    document.getElementById('prodKategori').value = kategori;
    document.getElementById('prodHarga').value = harga;
    document.getElementById('prodStok').value = stok;
    new bootstrap.Modal(document.getElementById('modalProduk')).show();
}

function hapusProduk(id) {
    Swal.fire({
        title: 'Hapus Produk?',
        text: "Data akan dihapus dari tampilan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('row-' + id).remove();
            Swal.fire('Terhapus!', 'Produk berhasil dibuang.', 'success');
        }
    })
}

function simpanProduk(e) {
    e.preventDefault();
    const id = document.getElementById('prodId').value;
    const nama = document.getElementById('prodNama').value;
    const kategori = document.getElementById('prodKategori').value;
    const hargaNum = parseInt(document.getElementById('prodHarga').value);
    const hargaStr = 'Rp ' + hargaNum.toLocaleString('id-ID');
    const stok = document.getElementById('prodStok').value;

    if(id) {
        // Logika Update baris tabel
        const row = document.getElementById('row-' + id);
        row.querySelector('.name-tag').innerText = nama;
        row.querySelector('.cat-tag').innerText = kategori;
        row.querySelector('.price-tag').innerText = hargaStr;
        row.querySelector('.stock-tag').innerText = stok + ' Pcs';
        Swal.fire('Berhasil!', 'Data produk diperbarui.', 'success');
    } else {
        // Logika simulasi tambah baris baru (visual saja)
        const table = document.getElementById('tabelProduk').getElementsByTagName('tbody')[0];
        const newId = Math.floor(Math.random() * 1000);
        const newRow = table.insertRow(0);
        newRow.id = "row-" + newId;
        newRow.innerHTML = `
            <td class="ps-4"><img src="img/default.png" class="product-img"></td>
            <td><span class="fw-bold name-tag text-dark">${nama}</span></td>
            <td><span class="badge rounded-pill bg-light text-dark border px-3 cat-tag">${kategori}</span></td>
            <td class="fw-bold text-success price-tag">${hargaStr}</td>
            <td><span class="text-muted stock-tag">${stok} Pcs</span></td>
            <td class="text-center">
                <button class="btn btn-sm btn-light border rounded-circle me-1" onclick="editProduk(${newId}, '${nama}', '${kategori}', ${hargaNum}, ${stok})">
                    <i class="bi bi-pencil text-primary"></i>
                </button>
                <button class="btn btn-sm btn-light border rounded-circle" onclick="hapusProduk(${newId})">
                    <i class="bi bi-trash text-danger"></i>
                </button>
            </td>
        `;
        Swal.fire('Berhasil!', 'Produk baru ditambahkan secara visual.', 'success');
    }
    bootstrap.Modal.getInstance(document.getElementById('modalProduk')).hide();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>