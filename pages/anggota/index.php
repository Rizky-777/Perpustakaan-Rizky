<?php
/**
 * File        : pages/anggota/index.php
 * Deskripsi   : Halaman daftar anggota perpustakaan
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

define('BASE_URL', '/Perpustakaan-Rizky');

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../functions/helper.php';
require_once __DIR__ . '/../../functions/anggota.func.php';

cekLogin();

$pageTitle = 'Data Anggota';

$arrAnggota = tampilAnggota($pdo);

include __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <h1><i class="bi bi-people me-2 text-success"></i>Data Anggota</h1>
    <a href="<?= BASE_URL ?>/pages/anggota/tambah.php" class="btn btn-success" id="btnTambahAnggota">
        <i class="bi bi-person-plus me-1"></i>Tambah Anggota
    </a>
</div>

<?= flashMessage() ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable" id="tableAnggota" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>L/P</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($arrAnggota)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>Belum ada data anggota
                        </td>
                    </tr>
                    <?php else: ?>
                    <!-- INI ADALAH PROSES LOOPING (PERULANGAN) -->
                    <!-- Kode ini akan dijalankan berulang kali sesuai dengan jumlah data anggota yang ada -->
                    <?php foreach ($arrAnggota as $no => $anggota): ?>
                    <tr>
                        <td><?= $no + 1 ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($anggota['kode_anggota']) ?></span></td>
                        <td class="fw-semibold"><?= htmlspecialchars($anggota['nama']) ?></td>
                        <td>
                            <?php if ($anggota['jenis_kelamin'] === 'L'): ?>
                                <span class="badge bg-primary"><i class="bi bi-gender-male me-1"></i>L</span>
                            <?php else: ?>
                                <span class="badge bg-danger"><i class="bi bi-gender-female me-1"></i>P</span>
                            <?php endif; ?>
                        </td>
                        <td style="max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                            title="<?= htmlspecialchars($anggota['alamat']) ?>">
                            <?= htmlspecialchars($anggota['alamat']) ?>
                        </td>
                        <td><?= htmlspecialchars($anggota['telepon']) ?></td>
                        <td><?= htmlspecialchars($anggota['email']) ?></td>
                        <td class="text-center text-nowrap">
                            <a href="<?= BASE_URL ?>/pages/anggota/edit.php?id=<?= (int)$anggota['id'] ?>"
                               class="btn btn-warning btn-action me-1"
                               title="Edit anggota"
                               id="btnEditAnggota<?= (int)$anggota['id'] ?>">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/pages/anggota/hapus.php?id=<?= (int)$anggota['id'] ?>"
                               class="btn btn-danger btn-action btn-hapus"
                               data-nama="<?= htmlspecialchars($anggota['nama']) ?>"
                               title="Hapus anggota"
                               id="btnHapusAnggota<?= (int)$anggota['id'] ?>">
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
