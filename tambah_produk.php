<?php

require 'init.php';
$produk = new Produk($conn);
$nama = "";
$harga = "";
$stok = "";
$swal_error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = bersihkan($_POST['nama_produk'] ?? '');
    $harga = bersihkan($_POST['harga'] ?? '');
    $stok  = bersihkan($_POST['stok'] ?? '');

    $swal_error = $produk->validasi($nama, $harga, $stok);

    if (empty($swal_error)) {
        // Simpan ke database (prepared statement)
        if ($produk->tambah($nama, $harga, $stok)) {
            set_flash('success', 'Data produk berhasil ditambahkan.');
            redirect('index.php');
        } else {
            $swal_error[] = $produk->getError();
        }
    }
}

$judul = "Tambah Produk";
include 'header.php';
?>
<div class="card shadow-sm">
    <div class="card-header fw-bold">Tambah Produk</div>
    <div class="card-body">
        <form method="post" action="tambah_produk.php">
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" maxlength="100" value="<?= e($nama) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="text" name="harga" class="form-control" value="<?= e($harga) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="text" name="stok" class="form-control" value="<?= e($stok) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>
