<?php
session_start();
require_once 'koneksi.php';

/**
 * Mengarahkan kembali ke halaman utama dengan pesan notifikasi SweetAlert2.
 */
function redirectUpdateProduk(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = [
        'type'  => $tipe,
        'pesan' => $pesan,
    ];
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectUpdateProduk('error', 'Metode request tidak diizinkan.');
}

$idProduk   = filter_var($_POST['id_produk'] ?? null, FILTER_VALIDATE_INT);
$namaProduk = trim($_POST['nama_produk'] ?? '');
$harga      = filter_var($_POST['harga'] ?? null, FILTER_VALIDATE_INT);
$stok       = filter_var($_POST['stok'] ?? null, FILTER_VALIDATE_INT);

// Validasi ID produk, nama, harga, dan stok
if ($idProduk === false || $idProduk === null || $idProduk <= 0) {
    redirectUpdateProduk('error', 'ID produk tidak valid.');
}

if ($namaProduk === '') {
    redirectUpdateProduk('error', 'Nama produk tidak boleh kosong.');
}

if ($harga === false || $harga === null || $harga < 0) {
    redirectUpdateProduk('error', 'Harga harus berupa angka bulat dan tidak boleh negatif.');
}

if ($stok === false || $stok === null || $stok < 0) {
    redirectUpdateProduk('error', 'Stok harus berupa angka bulat dan tidak boleh negatif.');
}

// Memperbarui data produk menggunakan prepared statement
$stmt = $conn->prepare("UPDATE tbl_produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
if (!$stmt) {
    redirectUpdateProduk('error', 'Gagal menyiapkan query edit produk.');
}
$stmt->bind_param("siii", $namaProduk, $harga, $stok, $idProduk);
$berhasil = $stmt->execute();
$stmt->close();

if ($berhasil) {
    redirectUpdateProduk('success', 'Data produk berhasil diperbarui.');
}

redirectUpdateProduk('error', 'Gagal memperbarui data produk.');