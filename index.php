<?php
session_start();
require_once __DIR__ . '/includes/koneksi.php';

/**
 * Mengamankan teks output HTML agar terhindar dari XSS.
 */
function e(?string $nilai): string
{
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

// Mengambil data pengguna
$penggunaList = [];
$resPengguna = $conn->query("SELECT id_pengguna, nama, email FROM tbl_pengguna ORDER BY id_pengguna DESC");
if ($resPengguna) {
    while ($row = $resPengguna->fetch_assoc()) {
        $penggunaList[] = $row;
    }
    $resPengguna->free();
}

// Mengambil data produk
$produkList = [];
$resProduk = $conn->query("SELECT id_produk, nama_produk, harga, stok FROM tbl_produk ORDER BY id_produk DESC");
if ($resProduk) {
    while ($row = $resProduk->fetch_assoc()) {
        $produkList[] = $row;
    }
    $resProduk->free();
}

// Mengambil pesan flash sekali pakai untuk SweetAlert2
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMASET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .judul-simaset {
            color: #ea6a1e;
            font-weight: 700;
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="mb-4">
        <h1 class="judul-simaset">SIMASET</h1>
        <p class="text-muted mb-0">Sistem Manajemen Pengguna dan Produk</p>
    </div>

    <!-- BAGIAN CRUD PENGGUNA -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Data Pengguna</h2>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPengguna">+ Tambah Pengguna</button>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($penggunaList)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Tidak ada data pengguna.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($penggunaList as $index => $pgn): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= e($pgn['nama']) ?></td>
                                <td><?= e($pgn['email']) ?></td>
                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-warning btn-sm btn-edit-pengguna"
                                        data-id="<?= (int)$pgn['id_pengguna'] ?>"
                                        data-nama="<?= e($pgn['nama']) ?>"
                                        data-email="<?= e($pgn['email']) ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditPengguna">
                                        Edit
                                    </button>
                                    <form action="delete.php" method="POST" class="d-inline form-hapus">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_pengguna" value="<?= (int)$pgn['id_pengguna'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- BAGIAN CRUD PRODUK -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Data Produk</h2>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">+ Tambah Produk</button>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($produkList)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Tidak ada data produk.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($produkList as $index => $prd): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= e($prd['nama_produk']) ?></td>
                                <td>Rp <?= number_format((int)$prd['harga'], 0, ',', '.') ?></td>
                                <td><?= (int)$prd['stok'] ?></td>
                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-warning btn-sm btn-edit-produk"
                                        data-id="<?= (int)$prd['id_produk'] ?>"
                                        data-nama="<?= e($prd['nama_produk']) ?>"
                                        data-harga="<?= (int)$prd['harga'] ?>"
                                        data-stok="<?= (int)$prd['stok'] ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditProduk">
                                        Edit
                                    </button>
                                    <form action="delete.php" method="POST" class="d-inline form-hapus">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_produk" value="<?= (int)$prd['id_produk'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH PENGGUNA -->
<div class="modal fade" id="modalTambahPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="create_pengguna.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Batal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="aksi" value="tambah">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PENGGUNA -->
<div class="modal fade" id="modalEditPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="update_pengguna.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Batal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id_pengguna" id="edit_id_pengguna">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" id="edit_nama_pengguna" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="edit_email_pengguna" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH PRODUK -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="create_produk.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Batal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="aksi" value="tambah">
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" min="0" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PRODUK -->
<div class="modal fade" id="modalEditProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="update_produk.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Batal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id_produk" id="edit_id_produk">
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" id="edit_nama_produk" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" id="edit_harga_produk" class="form-control" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" id="edit_stok_produk" class="form-control" min="0" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Mengisi data ke modal edit pengguna
document.querySelectorAll('.btn-edit-pengguna').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_id_pengguna').value = btn.dataset.id;
        document.getElementById('edit_nama_pengguna').value = btn.dataset.nama;
        document.getElementById('edit_email_pengguna').value = btn.dataset.email;
    });
});

// Mengisi data ke modal edit produk
document.querySelectorAll('.btn-edit-produk').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_id_produk').value = btn.dataset.id;
        document.getElementById('edit_nama_produk').value = btn.dataset.nama;
        document.getElementById('edit_harga_produk').value = btn.dataset.harga;
        document.getElementById('edit_stok_produk').value = btn.dataset.stok;
    });
});

// Konfirmasi SweetAlert2 sebelum menghapus data
document.querySelectorAll('.form-hapus').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});

<?php if ($flash): ?>
Swal.fire({
    icon: <?= json_encode($flash['type']) ?>,
    title: <?= json_encode($flash['type'] === 'success' ? 'Berhasil' : 'Perhatian') ?>,
    text: <?= json_encode($flash['pesan']) ?>
});
<?php endif; ?>
</script>
</body>
</html>