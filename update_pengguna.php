<?php
session_start();
require_once 'koneksi.php';

/**
 * Mengarahkan kembali ke halaman utama dengan pesan notifikasi SweetAlert2.
 */
function redirectUpdatePengguna(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = [
        'type'  => $tipe,
        'pesan' => $pesan,
    ];
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectUpdatePengguna('error', 'Metode request tidak diizinkan.');
}

$idPengguna = filter_var($_POST['id_pengguna'] ?? null, FILTER_VALIDATE_INT);
$nama       = trim($_POST['nama'] ?? '');
$email      = trim($_POST['email'] ?? '');

// Validasi ID, nama, dan email
if ($idPengguna === false || $idPengguna === null || $idPengguna <= 0) {
    redirectUpdatePengguna('error', 'ID pengguna tidak valid.');
}

if ($nama === '' || mb_strlen($nama) < 2) {
    redirectUpdatePengguna('error', 'Nama pengguna wajib diisi minimal 2 karakter.');
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectUpdatePengguna('error', 'Format email tidak valid.');
}

// Mengecek apakah email sudah dipakai pengguna lain
$cekStmt = $conn->prepare("SELECT id_pengguna FROM tbl_pengguna WHERE email = ? AND id_pengguna != ? LIMIT 1");
if (!$cekStmt) {
    redirectUpdatePengguna('error', 'Gagal menyiapkan pengecekan email.');
}
$cekStmt->bind_param("si", $email, $idPengguna);
$cekStmt->execute();
$cekStmt->store_result();

if ($cekStmt->num_rows > 0) {
    $cekStmt->close();
    redirectUpdatePengguna('error', 'Email sudah digunakan pengguna lain.');
}
$cekStmt->close();

// Memperbarui data pengguna menggunakan prepared statement
$stmt = $conn->prepare("UPDATE tbl_pengguna SET nama = ?, email = ? WHERE id_pengguna = ?");
if (!$stmt) {
    redirectUpdatePengguna('error', 'Gagal menyiapkan query edit pengguna.');
}
$stmt->bind_param("ssi", $nama, $email, $idPengguna);
$berhasil = $stmt->execute();
$stmt->close();

if ($berhasil) {
    redirectUpdatePengguna('success', 'Data pengguna berhasil diperbarui.');
}

redirectUpdatePengguna('error', 'Gagal memperbarui data pengguna.');