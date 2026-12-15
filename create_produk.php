<?php
session_start();
require_once __DIR__ . '/includes/koneksi.php';

/**
 * Mengarahkan kembali ke halaman utama dengan pesan notifikasi SweetAlert2.
 */
function redirectCreateProduk(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = [
        'type'  => $tipe,
        'pesan' => $pesan,
    ];
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectCreateProduk('error', 'Metode request tidak diizinkan.');
}

$namaProduk = trim($_POST['nama_produk'] ?? '');
$harga      = filter_var($_POST['harga'] ?? null, FILTER_VALIDATE_INT);
$stok       = filter_var($_POST['stok'] ?? null, FILTER_VALIDATE_INT);

// Validasi nama produk, harga, dan stok
if ($namaProduk === '') {
    redirectCreateProduk('error', 'Nama produk tidak boleh kosong.');
}

if ($harga === false || $harga === null || $harga < 0) {
    redirectCreateProduk('error', 'Harga harus berupa angka bulat dan tidak boleh negatif.');
}

if ($stok === false || $stok === null || $stok < 0) {
    redirectCreateProduk('error', 'Stok harus berupa angka bulat dan tidak boleh negatif.');
}

// Menyimpan data produk baru menggunakan prepared statement
$stmt = $conn->prepare("INSERT INTO tbl_produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
if (!$stmt) {
    redirectCreateProduk('error', 'Gagal menyiapkan query tambah produk.');
}
$stmt->bind_param("sii", $namaProduk, $harga, $stok);
$berhasil = $stmt->execute();
$stmt->close();

if ($berhasil) {
    redirectCreateProduk('success', 'Data produk berhasil ditambahkan.');
}

redirectCreateProduk('error', 'Gagal menambahkan data produk.');