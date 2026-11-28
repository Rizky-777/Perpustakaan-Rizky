<?php
/**
 * File        : pages/laporan/index.php
 * Deskripsi   : Halaman laporan seluruh transaksi dengan filter
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

define('BASE_URL', '/Perpustakaan-Rizky');

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../functions/helper.php';
require_once __DIR__ . '/../../functions/pinjam.func.php';

cekLogin();

$pageTitle = 'Laporan Peminjaman';

// Ambil parameter filter dari GET
$statusFilter = $_GET['status'] ?? 'semua';
$dari         = $_GET['dari']   ?? '';
$sampai       = $_GET['sampai'] ?? '';

// Ambil data laporan
$laporan = getAllPeminjaman($pdo, $statusFilter, $dari, $sampai);

// Hitung total denda dari data yang ditampilkan
$totalDenda = 0;
foreach ($laporan as $row) {
    $totalDenda += (int) $row['denda'];
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <h1><i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Laporan Peminjaman</h1>
</div>

<!-- Filter Panel -->
<div class="card mb-4 shadow-sm border-0">
    <div class="card-body">
        <form method="GET" action="" id="formFilterLaporan">
            <div class="row align-items-end g-3">
                <div class="col-md-3">
                    <label for="status" class="form-label text-muted small fw-semibold">Status Peminjaman</label>
                    <select class="form-select" id="status" name="status">
                        <option value="semua"    <?= $statusFilter === 'semua'    ? 'selected' : '' ?>>Semua Status</option>
                        <option value="Dipinjam" <?= $statusFilter === 'Dipinjam' ? 'selected' : '' ?>>Sedang Dipinjam</option>
                        <option value="Kembali"  <?= $statusFilter === 'Kembali'  ? 'selected' : '' ?>>Sudah Kembali</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="dari" class="form-label text-muted small fw-semibold">Dari Tanggal (Pinjam)</label>
                    <input type="date" class="form-control" id="dari" name="dari" value="<?= htmlspecialchars($dari) ?>">
                </div>
                <div class="col-md-3">
                    <label for="sampai" class="form-label text-muted small fw-semibold">Sampai Tanggal (Pinjam)</label>
                    <input type="date" class="form-control" id="sampai" name="sampai" value="<?= htmlspecialchars($sampai) ?>">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-funnel-fill me-1"></i>Filter
                    </button>
                    <a href="<?= BASE_URL ?>/pages/laporan/index.php" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Laporan -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 mb-0 text-primary fw-bold"><i class="bi bi-table me-2"></i>Data Laporan</h2>
        <div class="text-muted small">Total Data: <strong><?= count($laporan) ?></strong></div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable table-bordered mb-0" id="tableLaporan">
                <thead>
                    <tr class="bg-light">
                        <th>No</th>
                        <th>Kode</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th class="text-end">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporan)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                            Data laporan tidak ditemukan
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($laporan as $no => $row): ?>
                    <?php $statusDisplay = getStatusPinjam($row['tanggal_jatuh_tempo'], $row['status'], $row['tanggal_kembali']); ?>
                    <tr>
                        <td><?= $no + 1 ?></td>
                        <td><code><?= htmlspecialchars($row['kode_pinjam']) ?></code></td>
                        <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                        <td style="max-width:200px" class="text-truncate" title="<?= htmlspecialchars($row['judul_buku']) ?>">
                            <?= htmlspecialchars($row['judul_buku']) ?>
                        </td>
                        <td><?= htmlspecialchars($row['tanggal_pinjam']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal_jatuh_tempo']) ?></td>
                        <td>
                            <?php if ($row['tanggal_kembali']): ?>
                                <?= htmlspecialchars($row['tanggal_kembali']) ?>
                            <?php else: ?>
                                <span class="text-muted fst-italic">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= badgeStatus($statusDisplay) ?></td>
                        <td class="text-end fw-semibold <?= $row['denda'] > 0 ? 'text-danger' : 'text-success' ?>">
                            <?= formatRupiah((int)$row['denda']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <?php if ($totalDenda > 0): ?>
                <tfoot>
                    <tr class="table-light">
                        <td colspan="8" class="text-end fw-bold">Total Denda:</td>
                        <td class="text-end fw-bold text-danger"><?= formatRupiah($totalDenda) ?></td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
