<?php
session_start();
require_once 'includes/koneksi.php';

$db = $koneksi ?? $conn ?? null;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!$db) {
    $_SESSION['alert'] = [
        'icon'  => 'error',
        'title' => 'Kesalahan Koneksi',
        'text'  => 'Koneksi database tidak tersedia.'
    ];
    header('Location: index.php');
    exit;
}

$id_raw      = trim($_POST['id'] ?? $_POST['id_produk'] ?? '');
$nama_produk = trim($_POST['nama_produk'] ?? '');
$harga_raw   = trim($_POST['harga'] ?? '');
$stok_raw    = trim($_POST['stok'] ?? '');

if ($id_raw === '' || !is_numeric($id_raw) || (int)$id_raw <= 0) {
    $_SESSION['alert'] = [
        'icon'  => 'error',
        'title' => 'Kesalahan',
        'text'  => 'ID produk tidak valid.'
    ];
    header('Location: index.php');
    exit;
}

if ($nama_produk === '' || $harga_raw === '' || $stok_raw === '') {
    $_SESSION['alert'] = [
        'icon'  => 'warning',
        'title' => 'Perhatian',
        'text'  => 'Nama produk, harga, dan stok wajib diisi.'
    ];
    header('Location: index.php');
    exit;
}

if (!is_numeric($harga_raw) || (float)$harga_raw < 0) {
    $_SESSION['alert'] = [
        'icon'  => 'error',
        'title' => 'Perhatian',
        'text'  => 'Harga tidak boleh bernilai minus.'
    ];
    header('Location: index.php');
    exit;
}

if (!is_numeric($stok_raw) || (int)$stok_raw < 0) {
    $_SESSION['alert'] = [
        'icon'  => 'error',
        'title' => 'Perhatian',
        'text'  => 'Stok tidak boleh bernilai minus.'
    ];
    header('Location: index.php');
    exit;
}

$id    = (int)$id_raw;
$harga = (int)$harga_raw;
$stok  = (int)$stok_raw;

$sql  = "UPDATE tbl_produk SET nama_produk = ?, harga = ?, stok = ? WHERE id = ?";
$stmt = mysqli_prepare($db, $sql);

if (!$stmt) {
    $_SESSION['alert'] = [
        'icon'  => 'error',
        'title' => 'Kesalahan Sistem',
        'text'  => 'Gagal menyiapkan query pembaruan produk.'
    ];
    header('Location: index.php');
    exit;
}

mysqli_stmt_bind_param($stmt, "siii", $nama_produk, $harga, $stok, $id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['alert'] = [
        'icon'  => 'success',
        'title' => 'Berhasil',
        'text'  => 'Data produk berhasil diperbarui.'
    ];
} else {
    $_SESSION['alert'] = [
        'icon'  => 'error',
        'title' => 'Gagal',
        'text'  => 'Data produk gagal diperbarui.'
    ];
}

mysqli_stmt_close($stmt);
mysqli_close($db);

header('Location: index.php');
exit;