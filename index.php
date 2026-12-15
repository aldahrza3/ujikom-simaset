<?php
require_once "koneksi.php";

$queryProduk   = mysqli_query($conn, "SELECT * FROM tbl_produk ORDER BY id_produk DESC");
$queryPengguna = mysqli_query($conn, "SELECT * FROM tbl_pengguna ORDER BY id_pengguna DESC");
$status        = $_GET['status'] ?? '';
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
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 judul-simaset">SIMASET</h1>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                + Tambah Produk
            </button>
        </div>

        <div class="card mb-4">
            <div class="card-header">Data Produk</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stock</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if ($queryProduk && mysqli_num_rows($queryProduk) > 0):
                            while ($row = mysqli_fetch_assoc($queryProduk)):
                                $idProduk   = (int) $row['id_produk'];
                                $namaProduk = $row['nama_produk'] ?? '';
                                $harga      = (int) ($row['harga'] ?? 0);
                                $stock      = (int) ($row['stock'] ?? 0);
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($namaProduk, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>Rp <?= number_format($harga, 0, ',', '.'); ?></td>
                            <td><?= $stock; ?></td>
                            <td>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-warning btn-edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditProduk"
                                    data-id="<?= $idProduk; ?>"
                                    data-nama="<?= htmlspecialchars($namaProduk, ENT_QUOTES, 'UTF-8'); ?>"
                                    data-harga="<?= $harga; ?>"
                                    data-stock="<?= $stock; ?>">
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger btn-hapus"
                                    data-id="<?= $idProduk; ?>"
                                    data-nama="<?= htmlspecialchars($namaProduk, ENT_QUOTES, 'UTF-8'); ?>">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data produk.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Data Pengguna</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $noUser = 1;
                        if ($queryPengguna && mysqli_num_rows($queryPengguna) > 0):
                            while ($user = mysqli_fetch_assoc($queryPengguna)):
                                $namaUser  = $user['nama'] ?? '-';
                                $emailUser = $user['email'] ?? '-';
                        ?>
                        <tr>
                            <td><?= $noUser++; ?></td>
                            <td><?= htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($emailUser, ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada data pengguna.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Produk -->
    <div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="proses_produk.php?aksi=tambah" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Produk -->
    <div class="modal fade" id="modalEditProduk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="proses_produk.php?aksi=edit" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_produk" id="edit-id">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" id="edit-nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" id="edit-harga" class="form-control" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" id="edit-stock" class="form-control" min="0" required>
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
        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('edit-id').value    = btn.dataset.id;
                document.getElementById('edit-nama').value  = btn.dataset.nama;
                document.getElementById('edit-harga').value = btn.dataset.harga;
                document.getElementById('edit-stock').value = btn.dataset.stock;
            });
        });

        document.querySelectorAll('.btn-hapus').forEach(btn => {
            btn.addEventListener('click', () => {
                const id   = btn.dataset.id;
                const nama = btn.dataset.nama;
                Swal.fire({
                    title: 'Hapus data?',
                    text: `Produk "${nama}" akan dihapus.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then(result => {
                    if (result.isConfirmed) {
                        window.location.href = `proses_produk.php?aksi=hapus&id_produk=${id}`;
                    }
                });
            });
        });

        const statusMap = {
            added:   { title: 'Berhasil', text: 'Produk berhasil ditambahkan.', icon: 'success' },
            updated: { title: 'Berhasil', text: 'Produk berhasil diperbarui.', icon: 'success' },
            deleted: { title: 'Terhapus', text: 'Produk berhasil dihapus.', icon: 'success' },
            invalid: { title: 'Input tidak valid', text: 'Periksa kembali isian form.', icon: 'warning' },
            error:   { title: 'Gagal', text: 'Terjadi kesalahan saat memproses data.', icon: 'error' }
        };

        const currentStatus = "<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>";
        if (statusMap[currentStatus]) {
            Swal.fire(statusMap[currentStatus]).then(() => {
                window.history.replaceState({}, document.title, window.location.pathname);
            });
        }
    </script>
</body>
</html>