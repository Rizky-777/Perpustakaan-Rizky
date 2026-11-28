<?php
/**
 * File        : logout.php
 * Deskripsi   : Proses logout — hapus session dan redirect ke login
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

define('BASE_URL', '/Perpustakaan-Rizky');

require_once __DIR__ . '/includes/auth.php';

doLogout();

header('Location: ' . BASE_URL . '/login.php');
exit;
