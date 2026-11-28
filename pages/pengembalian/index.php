<?php
/**
 * File        : pages/pengembalian/index.php
 * Deskripsi   : Halaman pengembalian buku — daftar transaksi aktif dan form kembali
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

$pageTitle = 'Pengembalian Buku';

// Ambil semua peminjaman aktif (belum dikembalikan)
$peminjamanAktif = getPeminjamanAktif($pdo);
$peminjamanAktif = urutkanPeminjaman($peminjamanAktif);

// Cek apakah ada detail yang sedang dibuka
$idDetail   = (int) ($_GET['id'] ?? 0);
$detailPinjam = null;
if ($idDetail > 0) {
    $detailPinjam = getPeminjamanById($pdo, $idDetail);
    // Pastikan transaksi masih Dipinjam
    if ($detailPinjam && $detailPinjam['status'] !== 'Dipinjam') {
        $detailPinjam = null;
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <h1><i class="bi bi-arrow-down-circle me-2 text-info"></i>Pengembalian Buku</h1>
</div>

<?= flashMessage() ?>

<div class="row g-4">

    <!-- Tabel Peminjaman Aktif -->
    <div class="col-lg-<?= $detailPinjam ? '7' : '12' ?>">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h2 class="h6 mb-0"><i class="bi bi-clock-history me-2 text-warning"></i>Buku Belum Dikembalikan</h2>
                <span class="badge bg-warning text-dark"><?= count($peminjamanAktif) ?> data</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover datatable mb-0" id="tablePengembalian">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Denda</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($peminjamanAktif)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-check2-all fs-4 d-block mb-1 text-success"></i>Semua buku sudah dikembalikan
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($peminjamanAktif as $row): ?>
                            <?php $status = getStatusPinjam($row['tanggal_jatuh_tempo'], $row['status']); ?>
                            <?php $estimasiDenda = hitungDenda($row['tanggal_jatuh_tempo'], date('Y-m-d')); ?>
                            <tr class="<?= $status === 'Terlambat' ? 'table-danger' : '' ?>">
                                <td><code><?= htmlspecialchars($row['kode_pinjam']) ?></code></td>
                                <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                                <td><?= htmlspecialchars($row['judul_buku']) ?></td>
                                <td><?= htmlspecialchars($row['tanggal_pinjam']) ?></td>
                                <td><?= htmlspecialchars($row['tanggal_jatuh_tempo']) ?></td>
                                <td><?= badgeStatus($status) ?></td>
                                <td class="<?= $estimasiDenda > 0 ? 'text-danger fw-bold' : 'text-success' ?>">
                                    <?= formatRupiah($estimasiDenda) ?>
                                </td>
                                <td class="text-center">
                                    <a href="?id=<?= (int)$row['id'] ?>"
                                       class="btn btn-info btn-action text-white"
                                       title="Proses pengembalian"
                                       id="btnKembali<?= (int)$row['id'] ?>">
                                        <i class="bi bi-arrow-down-circle me-1"></i>Kembalikan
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
    </div>

    <!-- Panel Detail & Form Kembalikan -->
    <?php if ($detailPinjam): ?>
    <div class="col-lg-5">
        <div class="card border-info">
            <div class="card-header bg-info text-white py-3">
                <h2 class="h6 mb-0"><i class="bi bi-arrow-down-circle me-2"></i>Form Pengembalian</h2>
            </div>
            <div class="card-body">
                <!-- Info Transaksi -->
                <table class="table table-sm table-borderless mb-3">
                    <tr>
                        <td class="text-muted fw-semibold" style="width:120px">Kode Pinjam</td>
                        <td><code><?= htmlspecialchars($detailPinjam['kode_pinjam']) ?></code></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Anggota</td>
                        <td><?= htmlspecialchars($detailPinjam['nama_anggota']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Buku</td>
                        <td><?= htmlspecialchars($detailPinjam['judul_buku']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Tgl Pinjam</td>
                        <td><?= htmlspecialchars($detailPinjam['tanggal_pinjam']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Jatuh Tempo</td>
                        <td class="<?= getStatusPinjam($detailPinjam['tanggal_jatuh_tempo'], 'Dipinjam') === 'Terlambat' ? 'text-danger fw-bold' : '' ?>">
                            <?= htmlspecialchars($detailPinjam['tanggal_jatuh_tempo']) ?>
                        </td>
                    </tr>
                </table>

                <hr>

                <form method="POST" action="<?= BASE_URL ?>/pages/pengembalian/proses.php" id="formKembali">
                    <input type="hidden" name="id_peminjaman" value="<?= (int)$detailPinjam['id'] ?>">
                    <!-- Hidden field untuk preview denda JS -->
                    <input type="hidden" id="jatuhTempoHidden" value="<?= htmlspecialchars($detailPinjam['tanggal_jatuh_tempo']) ?>">

                    <div class="mb-3">
                        <label for="tanggalKembali" class="form-label fw-semibold">
                            Tanggal Kembali <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="tanggalKembali" name="tanggal_kembali"
                               value="<?= date('Y-m-d') ?>"
                               min="<?= htmlspecialchars($detailPinjam['tanggal_pinjam']) ?>"
                               required>
                    </div>

                    <!-- Preview Denda -->
                    <div class="alert alert-light border mb-3 py-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fw-semibold text-muted small">Estimasi Denda:</span>
                            <span id="previewDenda" class="fw-semibold">Rp 0</span>
                        </div>
                        <small class="text-muted">Denda: Rp 1.000 / hari keterlambatan</small>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="<?= BASE_URL ?>/pages/pengembalian/index.php"
                           class="btn btn-outline-secondary flex-fill">Batal</a>
                        <button type="submit" class="btn btn-info text-white flex-fill" id="btnProsesPengembalian">
                            <i class="bi bi-check-circle me-1"></i>Konfirmasi Kembali
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
