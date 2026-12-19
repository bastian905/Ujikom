<?php

require 'init.php';
$pengguna   = new Pengguna($conn);
$nama = "";
$email = "";
$swal_error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = bersihkan($_POST['nama'] ?? '');
    $email = bersihkan($_POST['email'] ?? '');

    $swal_error = $pengguna->validasi($nama, $email);

    if (empty($swal_error)) {
        // Simpan ke database (prepared statement)
        if ($pengguna->tambah($nama, $email)) {
            set_flash('success', 'Data pengguna berhasil ditambahkan.');
            redirect('index.php');
        } else {
            $swal_error[] = $pengguna->getError();
        }
    }
}

$judul = "Tambah Pengguna";
include 'header.php';
?>
<div class="card shadow-sm">
    <div class="card-header fw-bold">Tambah Pengguna</div>
    <div class="card-body">
        <form method="post" action="tambah_pengguna.php">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" maxlength="100" value="<?= e($nama) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" maxlength="100" value="<?= e($email) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>
