<?php
/**
 * File        : pages/buku/hapus.php
 * Deskripsi   : Handler hapus data buku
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

$id   = (int) ($_GET['id'] ?? 0);
$buku = $id ? getBukuById($pdo, $id) : false;

if (!$buku) {
    setFlash('danger', 'Buku tidak ditemukan.');
    redirect(BASE_URL . '/pages/buku/index.php');
}

// Cek apakah buku masih dipinjam
$stmtCek = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE id_buku = :id AND status = 'Dipinjam'");
$stmtCek->execute([':id' => $id]);
$masihDipinjam = (int) $stmtCek->fetchColumn();

if ($masihDipinjam > 0) {
    setFlash('danger', 'Buku "' . htmlspecialchars($buku['judul']) . '" tidak dapat dihapus karena masih dipinjam.');
    redirect(BASE_URL . '/pages/buku/index.php');
}

$berhasil = hapusBuku($pdo, $id);

if ($berhasil) {
    setFlash('success', 'Buku "' . htmlspecialchars($buku['judul']) . '" berhasil dihapus.');
} else {
    setFlash('danger', 'Gagal menghapus buku. Silakan coba lagi.');
}

redirect(BASE_URL . '/pages/buku/index.php');
