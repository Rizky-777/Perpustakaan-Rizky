<?php
/**
 * File        : lampiran-debug-fixed.php
 * Deskripsi   : File debug yang telah diperbaiki dari Lampiran 1 Soal UJK
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

// MENSIMULASIKAN KONEKSI DATABASE UNTUK KEPERLUAN DEBUG
$pdo = new PDO('mysql:host=localhost;port=3306;dbname=db_perpustakaan;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// 1. INPUT DARI GET (Mencegah XSS dan Error Undefined Index)
$tglKembaliInput = $_GET['tgl_kembali'] ?? date('Y-m-d');
// Sanitasi input agar aman jika ditampilkan ke HTML
$tglKembaliAman  = htmlspecialchars($tglKembaliInput, ENT_QUOTES, 'UTF-8');

// 2. QUERY KE DATABASE DENGAN PREPARED STATEMENT (Mencegah SQL Injection)
$kodeBuku = $_GET['kode'] ?? 'BK001';

// SALAH: $query = "SELECT * FROM buku WHERE kode_buku = '$kodeBuku'"; (Rentan SQL Injection)
// BENAR: Menggunakan prepared statement
$stmt = $pdo->prepare("SELECT * FROM buku WHERE kode_buku = :kode LIMIT 1");
$stmt->execute([':kode' => $kodeBuku]);
$buku = $stmt->fetch();

if (!$buku) {
    die("Error: Buku dengan kode " . htmlspecialchars($kodeBuku) . " tidak ditemukan.");
}

// 3. FUNGSI HITUNG DENDA (Memperbaiki logika perhitungan denda)
/**
 * Menghitung denda keterlambatan Rp1.000 per hari.
 *
 * @param string $jatuhTempo Format Y-m-d
 * @param string $kembali    Format Y-m-d
 * @return int Total denda
 */
function hitungDendaFixed($jatuhTempo, $kembali) {
    $jt = new DateTime($jatuhTempo);
    $kb = new DateTime($kembali);

    // Jika kembali lebih awal atau tepat waktu, denda 0
    if ($kb <= $jt) {
        return 0;
    }

    $selisih = $jt->diff($kb);
    $hariTelat = $selisih->days;

    return $hariTelat * 1000;
}

// 4. CONTOH PENGGUNAAN ARRAY SESUAI REQUIREMENT STRUKTUR DATA
// Mengurutkan peminjaman menggunakan array (bukan hanya ORDER BY SQL)
$peminjaman = [
    ['id' => 1, 'jatuh_tempo' => '2026-08-20', 'nama' => 'Budi'],
    ['id' => 2, 'jatuh_tempo' => '2026-08-15', 'nama' => 'Andi'],
    ['id' => 3, 'jatuh_tempo' => '2026-08-25', 'nama' => 'Citra'],
];

// Menggunakan usort untuk mengurutkan array berdasarkan jatuh tempo secara ascending
usort($peminjaman, function($a, $b) {
    return strcmp($a['jatuh_tempo'], $b['jatuh_tempo']);
});

// 5. PENANGANAN STOK BUKU
// Pastikan stok tidak negatif saat peminjaman
$jumlahPinjam = 1;
if ($buku['stok'] >= $jumlahPinjam) {
    $stokBaru = $buku['stok'] - $jumlahPinjam;
    // Logika simpan peminjaman & update stok disini...
    $pesanStok = "Buku tersedia. Stok sisa: " . $stokBaru;
} else {
    $pesanStok = "Gagal meminjam. Stok buku habis (0).";
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Debugging</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .box { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>

    <h1>Laporan Perbaikan Code (Debugging)</h1>

    <div class="box">
        <h3>1. XSS Prevention & Undefined Index Check</h3>
        <p>Tanggal Kembali Input: <strong><?= $tglKembaliAman ?></strong></p>
    </div>

    <div class="box">
        <h3>2. SQL Injection Prevention & Validasi Data</h3>
        <p>Buku Ditemukan: <strong><?= htmlspecialchars($buku['judul']) ?></strong> (Stok: <?= (int)$buku['stok'] ?>)</p>
        <p class="<?= $buku['stok'] >= 1 ? 'success' : 'error' ?>"><?= $pesanStok ?></p>
    </div>

    <div class="box">
        <h3>3. Perbaikan Logika Denda</h3>
        <?php
        $tglJatuhTempo = '2026-08-10';
        $tglKembaliTest = '2026-08-15';
        $denda = hitungDendaFixed($tglJatuhTempo, $tglKembaliTest);
        ?>
        <p>Jatuh Tempo: <?= $tglJatuhTempo ?></p>
        <p>Dikembalikan: <?= $tglKembaliTest ?></p>
        <p>Denda: <strong>Rp <?= number_format($denda, 0, ',', '.') ?></strong> (Terlambat 5 Hari)</p>
    </div>

    <div class="box">
        <h3>4. Pengurutan Array</h3>
        <ul>
            <?php foreach ($peminjaman as $p): ?>
                <li><?= $p['jatuh_tempo'] ?> - <?= htmlspecialchars($p['nama']) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

</body>
</html>
