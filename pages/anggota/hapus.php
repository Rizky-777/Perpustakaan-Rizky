<?php
/**
 * File        : pages/anggota/hapus.php
 * Deskripsi   : Handler hapus data anggota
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

$id      = (int) ($_GET['id'] ?? 0);
$anggota = $id ? getAnggotaById($pdo, $id) : false;

if (!$anggota) {
    setFlash('danger', 'Anggota tidak ditemukan.');
    redirect(BASE_URL . '/pages/anggota/index.php');
}

// Cek apakah anggota masih memiliki peminjaman aktif
$stmtCek = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE id_anggota = :id AND status = 'Dipinjam'");
$stmtCek->execute([':id' => $id]);
$masihAktif = (int) $stmtCek->fetchColumn();

if ($masihAktif > 0) {
    setFlash('danger', 'Anggota "' . htmlspecialchars($anggota['nama']) . '" tidak dapat dihapus karena masih memiliki peminjaman aktif.');
    redirect(BASE_URL . '/pages/anggota/index.php');
}

$berhasil = hapusAnggota($pdo, $id);

if ($berhasil) {
    setFlash('success', 'Anggota "' . htmlspecialchars($anggota['nama']) . '" berhasil dihapus.');
} else {
    setFlash('danger', 'Gagal menghapus anggota. Silakan coba lagi.');
}

redirect(BASE_URL . '/pages/anggota/index.php');
