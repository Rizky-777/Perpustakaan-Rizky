<?php
/**
 * File        : auth.php
 * Deskripsi   : Fungsi autentikasi dan session management
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

/**
 * Memulai session jika belum berjalan.
 */
function startSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Memeriksa apakah pengguna sudah login.
 * Jika belum, redirect ke halaman login.
 */
function cekLogin(): void
{
    startSession();
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

/**
 * Mendapatkan data user yang sedang login dari session.
 *
 * @return array
 */
function getUserLogin(): array
{
    startSession();
    return [
        'id'   => $_SESSION['user_id']   ?? 0,
        'nama' => $_SESSION['user_nama'] ?? '',
        'username' => $_SESSION['user_username'] ?? '',
    ];
}

/**
 * Melakukan proses logout dengan menghancurkan session.
 */
function doLogout(): void
{
    startSession();
    $_SESSION = [];
    session_destroy();
}
