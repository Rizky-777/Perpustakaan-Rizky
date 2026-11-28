# Manual Pengguna — Perpustakaan Cakrawala

Dokumen ini berisi panduan langkah demi langkah cara menggunakan Sistem Informasi Perpustakaan Daerah Cakrawala.

## 1. Login ke Sistem
1. Buka browser dan akses `http://localhost/Perpustakaan-Rizky/`
2. Masukkan username: `admin` dan password: `admin123`.
3. Klik tombol **Login**. Jika berhasil, Anda akan diarahkan ke halaman Dashboard.

## 2. Melihat Dashboard
1. Setelah login, Anda berada di halaman **Dashboard**.
2. Anda dapat melihat ringkasan: Total Buku, Total Anggota, Buku yang sedang dipinjam, dan jumlah keterlambatan.
3. Di bagian bawah terdapat tabel transaksi peminjaman terbaru.

## 3. Mengelola Data Buku

### 3.1. Melihat Data Buku
1. Klik menu **Data Buku** pada sidebar sebelah kiri.
2. Anda dapat melihat daftar buku, melakukan pencarian via kolom *Search*, atau mengubah jumlah data yang tampil.

### 3.2. Menambah Buku Baru
1. Pada halaman Data Buku, klik tombol **Tambah Buku**.
2. Isi formulir dengan lengkap (Kode Buku, Judul, Pengarang, dsb). Pastikan Stok tidak bernilai negatif.
3. Klik tombol **Simpan Buku**.

### 3.3. Mengubah Data Buku
1. Pada tabel Data Buku, klik ikon **Pensil (Kuning)** pada baris buku yang ingin diubah.
2. Ubah data pada formulir yang tersedia.
3. Klik **Perbarui Buku**.

### 3.4. Menghapus Buku
1. Pada tabel Data Buku, klik ikon **Tempat Sampah (Merah)**.
2. Akan muncul popup konfirmasi (SweetAlert2).
3. Klik **Ya, Hapus**. (Catatan: Buku yang sedang dipinjam tidak dapat dihapus).

---

## 4. Mengelola Data Anggota
Langkah-langkah pengelolaan Anggota (Tambah, Edit, Hapus) sama persis dengan pengelolaan Buku. Anda dapat mengaksesnya melalui menu **Data Anggota**.

---

## 5. Melakukan Peminjaman Buku
1. Klik menu **Peminjaman** pada sidebar.
2. Di form sebelah kiri:
   - Pilih **Anggota** yang akan meminjam.
   - Pilih **Buku**. (Buku dengan stok 0 tidak bisa dipilih).
   - Tanggal Pinjam otomatis terisi hari ini.
   - Tanggal Jatuh Tempo otomatis terisi 7 hari dari hari ini, namun dapat diubah secara manual.
3. Klik **Proses Peminjaman**.
4. Stok buku akan berkurang 1 dan transaksi masuk ke tabel sebelah kanan.

---

## 6. Melakukan Pengembalian & Melihat Denda
1. Klik menu **Pengembalian** pada sidebar.
2. Di tabel "Buku Belum Dikembalikan", cari transaksi yang akan dikembalikan. (Baris merah menandakan buku sudah terlambat).
3. Klik tombol **Kembalikan (Biru)**.
4. Di panel sebelah kanan akan muncul **Form Pengembalian**.
5. Isi Tanggal Kembali.
6. Sistem akan menghitung denda secara otomatis secara *real-time* dan menampilkannya di bagian estimasi denda (Rp 1.000 / hari keterlambatan).
7. Klik **Konfirmasi Kembali**.
8. Stok buku akan bertambah 1, dan status berubah menjadi "Kembali".

---

## 7. Melihat Laporan Transaksi
1. Klik menu **Laporan** pada sidebar.
2. Anda dapat melihat seluruh riwayat transaksi.
3. Gunakan filter di bagian atas untuk menyaring berdasarkan:
   - **Status Peminjaman**: Semua, Sedang Dipinjam, Sudah Kembali
   - **Rentang Tanggal** (Dari tanggal s/d Sampai tanggal).
4. Klik tombol **Filter**.
5. Total keseluruhan denda akan tampil di bagian bawah tabel.
