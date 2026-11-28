<?php
/**
 * File        : pinjam.func.php
 * Deskripsi   : Fungsi transaksi peminjaman dan pengembalian buku
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

/**
 * Memproses transaksi peminjaman buku.
 *
 * Langkah:
 * 1. Cek stok buku
 * 2. Jika stok > 0, simpan transaksi
 * 3. Kurangi stok buku sebanyak 1
 *
 * @param PDO   $pdo
 * @param array $data Berisi: id_anggota, id_buku, tanggal_pinjam, tanggal_jatuh_tempo, id_user
 * @return array ['sukses' => bool, 'pesan' => string]
 */
function prosesPinjam(PDO $pdo, array $data): array
{
    // Ambil stok buku saat ini
    $stmtBuku = $pdo->prepare('SELECT stok, judul FROM buku WHERE id = :id FOR UPDATE');
    $pdo->beginTransaction();

    try {
        $stmtBuku = $pdo->prepare('SELECT stok, judul FROM buku WHERE id = :id');
        $stmtBuku->execute([':id' => $data['id_buku']]);
        $buku = $stmtBuku->fetch();

        if (!$buku) {
            $pdo->rollBack();
            return ['sukses' => false, 'pesan' => 'Buku tidak ditemukan.'];
        }

        if ((int) $buku['stok'] <= 0) {
            $pdo->rollBack();
            return [
                'sukses' => false,
                'pesan'  => 'Stok buku "' . htmlspecialchars($buku['judul']) . '" habis. Peminjaman tidak dapat dilakukan.'
            ];
        }

        // Generate kode peminjaman unik
        $kodePinjam = generateKodePinjam();

        // Simpan transaksi peminjaman
        $sqlPinjam = 'INSERT INTO peminjaman
                        (kode_pinjam, id_anggota, id_buku, tanggal_pinjam, tanggal_jatuh_tempo, status, id_user)
                      VALUES
                        (:kode_pinjam, :id_anggota, :id_buku, :tanggal_pinjam, :tanggal_jatuh_tempo, :status, :id_user)';

        $stmtPinjam = $pdo->prepare($sqlPinjam);
        $stmtPinjam->execute([
            ':kode_pinjam'         => $kodePinjam,
            ':id_anggota'          => $data['id_anggota'],
            ':id_buku'             => $data['id_buku'],
            ':tanggal_pinjam'      => $data['tanggal_pinjam'],
            ':tanggal_jatuh_tempo' => $data['tanggal_jatuh_tempo'],
            ':status'              => 'Dipinjam',
            ':id_user'             => $data['id_user'],
        ]);

        // Kurangi stok buku sebanyak 1
        $stmtStok = $pdo->prepare('UPDATE buku SET stok = stok - 1 WHERE id = :id');
        $stmtStok->execute([':id' => $data['id_buku']]);

        $pdo->commit();

        return [
            'sukses'      => true,
            'pesan'       => 'Peminjaman berhasil disimpan dengan kode ' . $kodePinjam . '.',
            'kode_pinjam' => $kodePinjam,
        ];

    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log('prosesPinjam error: ' . $e->getMessage());
        return ['sukses' => false, 'pesan' => 'Terjadi kesalahan. Silakan coba lagi.'];
    }
}

/**
 * Memproses pengembalian buku.
 *
 * Langkah:
 * 1. Ambil data transaksi
 * 2. Hitung denda berdasarkan tanggal jatuh tempo
 * 3. Update status menjadi 'Kembali'
 * 4. Simpan tanggal kembali dan denda
 * 5. Tambah stok buku sebanyak 1
 *
 * @param PDO   $pdo
 * @param array $data Berisi: id_peminjaman, tanggal_kembali
 * @return array ['sukses' => bool, 'pesan' => string, 'denda' => int]
 */
