<?php
session_start();
require_once __DIR__ . '/includes/koneksi.php';

/**
 * Mengarahkan kembali ke halaman utama dengan pesan notifikasi SweetAlert2.
 */
function redirectDelete(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = [
        'type'  => $tipe,
        'pesan' => $pesan,
    ];
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectDelete('error', 'Metode request tidak diizinkan.');
}

$idPengguna = filter_input(INPUT_POST, 'id_pengguna', FILTER_VALIDATE_INT);
$idProduk   = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);

if ($idPengguna && $idPengguna > 0) {
    $stmt = $conn->prepare("DELETE FROM tbl_pengguna WHERE id_pengguna = ?");
    if (!$stmt) {
        redirectDelete('error', 'Gagal menyiapkan query hapus pengguna.');
    }
    $stmt->bind_param("i", $idPengguna);
    $berhasil = $stmt->execute();
    $terhapus = $stmt->affected_rows;
    $stmt->close();

    if ($berhasil && $terhapus > 0) {
        redirectDelete('success', 'Data pengguna berhasil dihapus.');
    }
    redirectDelete('error', 'Data pengguna tidak ditemukan atau gagal dihapus.');
}

if ($idProduk && $idProduk > 0) {
    $stmt = $conn->prepare("DELETE FROM tbl_produk WHERE id_produk = ?");
    if (!$stmt) {
        redirectDelete('error', 'Gagal menyiapkan query hapus produk.');
    }
    $stmt->bind_param("i", $idProduk);
    $berhasil = $stmt->execute();
    $terhapus = $stmt->affected_rows;
    $stmt->close();

    if ($berhasil && $terhapus > 0) {
        redirectDelete('success', 'Data produk berhasil dihapus.');
    }
    redirectDelete('error', 'Data produk tidak ditemukan atau gagal dihapus.');
}

redirectDelete('error', 'ID data yang akan dihapus tidak valid.');