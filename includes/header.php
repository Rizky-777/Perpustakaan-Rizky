<?php
/**
 * File        : header.php
 * Deskripsi   : Header HTML global aplikasi (navbar + sidebar wrapper)
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

// $pageTitle harus di-set sebelum include header
$pageTitle = $pageTitle ?? 'Perpustakaan Cakrawala';
$user = getUserLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Peminjaman Buku Perpustakaan Daerah Cakrawala">
    <title><?= htmlspecialchars($pageTitle) ?> — Perpustakaan Cakrawala</title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- DataTables Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/custom.css">
</head>
<body>

<!-- Navbar Top -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow" id="mainNavbar">
    <div class="container-fluid">
        <button class="btn btn-link text-white me-2 d-lg-none" id="sidebarToggle" type="button">
            <i class="bi bi-list fs-5"></i>
        </button>
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= BASE_URL ?>/pages/dashboard/index.php">
            <i class="bi bi-book-half"></i>
            <span class="d-none d-sm-inline">Perpustakaan Cakrawala</span>
        </a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="text-white-50 d-none d-md-inline small">
                <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($user['nama']) ?>
            </span>
            <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-light btn-sm" id="btnLogout">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
        </div>
    </div>
</nav>

<!-- Wrapper -->
<div class="d-flex" id="appWrapper">

    <!-- Sidebar -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- Main Content -->
    <div id="mainContent" class="flex-grow-1">
        <div class="container-fluid py-4 px-3 px-md-4">
