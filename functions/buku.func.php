<?php
/**
 * File        : buku.func.php
 * Deskripsi   : Fungsi CRUD dan pencarian untuk data buku
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

/**
 * Mengambil semua data buku dari database.
 *
 * @param PDO $pdo
 * @return array Array multidimensi data buku
 */
function tampilBuku(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT * FROM buku ORDER BY kode_buku ASC');
    return $stmt->fetchAll();
}

/**
 * Mengambil satu buku berdasarkan ID.
 *
 * @param PDO $pdo
 * @param int $id
 * @return array|false Array asosiatif data buku, atau false jika tidak ditemukan
 */
function getBukuById(PDO $pdo, int $id)
{
    $stmt = $pdo->prepare('SELECT * FROM buku WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

/**
 * Menambahkan data buku baru ke database.
 *
 * @param PDO   $pdo
 * @param array $data Berisi: kode_buku, judul, pengarang, penerbit, tahun, kategori, stok
 * @return bool
 */
function tambahBuku(PDO $pdo, array $data): bool
{
    $sql = 'INSERT INTO buku (kode_buku, judul, pengarang, penerbit, tahun, kategori, stok)
            VALUES (:kode_buku, :judul, :pengarang, :penerbit, :tahun, :kategori, :stok)';

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':kode_buku'  => $data['kode_buku'],
        ':judul'      => $data['judul'],
        ':pengarang'  => $data['pengarang'],
        ':penerbit'   => $data['penerbit'],
        ':tahun'      => $data['tahun'],
        ':kategori'   => $data['kategori'],
        ':stok'       => $data['stok'],
    ]);
}

/**
 * Mengubah data buku yang sudah ada di database.
 *
 * @param PDO   $pdo
 * @param array $data Berisi: id, kode_buku, judul, pengarang, penerbit, tahun, kategori, stok
 * @return bool
 */
function ubahBuku(PDO $pdo, array $data): bool
{
    $sql = 'UPDATE buku
            SET kode_buku = :kode_buku,
                judul      = :judul,
                pengarang  = :pengarang,
                penerbit   = :penerbit,
                tahun      = :tahun,
                kategori   = :kategori,
                stok       = :stok
            WHERE id = :id';

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':id'         => $data['id'],
        ':kode_buku'  => $data['kode_buku'],
        ':judul'      => $data['judul'],
        ':pengarang'  => $data['pengarang'],
        ':penerbit'   => $data['penerbit'],
        ':tahun'      => $data['tahun'],
        ':kategori'   => $data['kategori'],
        ':stok'       => $data['stok'],
    ]);
}

/**
 * Menghapus data buku dari database berdasarkan ID.
 *
 * @param PDO $pdo
 * @param int $id
 * @return bool
 */
function hapusBuku(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM buku WHERE id = :id');
    return $stmt->execute([':id' => $id]);
}

/**
 * Mencari buku berdasarkan judul menggunakan perulangan pada array.
 *
 * Fungsi ini mengimplementasikan pencarian di sisi aplikasi (bukan hanya query),
 * sesuai requirement UJK struktur data array.
 *
 * @param array  $arrBuku Array multidimensi data buku
 * @param string $judul   Kata kunci judul yang dicari
 * @return array Buku yang cocok
 */
function cariBuku(array $arrBuku, string $judul): array
{
    $hasil   = [];
    $keyword = mb_strtolower(trim($judul));

    foreach ($arrBuku as $buku) {
        // Pencarian case-insensitive menggunakan strpos pada array
        if (strpos(mb_strtolower($buku['judul']), $keyword) !== false) {
            $hasil[] = $buku;
        }
    }

    return $hasil;
}

/**
 * Mengecek apakah kode buku sudah digunakan (untuk validasi unik).
 *
 * @param PDO    $pdo
 * @param string $kodeBuku
 * @param int    $excludeId ID buku yang dikecualikan (untuk edit)
 * @return bool true jika kode sudah ada
 */
function kodeBukuSudahAda(PDO $pdo, string $kodeBuku, int $excludeId = 0): bool
{
    $sql  = 'SELECT COUNT(*) FROM buku WHERE kode_buku = :kode AND id != :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':kode' => $kodeBuku, ':id' => $excludeId]);
    return (int) $stmt->fetchColumn() > 0;
}
