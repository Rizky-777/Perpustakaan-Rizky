<?php
/**
 * File        : pages/buku/index.php
 * Deskripsi   : Halaman daftar buku dengan DataTables
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

define('BASE_URL', '/Perpustakaan-Rizky');

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../functions/helper.php';
require_once __DIR__ . '/../../functions/buku.func.php';

cekLogin();

$pageTitle = 'Data Buku';

// Ambil semua buku (array multidimensi)
$arrBuku = tampilBuku($pdo);

include __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <h1><i class="bi bi-journals me-2 text-primary"></i>Data Buku</h1>
    <a href="<?= BASE_URL ?>/pages/buku/tambah.php" class="btn btn-primary" id="btnTambahBuku">
        <i class="bi bi-plus-circle me-1"></i>Tambah Buku
    </a>
</div>

<?= flashMessage() ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable" id="tableBuku" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($arrBuku)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>Belum ada data buku
                        </td>
                    </tr>
                    <?php else: ?>
                    <!-- INI ADALAH PROSES LOOPING (PERULANGAN) -->
                    <!-- Data dari database di-looping di sini untuk membuat baris tabel secara otomatis -->
                    <?php foreach ($arrBuku as $no => $buku): ?>
                    <tr>
                        <td><?= $no + 1 ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($buku['kode_buku']) ?></span></td>
                        <td class="fw-semibold"><?= htmlspecialchars($buku['judul']) ?></td>
                        <td><?= htmlspecialchars($buku['pengarang']) ?></td>
                        <td><?= htmlspecialchars($buku['penerbit']) ?></td>
                        <td><?= htmlspecialchars($buku['tahun']) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($buku['kategori']) ?></span></td>
                        <td>
                            <?php if ((int)$buku['stok'] === 0): ?>
                                <span class="badge bg-danger">Habis</span>
                            <?php elseif ((int)$buku['stok'] <= 2): ?>
                                <span class="badge bg-warning text-dark"><?= (int)$buku['stok'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-success"><?= (int)$buku['stok'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="<?= BASE_URL ?>/pages/buku/edit.php?id=<?= (int)$buku['id'] ?>"
                               class="btn btn-warning btn-action me-1"
                               title="Edit buku <?= htmlspecialchars($buku['judul']) ?>"
                               id="btnEditBuku<?= (int)$buku['id'] ?>">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/pages/buku/hapus.php?id=<?= (int)$buku['id'] ?>"
                               class="btn btn-danger btn-action btn-hapus"
                               data-nama="<?= htmlspecialchars($buku['judul']) ?>"
                               title="Hapus buku <?= htmlspecialchars($buku['judul']) ?>"
                               id="btnHapusBuku<?= (int)$buku['id'] ?>">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
