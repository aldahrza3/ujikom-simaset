<?php
session_start();
require_once 'koneksi.php';

/**
 * Mengarahkan kembali ke halaman utama dengan pesan SweetAlert2.
 */
function redirectDenganPesan(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = [
        'type'  => $tipe,
        'pesan' => $pesan,
    ];
    header("Location: index.php");
    exit;
}

/**
 * Validasi input nama dan email pengguna.
 */
function validasiInputPengguna(string $nama, string $email): ?string
{
    if ($nama === '' || mb_strlen($nama) < 2) {
        return "Nama pengguna wajib diisi minimal 2 karakter.";
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Format email tidak valid.";
    }
    return null;
}

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

if ($aksi === 'tambah') {
    // Mengambil dan membersihkan input tambah pengguna
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $errorValidasi = validasiInputPengguna($nama, $email);
    if ($errorValidasi !== null) {
        redirectDenganPesan('error', $errorValidasi);
    }

    // Mengecek agar email tidak duplikat
    $cekStmt = $conn->prepare("SELECT id_pengguna FROM tbl_pengguna WHERE email = ? LIMIT 1");
    if (!$cekStmt) {
        redirectDenganPesan('error', 'Gagal menyiapkan pengecekan email.');
    }
    $cekStmt->bind_param("s", $email);
    $cekStmt->execute();
    $cekStmt->store_result();
    if ($cekStmt->num_rows > 0) {
        $cekStmt->close();
        redirectDenganPesan('error', 'Email sudah terdaftar.');
    }
    $cekStmt->close();

    // Menyimpan data pengguna menggunakan prepared statement
    $stmt = $conn->prepare("INSERT INTO tbl_pengguna (nama, email) VALUES (?, ?)");
    if (!$stmt) {
        redirectDenganPesan('error', 'Gagal menyiapkan query tambah pengguna.');
    }
    $stmt->bind_param("ss", $nama, $email);
    $berhasil = $stmt->execute();
    $stmt->close();

    if ($berhasil) {
        redirectDenganPesan('success', 'Data pengguna berhasil ditambahkan.');
    }
    redirectDenganPesan('error', 'Gagal menambahkan data pengguna.');
}

if ($aksi === 'edit') {
    // Validasi ID dan input perubahan pengguna
    $id    = filter_input(INPUT_POST, 'id_pengguna', FILTER_VALIDATE_INT);
    $nama  = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!$id || $id <= 0) {
        redirectDenganPesan('error', 'ID pengguna tidak valid.');
    }

    $errorValidasi = validasiInputPengguna($nama, $email);
    if ($errorValidasi !== null) {
        redirectDenganPesan('error', $errorValidasi);
    }

    // Mengecek duplikasi email pada data pengguna lain
    $cekStmt = $conn->prepare("SELECT id_pengguna FROM tbl_pengguna WHERE email = ? AND id_pengguna != ? LIMIT 1");
    if (!$cekStmt) {
        redirectDenganPesan('error', 'Gagal menyiapkan pengecekan email.');
    }
    $cekStmt->bind_param("si", $email, $id);
    $cekStmt->execute();
    $cekStmt->store_result();
    if ($cekStmt->num_rows > 0) {
        $cekStmt->close();
        redirectDenganPesan('error', 'Email sudah digunakan pengguna lain.');
    }
    $cekStmt->close();

    // Memperbarui data pengguna menggunakan prepared statement
    $stmt = $conn->prepare("UPDATE tbl_pengguna SET nama = ?, email = ? WHERE id_pengguna = ?");
    if (!$stmt) {
        redirectDenganPesan('error', 'Gagal menyiapkan query edit pengguna.');
    }
    $stmt->bind_param("ssi", $nama, $email, $id);
    $berhasil = $stmt->execute();
    $stmt->close();

    if ($berhasil) {
        redirectDenganPesan('success', 'Data pengguna berhasil diperbarui.');
    }
    redirectDenganPesan('error', 'Gagal memperbarui data pengguna.');
}

if ($aksi === 'hapus') {
    // Validasi ID sebelum menghapus data pengguna
    $id = filter_input(INPUT_POST, 'id_pengguna', FILTER_VALIDATE_INT)
        ?? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        redirectDenganPesan('error', 'ID pengguna tidak ditemukan atau tidak valid.');
    }

    $stmt = $conn->prepare("DELETE FROM tbl_pengguna WHERE id_pengguna = ?");
    if (!$stmt) {
        redirectDenganPesan('error', 'Gagal menyiapkan query hapus pengguna.');
    }
    $stmt->bind_param("i", $id);
    $berhasil = $stmt->execute();
    $terhapus = $stmt->affected_rows;
    $stmt->close();

    if ($berhasil && $terhapus > 0) {
        redirectDenganPesan('success', 'Data pengguna berhasil dihapus.');
    }
    redirectDenganPesan('error', 'Data pengguna gagal dihapus atau tidak ditemukan.');
}

redirectDenganPesan('error', 'Aksi tidak dikenali.');