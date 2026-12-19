<?php

require 'init.php';

$pengguna = new Pengguna($conn);
$produk   = new Produk($conn);
$dataPengguna = $pengguna->tampil();
$dataProduk   = $produk->tampil();

$judul = "Beranda";
include 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h4 class="mb-0">Data Pengguna</h4>
    <a href="tambah_pengguna.php" class="btn btn-primary btn-sm">+ Tambah Pengguna</a>
</div>
<div class="table-responsive mb-5">
    <table class="table table-bordered table-striped bg-white align-middle">
        <thead class="table-dark">
            <tr><th style="width:60px">No</th><th>Nama</th><th>Email</th><th style="width:170px">Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (empty($dataPengguna)): ?>
            <tr><td colspan="4" class="text-center text-muted">Tidak ada data...</td></tr>
        <?php else: ?>
            <?php foreach ($dataPengguna as $i => $p): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($p['nama']) ?></td>
                <td><?= e($p['email']) ?></td>
                <td>
                    <a href="update_pengguna.php?id=<?= (int)$p['id_pengguna'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <button type="button" class="btn btn-danger btn-sm btn-hapus"
                            data-table="pengguna" data-id="<?= (int)$p['id_pengguna'] ?>"
                            data-nama="<?= e($p['nama']) ?>">Hapus</button>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h4 class="mb-0">Data Produk</h4>
    <a href="tambah_produk.php" class="btn btn-primary btn-sm">+ Tambah Produk</a>
</div>
<div class="table-responsive mb-5">
    <table class="table table-bordered table-striped bg-white align-middle">
        <thead class="table-dark">
            <tr><th style="width:60px">No</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th style="width:170px">Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (empty($dataProduk)): ?>
            <tr><td colspan="5" class="text-center text-muted">Tidak ada data...</td></tr>
        <?php else: ?>
            <?php foreach ($dataProduk as $i => $p): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($p['nama_produk']) ?></td>
                <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                <td><?= (int)$p['stok'] ?></td>
                <td>
                    <a href="update_produk.php?id=<?= (int)$p['id_produk'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <button type="button" class="btn btn-danger btn-sm btn-hapus"
                            data-table="produk" data-id="<?= (int)$p['id_produk'] ?>"
                            data-nama="<?= e($p['nama_produk']) ?>">Hapus</button>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script>

document.querySelectorAll('.btn-hapus').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
        var table = this.dataset.table;
        var id    = this.dataset.id;
        var nama  = this.dataset.nama;
        Swal.fire({
            title: 'Hapus data?',
            text: 'Data "' + nama + '" akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(function (hasil) {
            // Jika Admin memilih "Ya, Hapus!", arahkan ke delete.php
            if (hasil.isConfirmed) {
                window.location.href = 'delete.php?table=' + encodeURIComponent(table) + '&id=' + encodeURIComponent(id);
            }
        });
    });
});
</script>

<?php include 'footer.php'; ?>
