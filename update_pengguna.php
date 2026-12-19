<?php

require 'init.php';
$pengguna = new Pengguna($conn);

$id = ambil_id();
if ($id === false) {
    set_flash('error', 'ID pengguna tidak valid.');
    redirect('index.php');
}

$data = $pengguna->cariById($id);
if (!$data) {
    set_flash('error', 'Data pengguna tidak ditemukan.');
    redirect('index.php');
}

$nama  = $data['nama'];
$email = $data['email'];
$swal_error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = bersihkan($_POST['nama'] ?? '');
    $email = bersihkan($_POST['email'] ?? '');

    $swal_error = $pengguna->validasi($nama, $email);

    if (empty($swal_error)) {
        if ($pengguna->ubah($id, $nama, $email)) {
            set_flash('success', 'Data pengguna berhasil diperbarui.');
            redirect('index.php');
        } else {
            $swal_error[] = $pengguna->getError();
        }
    }
}

$judul = "Ubah Pengguna";
include 'header.php';
?>
<div class="card shadow-sm">
    <div class="card-header fw-bold">Ubah Pengguna</div>
    <div class="card-body">
        <form method="post" action="update_pengguna.php?id=<?= (int)$id ?>">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" maxlength="100" value="<?= e($nama) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" maxlength="100" value="<?= e($email) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>
