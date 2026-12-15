<?php
session_start();
require_once __DIR__ . '/includes/koneksi.php';

/**
 * Mengarahkan kembali ke halaman utama dengan pesan notifikasi SweetAlert2.
 */
function redirectCreatePengguna(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = [
        'type'  => $tipe,
        'pesan' => $pesan,
    ];
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectCreatePengguna('error', 'Metode request tidak diizinkan.');
}

$nama  = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');

// Validasi input nama dan email
if ($nama === '' || mb_strlen($nama) < 2) {
    redirectCreatePengguna('error', 'Nama pengguna wajib diisi minimal 2 karakter.');
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectCreatePengguna('error', 'Format email tidak valid.');
}

// Mengecek duplikasi email menggunakan prepared statement
$cekStmt = $conn->prepare("SELECT id_pengguna FROM tbl_pengguna WHERE email = ? LIMIT 1");
if (!$cekStmt) {
    redirectCreatePengguna('error', 'Gagal menyiapkan pengecekan email.');
}
$cekStmt->bind_param("s", $email);
$cekStmt->execute();
$cekStmt->store_result();

if ($cekStmt->num_rows > 0) {
    $cekStmt->close();
    redirectCreatePengguna('error', 'Email sudah terdaftar.');
}
$cekStmt->close();

// Menyimpan data pengguna baru menggunakan prepared statement
$stmt = $conn->prepare("INSERT INTO tbl_pengguna (nama, email) VALUES (?, ?)");
if (!$stmt) {
    redirectCreatePengguna('error', 'Gagal menyiapkan query tambah pengguna.');
}
$stmt->bind_param("ss", $nama, $email);
$berhasil = $stmt->execute();
$stmt->close();

if ($berhasil) {
    redirectCreatePengguna('success', 'Data pengguna berhasil ditambahkan.');
}

redirectCreatePengguna('error', 'Gagal menambahkan data pengguna.');