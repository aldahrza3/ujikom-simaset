<?php
session_start();
require_once 'koneksi.php';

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

$sumber = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;

$entitas = strtolower(trim($sumber['tipe'] ?? ''));
$id      = filter_var($sumber['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    redirectDelete('error', 'ID data tidak valid.');
}

// Konfigurasi tabel dan kolom ID yang diizinkan (whitelist)
$daftarEntitas = [
    'pengguna' => [
        'tabel' => 'tbl_pengguna',
        'kolom' => 'id_pengguna',
        'label' => 'data pengguna',
    ],
    'produk' => [
        'tabel' => 'tbl_produk',
        'kolom' => 'id_produk',
        'label' => 'data produk',
    ],
];

if (!array_key_exists($entitas, $daftarEntitas)) {
    redirectDelete('error', 'Jenis data tidak dikenal.');
}

$tabel = $daftarEntitas[$entitas]['tabel'];
$kolom = $daftarEntitas[$entitas]['kolom'];
$label = $daftarEntitas[$entitas]['label'];

// Mengecek apakah data dengan ID tersebut ada
$cekStmt = $conn->prepare("SELECT {$kolom} FROM {$tabel} WHERE {$kolom} = ? LIMIT 1");
if (!$cekStmt) {
    redirectDelete('error', 'Gagal menyiapkan pengecekan data.');
}
$cekStmt->bind_param("i", $id);
$cekStmt->execute();
$cekStmt->store_result();

if ($cekStmt->num_rows === 0) {
    $cekStmt->close();
    redirectDelete('error', ucfirst($label) . ' tidak ditemukan.');
}
$cekStmt->close();

// Menghapus data menggunakan prepared statement
$stmt = $conn->prepare("DELETE FROM {$tabel} WHERE {$kolom} = ?");
if (!$stmt) {
    redirectDelete('error', 'Gagal menyiapkan query hapus data.');
}
$stmt->bind_param("i", $id);
$berhasil = $stmt->execute();
$stmt->close();

if ($berhasil) {
    redirectDelete('success', ucfirst($label) . ' berhasil dihapus.');
}

redirectDelete('error', 'Gagal menghapus ' . $label . '.');