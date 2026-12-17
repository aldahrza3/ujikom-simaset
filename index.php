<?php
session_start();
require_once __DIR__ . '/includes/koneksi.php';

function e(?string $nilai): string
{
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

$penggunaList = [];
$resPengguna = $conn->query("SELECT id_pengguna, nama, email FROM tbl_pengguna ORDER BY id_pengguna DESC");
if ($resPengguna) {
    while ($row = $resPengguna->fetch_assoc()) {
        $penggunaList[] = $row;
    }
    $resPengguna->free();
}

$produkList = [];
$resProduk = $conn->query("SELECT id_produk, nama_produk, harga, stok FROM tbl_produk ORDER BY id_produk DESC");
if ($resProduk) {
    while ($row = $resProduk->fetch_assoc()) {
        $produkList[] = $row;
    }
    $resProduk->free();
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$swalSukses = $_SESSION['swal_sukses'] ?? null;
unset($_SESSION['swal_sukses']);

$swalError = $_SESSION['swal_error'] ?? null;
unset($_SESSION['swal_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMASET — Dashboard Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --bg-cream: #faf6f2;
            --surface: #ffffff;
            --accent: #d97757;
            --accent-soft: #fdebe4;
            --text-main: #2d2a28;
            --text-muted: #756f6a;
            --border-soft: #ece4dc;
        }

        body {
            background-color: var(--bg-cream);
            color: var(--text-main);
        }

        .top-bar {
            background: var(--surface);
            border-bottom: 1px solid var(--border-soft);
        }

        .brand-title {
            color: var(--accent);
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .filter-pill {
            border: 1px solid var(--border-soft);
            background: var(--surface);
            color: var(--text-muted);
            border-radius: 999px;
            padding: 0.4rem 1rem;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.15s ease;
        }

        .filter-pill:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .filter-pill.active {
            background: var(--accent-soft);
            border-color: var(--accent);
            color: var(--accent);
            font-weight: 600;
        }

        .soft-card {
            background: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            box-shadow: 0 6px 24px rgba(45, 42, 40, 0.04);
        }

        .soft-card .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-soft);
            padding: 1.1rem 1.35rem;
        }

        .btn-accent {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        .btn-accent:hover {
            background-color: #c46344;
            border-color: #c46344;
            color: #fff;
        }

        .search-input {
            max-width: 260px;
            border-radius: 10px;
            border-color: var(--border-soft);
            background-color: #fcfaf8;
        }

        .table thead th {
            background-color: #fdf8f4;
            color: var(--text-muted);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom-width: 1px;
        }
    </style>
</head>
<body>

<nav class="top-bar py-3 mb-4">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="h4 brand-title mb-0">SIMASET</h1>
            <small class="text-muted">Manajemen Data Pengguna &amp; Produk</small>
        </div>

        <div class="d-flex flex-wrap gap-2" id="filterGroup">
            <button type="button" class="filter-pill active" data-filter="all">Semua</button>
            <button type="button" class="filter-pill" data-filter="pengguna">Pengguna</button>
            <button type="button" class="filter-pill" data-filter="produk">Produk</button>
        </div>
    </div>
</nav>

<main class="container pb-5">
    <section class="soft-card mb-4" id="sectionPengguna">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <h2 class="h5 mb-0 fw-semibold">Data Pengguna</h2>
                <span class="badge rounded-pill text-bg-light border"><?= count($penggunaList) ?></span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <input type="search" id="searchPengguna" class="form-control form-control-sm search-input" placeholder="Cari nama atau email...">
                <button type="button" class="btn btn-accent btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahPengguna">
                    + Tambah Pengguna
                </button>
            </div>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0" id="tablePengguna">
                <thead>
                    <tr>
                        <th style="width: 65px;" class="ps-4">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th style="width: 165px;" class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($penggunaList)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada data pengguna.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($penggunaList as $index => $pgn): ?>
                            <tr class="row-pengguna">
                                <td class="ps-4 text-muted"><?= $index + 1 ?></td>
                                <td class="fw-medium"><?= e($pgn['nama']) ?></td>
                                <td><?= e($pgn['email']) ?></td>
                                <td class="pe-4 text-end">
                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary btn-sm btn-edit-pengguna"
                                        data-id="<?= (int)$pgn['id_pengguna'] ?>"
                                        data-nama="<?= e($pgn['nama']) ?>"
                                        data-email="<?= e($pgn['email']) ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditPengguna">
                                        Edit
                                    </button>
                                    <form action="delete.php" method="POST" class="d-inline form-hapus" data-nama="<?= e($pgn['nama']) ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_pengguna" value="<?= (int)$pgn['id_pengguna'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="soft-card" id="sectionProduk">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <h2 class="h5 mb-0 fw-semibold">Data Produk</h2>
                <span class="badge rounded-pill text-bg-light border"><?= count($produkList) ?></span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <input type="search" id="searchProduk" class="form-control form-control-sm search-input" placeholder="Cari nama produk...">
                <button type="button" class="btn btn-accent btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                    + Tambah Produk
                </button>
            </div>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0" id="tableProduk">
                <thead>
                    <tr>
                        <th style="width: 65px;" class="ps-4">No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th style="width: 165px;" class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($produkList)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data produk.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($produkList as $index => $prd): ?>
                            <tr class="row-produk">
                                <td class="ps-4 text-muted"><?= $index + 1 ?></td>
                                <td class="fw-medium"><?= e($prd['nama_produk']) ?></td>
                                <td>Rp <?= number_format((int)$prd['harga'], 0, ',', '.') ?></td>
                                <td><?= (int)$prd['stok'] ?></td>
                                <td class="pe-4 text-end">
                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary btn-sm btn-edit-produk"
                                        data-id="<?= (int)$prd['id_produk'] ?>"
                                        data-nama="<?= e($prd['nama_produk']) ?>"
                                        data-harga="<?= (int)$prd['harga'] ?>"
                                        data-stok="<?= (int)$prd['stok'] ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditProduk">
                                        Edit
                                    </button>
                                    <form action="delete.php" method="POST" class="d-inline form-hapus" data-nama="<?= e($prd['nama_produk']) ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_produk" value="<?= (int)$prd['id_produk'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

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
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-accent">Simpan</button>
            </div>
        </form>
    </div>
</div>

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
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-accent">Update</button>
            </div>
        </form>
    </div>
</div>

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
                    <input
                        type="number"
                        name="harga"
                        class="form-control"
                        min="0"
                        step="any"
                        required
                        oninvalid="this.setCustomValidity('Harga tidak boleh kurang dari 0.')"
                        oninput="this.setCustomValidity('')">
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input
                        type="number"
                        name="stok"
                        class="form-control"
                        min="0"
                        step="1"
                        required
                        oninvalid="this.setCustomValidity('Stok tidak boleh kurang dari 0.')"
                        oninput="this.setCustomValidity('')">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-accent">Simpan</button>
            </div>
        </form>
    </div>
</div>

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
                    <input
                        type="number"
                        name="harga"
                        id="edit_harga_produk"
                        class="form-control"
                        min="0"
                        step="any"
                        required
                        oninvalid="this.setCustomValidity('Harga tidak boleh kurang dari 0.')"
                        oninput="this.setCustomValidity('')">
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input
                        type="number"
                        name="stok"
                        id="edit_stok_produk"
                        class="form-control"
                        min="0"
                        step="1"
                        required
                        oninvalid="this.setCustomValidity('Stok tidak boleh kurang dari 0.')"
                        oninput="this.setCustomValidity('')">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-accent">Update</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const sectionPengguna = document.getElementById('sectionPengguna');
const sectionProduk = document.getElementById('sectionProduk');

document.querySelectorAll('.filter-pill').forEach(pill => {
    pill.addEventListener('click', () => {
        document.querySelectorAll('.filter-pill').forEach(el => el.classList.remove('active'));
        pill.classList.add('active');

        const mode = pill.dataset.filter;
        sectionPengguna.style.display = (mode === 'all' || mode === 'pengguna') ? '' : 'none';
        sectionProduk.style.display = (mode === 'all' || mode === 'produk') ? '' : 'none';
    });
});

document.getElementById('searchPengguna').addEventListener('input', function () {
    const keyword = this.value.toLowerCase().trim();
    document.querySelectorAll('.row-pengguna').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});

document.getElementById('searchProduk').addEventListener('input', function () {
    const keyword = this.value.toLowerCase().trim();
    document.querySelectorAll('.row-produk').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});

document.querySelectorAll('.btn-edit-pengguna').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_id_pengguna').value = btn.dataset.id;
        document.getElementById('edit_nama_pengguna').value = btn.dataset.nama;
        document.getElementById('edit_email_pengguna').value = btn.dataset.email;
    });
});

