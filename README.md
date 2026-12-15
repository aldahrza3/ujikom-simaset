# SIMASET — Sistem Manajemen Pengguna dan Produk

Aplikasi web CRUD berbasis **PHP Native**, **MySQL (`mysqli`)**, **Bootstrap 5**, dan **SweetAlert2** untuk manajemen data pengguna dan produk.

## Fitur Utama
- **CRUD Data Pengguna (`tbl_pengguna`)**: tambah (`create_pengguna.php`), tampilkan (`index.php`), edit (`update_pengguna.php`), dan hapus (`delete.php`).
- **CRUD Data Produk (`tbl_produk`)**: tambah (`create_produk.php`), tampilkan (`index.php`), edit (`update_produk.php`), dan hapus (`delete.php`).
- **Keamanan & Validasi**: menggunakan *Prepared Statements* (`mysqli`), validasi input sisi server, `htmlspecialchars` untuk pencegahan XSS, serta notifikasi *flash* via `$_SESSION` dan SweetAlert2.

## Teknologi yang Digunakan
- PHP Native (`mysqli`)
- MySQL / MariaDB (XAMPP)
- Bootstrap 5
- SweetAlert2

## Cara Menjalankan di Lokal (XAMPP)
1. Salin folder proyek ke `C:\xampp\htdocs\simaset`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), buat database `db_simaset`, lalu import file `db_simaset.sql`.
4. Sesuaikan konfigurasi koneksi database pada `koneksi.php` bila diperlukan.
5. Akses aplikasi melalui browser di `http://localhost/simaset/index.php`.
