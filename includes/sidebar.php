<?php
/**
 * File        : sidebar.php
 * Deskripsi   : Sidebar navigasi aplikasi
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

// Tentukan halaman aktif berdasarkan URL
$currentPage = $_SERVER['REQUEST_URI'];

/**
 * Mengembalikan class 'active' jika path cocok dengan halaman saat ini.
 *
 * @param string $path
 * @return string
 */
function isActive(string $path): string
{
    global $currentPage;
    return (strpos($currentPage, $path) !== false) ? 'active' : '';
}
?>

<nav id="sidebar" class="sidebar bg-dark text-white">
    <div class="sidebar-inner">
        <div class="sidebar-header d-flex align-items-center px-3 py-3">
            <i class="bi bi-book-half text-primary fs-4 me-2"></i>
            <div>
                <div class="fw-bold text-white small">Menu Utama</div>
            </div>
        </div>

        <ul class="nav flex-column px-2 pb-3">
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/pages/dashboard/index.php"
                   class="nav-link sidebar-link <?= isActive('/dashboard/') ?>"
                   id="menuDashboard">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
            </li>

            <!-- Data Buku -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/pages/buku/index.php"
                   class="nav-link sidebar-link <?= isActive('/buku/') ?>"
                   id="menuBuku">
                    <i class="bi bi-journals me-2"></i>Data Buku
                </a>
            </li>

            <!-- Data Anggota -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/pages/anggota/index.php"
                   class="nav-link sidebar-link <?= isActive('/anggota/') ?>"
                   id="menuAnggota">
                    <i class="bi bi-people me-2"></i>Data Anggota
                </a>
            </li>

            <li class="sidebar-divider my-2"><hr class="text-secondary"></li>
            <li class="nav-item px-2 mb-1">
                <small class="text-secondary text-uppercase fw-semibold" style="font-size:0.7rem">Transaksi</small>
            </li>

            <!-- Peminjaman -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/pages/peminjaman/index.php"
                   class="nav-link sidebar-link <?= isActive('/peminjaman/') ?>"
                   id="menuPeminjaman">
                    <i class="bi bi-arrow-up-circle me-2"></i>Peminjaman
                </a>
            </li>

            <!-- Pengembalian -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/pages/pengembalian/index.php"
                   class="nav-link sidebar-link <?= isActive('/pengembalian/') ?>"
                   id="menuPengembalian">
                    <i class="bi bi-arrow-down-circle me-2"></i>Pengembalian
                </a>
            </li>

            <li class="sidebar-divider my-2"><hr class="text-secondary"></li>
            <li class="nav-item px-2 mb-1">
                <small class="text-secondary text-uppercase fw-semibold" style="font-size:0.7rem">Laporan</small>
            </li>

            <!-- Laporan -->
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/pages/laporan/index.php"
                   class="nav-link sidebar-link <?= isActive('/laporan/') ?>"
                   id="menuLaporan">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan
                </a>
            </li>
        </ul>

        <div class="sidebar-footer px-3 py-2 border-top border-secondary mt-auto">
            <small class="text-secondary">v1.0 &copy; 2026</small>
        </div>
    </div>
</nav>

<!-- Sidebar Overlay (Mobile) -->
<div id="sidebarOverlay" class="sidebar-overlay d-none"></div>
