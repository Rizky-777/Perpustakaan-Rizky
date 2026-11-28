<?php
/**
 * File        : pages/peminjaman/proses.php
 * Deskripsi   : Handler POST transaksi peminjaman buku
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

// Hanya terima metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/pages/peminjaman/index.php');
}

$idAnggota       = (int) ($_POST['id_anggota']          ?? 0);
$idBuku          = (int) ($_POST['id_buku']              ?? 0);
$tanggalPinjam   = trim($_POST['tanggal_pinjam']         ?? '');
$tanggalJatuhTempo = trim($_POST['tanggal_jatuh_tempo']  ?? '');

// Validasi server-side
$errors = [];

if ($idAnggota <= 0)          $errors[] = 'Anggota wajib dipilih.';
if ($idBuku    <= 0)          $errors[] = 'Buku wajib dipilih.';
if ($tanggalPinjam    === '') $errors[] = 'Tanggal pinjam wajib diisi.';
if ($tanggalJatuhTempo === '') $errors[] = 'Tanggal jatuh tempo wajib diisi.';

if (empty($errors)) {
    // Validasi tanggal: jatuh tempo harus >= tanggal pinjam
    if ($tanggalJatuhTempo < $tanggalPinjam) {
        $errors[] = 'Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam.';
    }
}

if (!empty($errors)) {
    setFlash('danger', implode(' ', $errors));
    redirect(BASE_URL . '/pages/peminjaman/index.php');
}

$user   = getUserLogin();
$result = prosesPinjam($pdo, [
    'id_anggota'          => $idAnggota,
    'id_buku'             => $idBuku,
    'tanggal_pinjam'      => $tanggalPinjam,
    'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
    'id_user'             => $user['id'],
]);

if ($result['sukses']) {
    setFlash('success', $result['pesan']);
} else {
    setFlash('danger', $result['pesan']);
}

redirect(BASE_URL . '/pages/peminjaman/index.php');
