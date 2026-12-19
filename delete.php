<?php

require 'init.php';

$table = $_GET['table'] ?? '';
$id    = ambil_id();

if (!in_array($table, ['pengguna', 'produk'], true) || $id === false) {
    set_flash('error', 'Permintaan tidak valid. Parameter table dan id wajib diisi dengan benar.');
    redirect('index.php');
}

if ($table === 'pengguna') {
    $model = new Pengguna($conn);
    $label = 'pengguna';
} else {
    $model = new Produk($conn);
    $label = 'produk';
}

if ($model->hapus($id)) {
    set_flash('success', "Data $label berhasil dihapus.");
} else {
    set_flash('error', "Data $label tidak ditemukan atau sudah terhapus.");
}
redirect('index.php');
