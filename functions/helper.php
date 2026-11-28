<?php
/**
 * File        : helper.php
 * Deskripsi   : Fungsi-fungsi pembantu umum aplikasi
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

/**
 * Menghitung denda keterlambatan pengembalian buku.
 *
 * Aturan: Rp1.000 per hari keterlambatan.
 * Jika dikembalikan tepat waktu atau lebih cepat, denda = 0.
 *
 * @param string $tanggalJatuhTempo   Format YYYY-MM-DD
 * @param string $tanggalDikembalikan Format YYYY-MM-DD
 * @return int Nominal denda dalam rupiah
 */
function hitungDenda(string $tanggalJatuhTempo, string $tanggalDikembalikan): int
{
    // Mengubah string tanggal (misal '2026-08-10') menjadi objek DateTime agar mudah dihitung selisihnya
    $jatuhTempo   = new DateTime($tanggalJatuhTempo);
    $dikembalikan = new DateTime($tanggalDikembalikan);

    // Mengecek apakah buku dikembalikan tepat waktu atau lebih cepat
    if ($dikembalikan <= $jatuhTempo) {
        // Jika ya, maka tidak ada denda (denda = 0)
        return 0;
    }

    // Menghitung selisih (difference) antara tanggal jatuh tempo dan tanggal pengembalian
    $selisih = $jatuhTempo->diff($dikembalikan);
    
    // Mengambil jumlah hari keterlambatan dari objek selisih
    $hariTelat = (int) $selisih->days;

    // Menghitung total denda (jumlah hari terlambat dikali Rp 1.000)
    return $hariTelat * 1000;
}

/**
 * Memformat angka menjadi format mata uang Rupiah.
 *
 * @param int $angka
 * @return string Contoh: Rp 1.000
 */
function formatRupiah(int $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Menentukan status peminjaman berdasarkan kondisi.
 *
 * Status yang mungkin:
 * - 'Kembali'   : buku sudah dikembalikan
 * - 'Terlambat' : buku belum dikembalikan, melewati tanggal jatuh tempo
 * - 'Dipinjam'  : buku belum dikembalikan, belum melewati jatuh tempo
 *
 * @param string      $tanggalJatuhTempo Format YYYY-MM-DD
 * @param string      $statusDb          Status dari database ('Dipinjam' atau 'Kembali')
 * @param string|null $tanggalKembali    Tanggal kembali jika sudah dikembalikan
 * @return string
 */
function getStatusPinjam(string $tanggalJatuhTempo, string $statusDb, ?string $tanggalKembali = null): string
{
    if ($statusDb === 'Kembali') {
        return 'Kembali';
    }

    $sekarang  = new DateTime();
    $jatuhTempo = new DateTime($tanggalJatuhTempo);

    // Set jam ke 23:59:59 agar hari yang sama tidak dianggap terlambat
    $jatuhTempo->setTime(23, 59, 59);

    if ($sekarang > $jatuhTempo) {
        return 'Terlambat';
    }

    return 'Dipinjam';
}

/**
 * Mengembalikan badge Bootstrap HTML berdasarkan status peminjaman.
 *
 * @param string $status
 * @return string HTML badge
 */
function badgeStatus(string $status): string
{
    $map = [
        'Kembali'   => 'success',
        'Dipinjam'  => 'primary',
        'Terlambat' => 'danger',
    ];

    $class = $map[$status] ?? 'secondary';
    $icon  = [
        'Kembali'   => 'check-circle',
        'Dipinjam'  => 'clock',
        'Terlambat' => 'exclamation-triangle',
    ][$status] ?? 'question-circle';

    return sprintf(
        '<span class="badge bg-%s"><i class="bi bi-%s me-1"></i>%s</span>',
        $class,
        $icon,
        htmlspecialchars($status)
    );
}

/**
 * Menampilkan pesan flash dari session lalu menghapusnya.
 *
 * @return string HTML alert atau string kosong
 */
function flashMessage(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['flash'])) {
        return '';
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    $type = htmlspecialchars($flash['type'] ?? 'info');
    $msg  = htmlspecialchars($flash['msg']  ?? '');

    $icons = [
        'success' => 'check-circle-fill',
        'danger'  => 'x-circle-fill',
        'warning' => 'exclamation-triangle-fill',
        'info'    => 'info-circle-fill',
    ];
    $icon = $icons[$flash['type']] ?? 'info-circle-fill';

    return <<<HTML
<div class="alert alert-{$type} alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
    <i class="bi bi-{$icon}"></i>
    <span>{$msg}</span>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
HTML;
}

/**
 * Menyimpan pesan flash ke session.
 *
 * @param string $type  'success' | 'danger' | 'warning' | 'info'
 * @param string $msg
 */
function setFlash(string $type, string $msg): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

/**
 * Redirect ke URL tertentu.
 *
 * @param string $url
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Membersihkan dan memvalidasi string input.
 *
 * @param string $input
 * @return string
 */
function bersihkan(string $input): string
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate kode unik untuk peminjaman.
 * Format: PJM-YYYYMMDD-XXXX (4 digit random)
 *
 * @return string
 */
function generateKodePinjam(): string
{
    return 'PJM-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
}
