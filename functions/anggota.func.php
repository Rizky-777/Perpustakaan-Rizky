<?php
/**
 * File        : anggota.func.php
 * Deskripsi   : Fungsi CRUD untuk data anggota perpustakaan
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

/**
 * Mengambil semua data anggota dari database.
 *
 * @param PDO $pdo
 * @return array Array multidimensi data anggota
 */
function tampilAnggota(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT * FROM anggota ORDER BY kode_anggota ASC');
    return $stmt->fetchAll();
}

/**
 * Mengambil satu anggota berdasarkan ID.
 *
 * @param PDO $pdo
 * @param int $id
 * @return array|false
 */
function getAnggotaById(PDO $pdo, int $id)
{
    $stmt = $pdo->prepare('SELECT * FROM anggota WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

/**
 * Menambahkan data anggota baru ke database.
 *
 * @param PDO   $pdo
 * @param array $data Berisi: kode_anggota, nama, jenis_kelamin, alamat, telepon, email
 * @return bool
 */
function tambahAnggota(PDO $pdo, array $data): bool
{
    $sql = 'INSERT INTO anggota (kode_anggota, nama, jenis_kelamin, alamat, telepon, email)
            VALUES (:kode_anggota, :nama, :jenis_kelamin, :alamat, :telepon, :email)';

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':kode_anggota'  => $data['kode_anggota'],
        ':nama'          => $data['nama'],
        ':jenis_kelamin' => $data['jenis_kelamin'],
        ':alamat'        => $data['alamat'],
        ':telepon'       => $data['telepon'],
        ':email'         => $data['email'],
    ]);
}

/**
 * Mengubah data anggota yang sudah ada.
 *
 * @param PDO   $pdo
 * @param array $data Berisi: id, kode_anggota, nama, jenis_kelamin, alamat, telepon, email
 * @return bool
 */
function ubahAnggota(PDO $pdo, array $data): bool
{
    $sql = 'UPDATE anggota
            SET kode_anggota  = :kode_anggota,
                nama           = :nama,
                jenis_kelamin  = :jenis_kelamin,
                alamat         = :alamat,
                telepon        = :telepon,
                email          = :email
            WHERE id = :id';

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':id'            => $data['id'],
        ':kode_anggota'  => $data['kode_anggota'],
        ':nama'          => $data['nama'],
        ':jenis_kelamin' => $data['jenis_kelamin'],
        ':alamat'        => $data['alamat'],
        ':telepon'       => $data['telepon'],
        ':email'         => $data['email'],
    ]);
}

/**
 * Menghapus data anggota berdasarkan ID.
 *
 * @param PDO $pdo
 * @param int $id
 * @return bool
 */
function hapusAnggota(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM anggota WHERE id = :id');
    return $stmt->execute([':id' => $id]);
}

/**
 * Mengecek apakah kode anggota sudah digunakan.
 *
 * @param PDO    $pdo
 * @param string $kodeAnggota
 * @param int    $excludeId
 * @return bool
 */
function kodeAnggotaSudahAda(PDO $pdo, string $kodeAnggota, int $excludeId = 0): bool
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM anggota WHERE kode_anggota = :kode AND id != :id');
    $stmt->execute([':kode' => $kodeAnggota, ':id' => $excludeId]);
    return (int) $stmt->fetchColumn() > 0;
}
