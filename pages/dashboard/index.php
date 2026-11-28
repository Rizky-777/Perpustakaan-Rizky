<?php
/**
 * File        : pages/dashboard/index.php
 * Deskripsi   : Halaman dashboard ringkasan statistik perpustakaan
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

define('BASE_URL', '/Perpustakaan-Rizky');

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../functions/helper.php';

cekLogin();

$pageTitle = 'Dashboard';

// --- Statistik ---
$totalBuku    = (int) $pdo->query('SELECT COUNT(*) FROM buku')->fetchColumn();
$totalAnggota = (int) $pdo->query('SELECT COUNT(*) FROM anggota')->fetchColumn();
$totalDipinjam = (int) $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'Dipinjam'")->fetchColumn();

// Hitung terlambat: status Dipinjam dan tanggal jatuh tempo < hari ini
$totalTerlambat = (int) $pdo->query(
    "SELECT COUNT(*) FROM peminjaman WHERE status = 'Dipinjam' AND tanggal_jatuh_tempo < CURDATE()"
)->fetchColumn();

// --- Peminjaman terbaru (5 data) ---
$stmtTerbaru = $pdo->query(
    "SELECT p.kode_pinjam, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.status,
            a.nama as nama_anggota, b.judul as judul_buku
     FROM peminjaman p
     JOIN anggota a ON p.id_anggota = a.id
     JOIN buku b    ON p.id_buku    = b.id
     ORDER BY p.created_at DESC
     LIMIT 5"
);
$peminjamanTerbaru = $stmtTerbaru->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h1>
    <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i><?= date('l, d F Y') ?></span>
</div>

<?= flashMessage() ?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <!-- Total Buku -->
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white bg-primary h-100 p-3">
            <i class="bi bi-journals stat-icon"></i>
            <div class="stat-value"><?= $totalBuku ?></div>
            <p class="stat-label">Total Buku</p>
        </div>
    </div>
    <!-- Total Anggota -->
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white bg-success h-100 p-3">
            <i class="bi bi-people stat-icon"></i>
            <div class="stat-value"><?= $totalAnggota ?></div>
            <p class="stat-label">Total Anggota</p>
        </div>
    </div>
    <!-- Buku Dipinjam -->
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white bg-warning h-100 p-3">
            <i class="bi bi-arrow-up-circle stat-icon"></i>
            <div class="stat-value"><?= $totalDipinjam ?></div>
            <p class="stat-label">Sedang Dipinjam</p>
        </div>
    </div>
    <!-- Terlambat -->
    <div class="col-6 col-lg-3">
        <div class="card stat-card text-white bg-danger h-100 p-3">
            <i class="bi bi-exclamation-triangle stat-icon"></i>
            <div class="stat-value"><?= $totalTerlambat ?></div>
            <p class="stat-label">Terlambat</p>
        </div>
    </div>
</div>

<!-- Peminjaman Terbaru -->
<div class="card">
    <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
        <h2 class="h6 fw-semibold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Terbaru</h2>
        <a href="<?= BASE_URL ?>/pages/peminjaman/index.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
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
                    <?php if (empty($peminjamanTerbaru)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>Belum ada transaksi
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($peminjamanTerbaru as $row): ?>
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

<?php include __DIR__ . '/../../includes/footer.php'; ?>
