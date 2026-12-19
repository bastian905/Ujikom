<?php

session_start();
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Pengguna.php';
require_once __DIR__ . '/Produk.php';

try {
    $db   = new Database();
    $conn = $db->connect();
} catch (Exception $e) {
    die("Koneksi database gagal. Pastikan MySQL di Laragon aktif dan database 'simaset' sudah dibuat.");
}


function set_flash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}


function redirect($url)
{
    header("Location: $url");
    exit;
}


function bersihkan($teks)
{
    return trim(strip_tags((string)$teks));
}


function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}


function ambil_id()
{
    return filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
}
