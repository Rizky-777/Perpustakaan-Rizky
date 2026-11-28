# Coding Guidelines — Perpustakaan Cakrawala

Dokumen ini berisi standar penulisan kode (Coding Standard) yang digunakan dalam pengembangan Sistem Informasi Perpustakaan Daerah Cakrawala, guna menjaga konsistensi, keamanan, dan keterbacaan kode (Clean Code).

## 1. Standar Penamaan (Naming Conventions)

### 1.1 Variabel dan Fungsi
- Gunakan format **camelCase**.
- Contoh: `$kodeBuku`, `$tanggalJatuhTempo`, `hitungDenda()`, `tampilBuku()`.

### 1.2 File dan Folder
- Gunakan huruf kecil semua (lowercase).
- Gunakan *underscore* (`_`) atau *hyphen* (`-`) sebagai pemisah kata.
- Contoh: `buku_func.php`, `koneksi.php`, `index.php`.

### 1.3 Tabel Database dan Kolom
- Gunakan format **snake_case**.
- Hindari penggunaan singkatan yang tidak umum.
- Contoh: `kode_anggota`, `tanggal_jatuh_tempo`, `id_buku`.

### 1.4 Konstanta
- Gunakan format **UPPER_SNAKE_CASE**.
- Contoh: `BASE_URL`, `DB_HOST`, `DB_NAME`.

## 2. Struktur Fungsi & Tanggung Jawab

- **Single Responsibility Principle**: Setiap fungsi hanya boleh melakukan satu tugas.
  - Contoh: `hitungDenda()` murni hanya menghitung angka, tidak berinteraksi dengan database.
- **Type Hinting**: Gunakan *type hinting* pada parameter dan *return type* (karena menggunakan PHP 7.4+).
  ```php
  function getBukuById(PDO $pdo, int $id): array { ... }
  ```

## 3. Standar Keamanan

### 3.1 SQL Injection
- DILARANG KERAS menggabungkan variabel langsung ke dalam string query SQL.
- Wajib menggunakan **PDO Prepared Statements** dengan parameter binding.
  ```php
  // BENAR
  $stmt = $pdo->prepare('SELECT * FROM buku WHERE kode_buku = :kode');
  $stmt->execute([':kode' => $kodeBuku]);
  
  // SALAH
  $pdo->query("SELECT * FROM buku WHERE kode_buku = '$kodeBuku'");
  ```

### 3.2 Cross-Site Scripting (XSS)
- Semua data string yang berasal dari database atau input user yang akan dicetak ke dalam HTML WAJIB di-escape menggunakan `htmlspecialchars()`.
  ```php
  echo htmlspecialchars($user['nama']);
  ```

### 3.3 Password Hashing
- Password harus disimpan dalam bentuk hash menggunakan algoritma bcrypt bawaan PHP: `password_hash()`.
- Verifikasi menggunakan `password_verify()`. Dilarang keras menggunakan MD5 atau SHA1 biasa.

## 4. Komentar dan Dokumentasi (DocBlocks)

- Setiap file utama harus memiliki komentar header yang menjelaskan nama file, deskripsi, pembuat, tanggal, dan versi.
- Fungsi kompleks wajib menggunakan PHPDoc Block untuk menjelaskan parameter dan return value.
  ```php
  /**
   * Menghitung denda keterlambatan pengembalian buku.
   *
   * @param string $tanggalJatuhTempo   Format YYYY-MM-DD
   * @param string $tanggalDikembalikan Format YYYY-MM-DD
   * @return int Nominal denda dalam rupiah
   */
  ```

## 5. Batas Panjang Baris & Indentasi
- Indentasi menggunakan **4 spasi** (bukan tab).
- Batasi panjang baris maksimal 120 karakter untuk kemudahan membaca (meskipun tidak mutlak).
- Gunakan *blank lines* (baris kosong) untuk memisahkan blok logika yang berbeda di dalam sebuah fungsi.
