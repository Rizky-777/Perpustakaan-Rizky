<?php
/**
 * File        : pages/peminjaman/index.php
 * Deskripsi   : Halaman form transaksi peminjaman buku
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

define('BASE_URL', '/Perpustakaan-Rizky');

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../functions/helper.php';
require_once __DIR__ . '/../../functions/buku.func.php';
require_once __DIR__ . '/../../functions/anggota.func.php';
require_once __DIR__ . '/../../functions/pinjam.func.php';

cekLogin();

$pageTitle = 'Transaksi Peminjaman';

// Ambil data untuk select
$arrAnggota = tampilAnggota($pdo);
$arrBuku    = tampilBuku($pdo); // Array multidimensi

// Ambil semua peminjaman aktif (terurut by jatuh tempo)
$peminjamanAktif = getPeminjamanAktif($pdo);
$peminjamanAktif = urutkanPeminjaman($peminjamanAktif); // Sort ascending

include __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <h1><i class="bi bi-arrow-up-circle me-2 text-warning"></i>Transaksi Peminjaman</h1>
</div>

<?= flashMessage() ?>

<div class="row g-4">
    <!-- Form Peminjaman -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white py-3">
                <h2 class="h6 mb-0"><i class="bi bi-plus-circle me-2"></i>Form Peminjaman Baru</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/pages/peminjaman/proses.php" novalidate id="formPeminjaman">
                    <div class="mb-3">
                        <label for="id_anggota" class="form-label">Pilih Anggota <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_anggota" name="id_anggota" required>
                            <option value="">-- Pilih Anggota --</option>
                            <?php foreach ($arrAnggota as $anggota): ?>
                            <option value="<?= (int)$anggota['id'] ?>">
                                <?= htmlspecialchars($anggota['kode_anggota'] . ' — ' . $anggota['nama']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="id_buku" class="form-label">Pilih Buku <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_buku" name="id_buku" required>
                            <option value="">-- Pilih Buku --</option>
                            <?php foreach ($arrBuku as $buku): ?>
                            <option value="<?= (int)$buku['id'] ?>"
                                    <?= ((int)$buku['stok'] === 0) ? 'disabled' : '' ?>>
                                <?= htmlspecialchars($buku['kode_buku'] . ' — ' . $buku['judul']) ?>
                                (Stok: <?= (int)$buku['stok'] ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text text-muted">Buku dengan stok 0 tidak dapat dipilih.</div>
                    </div>

                    <div class="mb-3">
                        <label for="tanggalPinjam" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggalPinjam" name="tanggal_pinjam"
                               value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="tanggalJatuhTempo" class="form-label">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggalJatuhTempo" name="tanggal_jatuh_tempo"
                               value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                        <div class="form-text text-muted">Default 7 hari dari tanggal pinjam.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="btnPinjam">
                        <i class="bi bi-check-circle me-1"></i>Proses Peminjaman
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Peminjaman Aktif -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h2 class="h6 mb-0"><i class="bi bi-list-check me-2 text-primary"></i>Daftar Peminjaman Aktif</h2>
                <span class="badge bg-primary"><?= count($peminjamanAktif) ?> data</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover datatable mb-0" id="tablePeminjaman">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($peminjamanAktif)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-check2-all fs-4 d-block mb-1 text-success"></i>Tidak ada peminjaman aktif
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($peminjamanAktif as $row): ?>
                            <tr>
                                <td><code><?= htmlspecialchars($row['kode_pinjam']) ?></code></td>
                                <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                                <td><?= htmlspecialchars($row['judul_buku']) ?></td>
                                <td><?= htmlspecialchars($row['tanggal_pinjam']) ?></td>
                                <td><?= htmlspecialchars($row['tanggal_jatuh_tempo']) ?></td>
                                <td><?= badgeStatus(getStatusPinjam($row['tanggal_jatuh_tempo'], $row['status'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