function prosesKembali(PDO $pdo, array $data): array
{
    $pdo->beginTransaction();

    try {
        // Ambil data transaksi
        $stmtPinjam = $pdo->prepare(
            'SELECT p.*, b.judul as judul_buku
             FROM peminjaman p
             JOIN buku b ON p.id_buku = b.id
             WHERE p.id = :id AND p.status = :status'
        );
        $stmtPinjam->execute([
            ':id'     => $data['id_peminjaman'],
            ':status' => 'Dipinjam',
        ]);
        $transaksi = $stmtPinjam->fetch();

        if (!$transaksi) {
            $pdo->rollBack();
            return ['sukses' => false, 'pesan' => 'Transaksi tidak ditemukan atau sudah dikembalikan.', 'denda' => 0];
        }

        // Hitung denda
        $denda = hitungDenda($transaksi['tanggal_jatuh_tempo'], $data['tanggal_kembali']);

        // Update transaksi: status Kembali, isi tanggal_kembali dan denda
        $stmtUpdate = $pdo->prepare(
            'UPDATE peminjaman
             SET status          = :status,
                 tanggal_kembali = :tanggal_kembali,
                 denda           = :denda
             WHERE id = :id'
        );
        $stmtUpdate->execute([
            ':status'          => 'Kembali',
            ':tanggal_kembali' => $data['tanggal_kembali'],
            ':denda'           => $denda,
            ':id'              => $data['id_peminjaman'],
        ]);

        // Tambah stok buku sebanyak 1
        $stmtStok = $pdo->prepare('UPDATE buku SET stok = stok + 1 WHERE id = :id');
        $stmtStok->execute([':id' => $transaksi['id_buku']]);

        $pdo->commit();

        return [
            'sukses' => true,
            'pesan'  => 'Pengembalian berhasil. ' . ($denda > 0 ? 'Denda: ' . formatRupiah($denda) . '.' : 'Tidak ada denda.'),
            'denda'  => $denda,
        ];

    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log('prosesKembali error: ' . $e->getMessage());
        return ['sukses' => false, 'pesan' => 'Terjadi kesalahan. Silakan coba lagi.', 'denda' => 0];
    }
}

/**
 * Mengambil semua transaksi peminjaman yang belum dikembalikan.
 *
 * @param PDO $pdo
 * @return array Array multidimensi data peminjaman aktif
 */
function getPeminjamanAktif(PDO $pdo): array
{
    $sql = 'SELECT p.*, a.nama as nama_anggota, a.kode_anggota, b.judul as judul_buku, b.kode_buku
            FROM peminjaman p
            JOIN anggota a ON p.id_anggota = a.id
            JOIN buku b    ON p.id_buku    = b.id
            WHERE p.status = :status
            ORDER BY p.tanggal_jatuh_tempo ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':status' => 'Dipinjam']);
    return $stmt->fetchAll();
}

/**
 * Mengambil semua data peminjaman (untuk laporan).
 *
 * @param PDO         $pdo
 * @param string|null $status Filter status (opsional)
 * @param string|null $dari   Tanggal awal (opsional)
 * @param string|null $sampai Tanggal akhir (opsional)
 * @return array
 */
function getAllPeminjaman(PDO $pdo, ?string $status = null, ?string $dari = null, ?string $sampai = null): array
{
    $params = [];
    $where  = [];

    if ($status && $status !== 'semua') {
        $where[]           = 'p.status = :status';
        $params[':status'] = $status;
    }

    if ($dari) {
        $where[]         = 'p.tanggal_pinjam >= :dari';
        $params[':dari'] = $dari;
    }

    if ($sampai) {
        $where[]           = 'p.tanggal_pinjam <= :sampai';
        $params[':sampai'] = $sampai;
    }

    $kondisi = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $sql = "SELECT p.*, a.nama as nama_anggota, a.kode_anggota,
                   b.judul as judul_buku, b.kode_buku
            FROM peminjaman p
            JOIN anggota a ON p.id_anggota = a.id
            JOIN buku b    ON p.id_buku    = b.id
            {$kondisi}
            ORDER BY p.tanggal_pinjam DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Mengurutkan data peminjaman berdasarkan tanggal jatuh tempo secara ascending.
 *
 * Menggunakan usort dengan fungsi perbandingan, sesuai requirement UJK
 * pengurutan data menggunakan struktur data array.
 *
 * @param array $arrPeminjaman Array multidimensi data peminjaman
 * @return array Terurut ascending berdasarkan tanggal_jatuh_tempo
 */
function urutkanPeminjaman(array $arrPeminjaman): array
{
    usort($arrPeminjaman, function (array $a, array $b): int {
        return strcmp($a['tanggal_jatuh_tempo'], $b['tanggal_jatuh_tempo']);
    });

    return $arrPeminjaman;
}

/**
 * Mengambil satu transaksi peminjaman berdasarkan ID.
 *
 * @param PDO $pdo
 * @param int $id
 * @return array|false
 */
function getPeminjamanById(PDO $pdo, int $id)
{
    $sql = 'SELECT p.*, a.nama as nama_anggota, a.kode_anggota,
                   b.judul as judul_buku, b.kode_buku
            FROM peminjaman p
            JOIN anggota a ON p.id_anggota = a.id
            JOIN buku b    ON p.id_buku    = b.id
            WHERE p.id = :id LIMIT 1';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}