document.querySelectorAll('.btn-edit-produk').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_id_produk').value = btn.dataset.id;
        document.getElementById('edit_nama_produk').value = btn.dataset.nama;
        document.getElementById('edit_harga_produk').value = btn.dataset.harga;
        document.getElementById('edit_stok_produk').value = btn.dataset.stok;
    });
});

document.querySelectorAll('.form-hapus').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const nama = (form.dataset.nama || '').trim() || 'ini';
        const isPengguna = Boolean(form.querySelector('input[name="id_pengguna"]'));
        const jenisData = isPengguna ? 'pengguna' : 'produk';

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: `Yakin ingin menghapus data ${jenisData} ${nama}? Data yang dihapus tidak dapat dikembalikan.`,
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

<?php if (!empty($swalSukses)): ?>
Swal.fire({
    icon: '<?= htmlspecialchars($swalSukses['icon'] ?? 'success', ENT_QUOTES, 'UTF-8') ?>',
    title: '<?= htmlspecialchars($swalSukses['title'] ?? 'Berhasil Dihapus!', ENT_QUOTES, 'UTF-8') ?>',
    text: '<?= htmlspecialchars($swalSukses['text'] ?? 'Data berhasil dihapus.', ENT_QUOTES, 'UTF-8') ?>',
    confirmButtonText: 'OK'
});
<?php endif; ?>

<?php if (!empty($swalError)): ?>
Swal.fire({
    icon: '<?= htmlspecialchars($swalError['icon'] ?? 'error', ENT_QUOTES, 'UTF-8') ?>',
    title: '<?= htmlspecialchars($swalError['title'] ?? 'Data Tidak Ditemukan', ENT_QUOTES, 'UTF-8') ?>',
    text: '<?= htmlspecialchars($swalError['text'] ?? '', ENT_QUOTES, 'UTF-8') ?>',
    confirmButtonText: 'OK'
});
<?php endif; ?>
</script>
</body>
</html>