<?php
/**
 * File        : index.php
 * Deskripsi   : Entry point aplikasi — redirect ke dashboard atau login
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

define('BASE_URL', '/Perpustakaan-Rizky');

require_once __DIR__ . '/includes/auth.php';

startSession();

if (!empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/pages/dashboard/index.php');
} else {
    header('Location: ' . BASE_URL . '/login.php');
}
exit;
