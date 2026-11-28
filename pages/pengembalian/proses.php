<?php
/**
 * File        : pages/pengembalian/proses.php
 * Deskripsi   : Handler POST proses pengembalian buku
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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/pages/pengembalian/index.php');
}

$idPeminjaman  = (int) ($_POST['id_peminjaman']  ?? 0);
$tanggalKembali = trim($_POST['tanggal_kembali']  ?? '');

// Validasi server-side
if ($idPeminjaman <= 0 || $tanggalKembali === '') {
    setFlash('danger', 'Data pengembalian tidak valid.');
    redirect(BASE_URL . '/pages/pengembalian/index.php');
}

$result = prosesKembali($pdo, [
    'id_peminjaman'  => $idPeminjaman,
    'tanggal_kembali' => $tanggalKembali,
]);

if ($result['sukses']) {
    setFlash('success', $result['pesan']);
} else {
    setFlash('danger', $result['pesan']);
}

redirect(BASE_URL . '/pages/pengembalian/index.php');
