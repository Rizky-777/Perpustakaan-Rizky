<?php
/**
 * File        : koneksi.php
 * Deskripsi   : Konfigurasi koneksi database menggunakan PDO
 * Pembuat     : Rizky
 * Tanggal     : 2026-08-10
 * Versi       : 1.0
 */

// Mendefinisikan konstanta (variabel tetap) untuk kredensial database
// Digunakan format UPPER_SNAKE_CASE sesuai dengan coding guidelines UJK
define('DB_HOST', 'localhost');      // Alamat server database
define('DB_PORT', '3306');           // Port standar MySQL/MariaDB
define('DB_NAME', 'db_perpustakaan'); // Nama database yang akan digunakan
define('DB_USER', 'root');           // Username default XAMPP
define('DB_PASS', '');               // Password default XAMPP (kosong)
define('DB_CHARSET', 'utf8mb4');     // Character set yang mendukung semua karakter Unicode termasuk emoji

/**
 * Membuat koneksi PDO ke database.
 *
 * @return PDO
 * @throws PDOException jika koneksi gagal
 */
function getPDO(): PDO
{
    // Menggunakan variabel static agar koneksi hanya dibuat satu kali (singleton pattern)
    // Walaupun fungsi dipanggil berulang kali, tidak akan membuka koneksi baru
    static $pdo = null;

    if ($pdo === null) {
        // DSN (Data Source Name) menyimpan informasi format koneksi PDO
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        // Pengaturan tambahan untuk PDO
        $options = [
            // Jika terjadi error SQL, lemparkan sebagai PDOException
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Format hasil query default diubah menjadi array asosiatif (array dengan key nama kolom)
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Matikan emulasi prepare, biarkan database asli yang menangani prepared statements (lebih aman dari SQL Injection)
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            // Mencoba melakukan koneksi ke database menggunakan credential yang ada
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Jika gagal (seperti MySQL mati atau salah password), tangkap error-nya
            // Log error secara internal (disimpan di server log)
            error_log('Database connection error: ' . $e->getMessage());
            // Hentikan eksekusi script dan tampilkan pesan umum ke user (jangan tampilkan error asli demi keamanan)
            die('Koneksi database gagal. Hubungi administrator.');
        }
    }

    return $pdo;
}

// Buat koneksi global $pdo untuk digunakan di seluruh aplikasi
$pdo = getPDO();
