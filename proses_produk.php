<?php
require_once "koneksi.php";

$aksi = $_REQUEST['aksi'] ?? '';

if ($aksi === 'tambah') {
    $nama_produk = trim($_POST['nama_produk'] ?? '');
    $stock       = (int) ($_POST['stock'] ?? 0);
    $harga       = (int) ($_POST['harga'] ?? 0);

    if ($nama_produk === '' || $stock < 0 || $harga < 0) {
        header("Location: index.php?status=invalid");
        exit;
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO tbl_produk (nama_produk, stock, harga) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sii", $nama_produk, $stock, $harga);
    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php?status=" . ($berhasil ? "added" : "error"));
    exit;
}

if ($aksi === 'edit') {
    $id_produk   = (int) ($_POST['id_produk'] ?? 0);
    $nama_produk = trim($_POST['nama_produk'] ?? '');
    $stock       = (int) ($_POST['stock'] ?? 0);
    $harga       = (int) ($_POST['harga'] ?? 0);

    if ($id_produk <= 0 || $nama_produk === '' || $stock < 0 || $harga < 0) {
        header("Location: index.php?status=invalid");
        exit;
    }

    $stmt = mysqli_prepare($conn, "UPDATE tbl_produk SET nama_produk = ?, stock = ?, harga = ? WHERE id_produk = ?");
    mysqli_stmt_bind_param($stmt, "siii", $nama_produk, $stock, $harga, $id_produk);
    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php?status=" . ($berhasil ? "updated" : "error"));
    exit;
}

if ($aksi === 'hapus') {
    $id_produk = (int) ($_GET['id_produk'] ?? 0);

    if ($id_produk <= 0) {
        header("Location: index.php?status=invalid");
        exit;
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM tbl_produk WHERE id_produk = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_produk);
    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php?status=" . ($berhasil ? "deleted" : "error"));
    exit;
}

header("Location: index.php");
exit;