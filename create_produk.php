<?php
session_start();
require_once 'includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nama_produk = trim($_POST['nama_produk'] ?? '');
$harga_raw   = trim($_POST['harga'] ?? '');
$stok_raw    = trim($_POST['stok'] ?? '');

if ($nama_produk === '' || $harga_raw === '' || $stok_raw === '') {
    $_SESSION['alert'] = [
        'icon'  => 'warning',
        'title' => 'Perhatian',
        'text'  => 'Semua field produk wajib diisi.'
    ];
    header('Location: index.php');
    exit;
}

if (!is_numeric($harga_raw) || (float)$harga_raw < 0) {
    $_SESSION['alert'] = [
        'icon'  => 'error',
        'title' => 'Perhatian',
        'text'  => 'Harga tidak boleh kurang dari 0.'
    ];
    header('Location: index.php');
    exit;
}

if (!is_numeric($stok_raw) || (int)$stok_raw < 0) {
    $_SESSION['alert'] = [
        'icon'  => 'error',
        'title' => 'Perhatian',
        'text'  => 'Stok tidak boleh kurang dari 0.'
    ];
    header('Location: index.php');
    exit;
}

$harga = (int)$harga_raw;
$stok  = (int)$stok_raw;

$sql  = "INSERT INTO tbl_produk (nama_produk, harga, stok) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    $_SESSION['alert'] = [
        'icon'  => 'error',
        'title' => 'Kesalahan Sistem',
        'text'  => 'Gagal menyiapkan query penyimpanan produk.'
    ];
    header('Location: index.php');
    exit;
}

mysqli_stmt_bind_param($stmt, "sii", $nama_produk, $harga, $stok);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['alert'] = [
        'icon'  => 'success',
        'title' => 'Berhasil',
        'text'  => 'Data produk berhasil ditambahkan.'
    ];
} else {
    $_SESSION['alert'] = [
        'icon'  => 'error',
        'title' => 'Gagal',
        'text'  => 'Data produk gagal ditambahkan.'
    ];
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

header('Location: index.php');
exit;