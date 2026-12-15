<?php
session_start();
require_once __DIR__ . '/includes/koneksi.php';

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

$idProduk   = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
$namaProduk = trim($_POST['nama_produk'] ?? '');
$harga      = filter_input(INPUT_POST, 'harga', FILTER_VALIDATE_INT);
$stok       = filter_input(INPUT_POST, 'stok', FILTER_VALIDATE_INT);

if (!$idProduk || $idProduk <= 0) {
    redirectUpdateProduk('error', 'ID produk tidak valid.');
}

if ($namaProduk === '' || mb_strlen($namaProduk) < 2) {
    redirectUpdateProduk('error', 'Nama produk wajib diisi minimal 2 karakter.');
}

if ($harga === false || $harga === null || $harga < 0) {
    redirectUpdateProduk('error', 'Harga produk harus berupa angka 0 atau lebih.');
}

if ($stok === false || $stok === null || $stok < 0) {
    redirectUpdateProduk('error', 'Stok produk harus berupa angka 0 atau lebih.');
}

$stmt = $conn->prepare("UPDATE tbl_produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?");
if (!$stmt) {
    redirectUpdateProduk('error', 'Gagal menyiapkan query update produk.');
}

$stmt->bind_param("siii", $namaProduk, $harga, $stok, $idProduk);
$berhasil = $stmt->execute();
$stmt->close();

if ($berhasil) {
    redirectUpdateProduk('success', 'Data produk berhasil diperbarui.');
}

redirectUpdateProduk('error', 'Gagal memperbarui data produk.');