# 📚 Sistem Informasi Peminjaman Buku Perpustakaan "Cakrawala"
> **Aplikasi Web Sirkulasi & Manajemen Perpustakaan Terintegrasi**  
> *Proyek Uji Kompetensi (UJK) Sertifikasi Junior Web Programmer — BNSP LSP Universitas Siliwangi*

---

<p align="center">
  <img src="https://img.shields.io/badge/PHP-7.4%20%7C%208.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/MySQL-MariaDB%20(PDO)-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap" />
  <img src="https://img.shields.io/badge/JavaScript-ES6%2B%20%26%20jQuery-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript" />
  <img src="https://img.shields.io/badge/BNSP-Certified%20Junior%20Web%20Programmer-0056B3?style=for-the-badge" alt="BNSP" />
</p>

---

## 📌 Ringkasan Eksekutif

Aplikasi **Sistem Informasi Perpustakaan "Cakrawala"** dirancang untuk mendigitalisasi operasional sirkulasi peminjaman dan pengembalian buku pada perpustakaan secara otomatis, cepat, dan akurat. Sistem ini dibangun dengan pendekatan modular menggunakan **PHP Native** berstandar keamanan session dan enkripsi `password_hash()`, dikombinasikan dengan database **MySQL via PDO (PHP Data Objects)** untuk mencegah celah keamanan SQL Injection.

Aplikasi ini diselesaikan sebagai bagian dari pemenuhan portofolio teknis **Uji Kompetensi (UJK) Skema Junior Web Programmer BNSP** yang diselenggarakan di **Universitas Siliwangi**.

---

## ✨ Fitur Utama Sistem

| Modul | Deskripsi Fungsional & Rekayasa |
|---|---|
| 🔐 **Autentikasi & Keamanan** | Sistem login multi-user dengan enkripsi satu arah `password_hash()`, session guard, dan proteksi dari akses langsung ke file modul. |
| 📊 **Dashboard Analitik** | Panel ringkasan data statistik *real-time* (total judul buku, total anggota aktif, jumlah buku yang sedang dipinjam, transaksi selesai) dan tabel aktivitas transaksi terbaru. |
| 📖 **Master Data Buku (CRUD)** | Pengelolaan data buku lengkap (kode, judul, pengarang, penerbit, tahun terbit, stok). Dilengkapi validasi stok fisik untuk mencegah peminjaman saat stok habis. |
| 👥 **Master Data Anggota (CRUD)** | Pendaftaran dan manajemen data anggota perpustakaan dengan kode identitas unik, kontak, dan alamat. |
| 🔄 **Transaksi Peminjaman** | Pencatatan transaksi peminjaman buku dengan pengecekan ketersediaan stok secara otomatis. Stok buku otomatis berkurang saat transaksi berhasil diterbitkan. |
| 💰 **Transaksi Pengembalian & Denda** | Modul pengembalian buku dengan **algoritma kalkulasi denda keterlambatan otomatis** (Rp1.000 / hari keterlambatan dari tanggal jatuh tempo). Stok buku otomatis kembali bertambah. |
| 📑 **Laporan & Rekapitulasi** | Laporan riwayat transaksi terfilter berdasarkan rentang tanggal dan status transaksi (Dipinjam / Kembali). |

---

## 🛠 Teknologi yang Digunakan

* **Backend:** PHP Native (Versi 7.4 / 8.x) dengan paradigma arsitektur modular (`functions/` dan `includes/`).
* **Database Driver:** MySQL / MariaDB via **PDO (PHP Data Objects)** dengan prepared statements.
* **Frontend UI:** HTML5, CSS3 kustom, Bootstrap 5.
* **Interaktivitas:** JavaScript (ES6), jQuery, DataTables (sorting & searching data tabular), SweetAlert2 (notifikasi konfirmasi interaktif).
* **Lingkungan Server:** Apache HTTP Server & MySQL via XAMPP.

---

## 📂 Struktur Direktori Proyek

```text
Perpustakaan-Rizky/
├── assets/                     # File statis UI & library pihak ketiga
│   ├── css/custom.css          # Styling kustom tambahan & palet warna
│   └── js/custom.js            # Inisialisasi DataTables & SweetAlert2
├── config/                     
│   └── koneksi.php             # Konfigurasi koneksi PDO MySQL terpusat
├── database/                   
│   └── db_perpustakaan.sql     # Skema DDL tabel dan data seeding awal
├── docs/                       # Dokumentasi teknis & flowchart sistem
│   ├── coding-guidelines.md    # Standar konvensi kode
│   ├── manual-pengguna.md      # Petunjuk penggunaan pengguna akhir
│   ├── erd.png                 # Entity Relationship Diagram (ERD)
│   └── flowchart.png           # Diagram alur transaksi peminjaman & denda
├── functions/                  # Logika bisnis terisolasi & modular
│   ├── anggota_func.php        # Operasi CRUD master anggota
│   ├── buku_func.php           # Operasi CRUD master buku & validasi stok
│   ├── helper.php              # Utilitas tanggal, flash message & kalkulasi denda
│   └── pinjam_func.php         # Transaksi peminjaman & pengembalian buku
├── includes/                   # Komponen layout modular yang reusable
│   ├── auth.php                # Session guard & middleware otorisasi
│   ├── header.php              # Header & navigasi atas
│   ├── sidebar.php             # Menu navigasi sidebar dinamis
│   └── footer.php              # Footer & script bundle
├── pages/                      # Antarmuka per modul aplikasi
│   ├── anggota/                # Halaman view & form anggota
│   ├── buku/                   # Halaman view & form buku
│   ├── dashboard/              # Halaman statistik dashboard
│   ├── laporan/                # Halaman filter & cetak laporan
│   ├── peminjaman/             # Halaman form peminjaman buku
│   └── pengembalian/           # Halaman pemrosesan denda & pengembalian
├── index.php                   # Entry point aplikasi & router dasar
├── login.php                   # Antarmuka login sistem
├── logout.php                  # Handler terminasi session pengguna
└── README.md                   # Dokumentasi teknis repositori
```

---

## 🚀 Panduan Instalasi Lokal

### 1. Prasyarat Lingkungan
* Pastikan telah menginstal **XAMPP** (versi dengan PHP 7.4 ke atas atau PHP 8.x).
* Browser modern (Google Chrome, Microsoft Edge, Mozilla Firefox).

### 2. Kloning Repositori
Kloning repositori ini ke dalam direktori root web server Anda (`htdocs`):
```bash
cd C:\xampp\htdocs
git clone https://github.com/Rizky-777/Perpustakaan-Rizky.git
```

### 3. Konfigurasi Database
1. Buka **XAMPP Control Panel**, lalu jalankan service **Apache** dan **MySQL**.
2. Buka browser dan akses **phpMyAdmin**: `http://localhost/phpmyadmin/`.
3. Buat database baru bernama `db_perpustakaan` (atau langsung import file SQL).
4. Pilih tab **Import**, pilih berkas:
   ```
   C:\xampp\htdocs\Perpustakaan-Rizky\database\db_perpustakaan.sql
   ```
5. Klik **Import / Go** di bagian bawah hingga semua tabel dan data awal berhasil dibuat.

### 4. Menjalankan Aplikasi
Buka peramban web dan akses URL:
```
http://localhost/Perpustakaan-Rizky/
```

---

## 🔐 Kredensial Default Demo

Untuk mengakses dashboard administrator:
* **Username:** `admin`
* **Password:** `admin123`

---

## 👤 Profil Pengembang

* **Nama:** Rizky Maulana Harahap
* **Program Studi:** S1 Sistem Informasi, Universitas Siliwangi (IPK: 3.75 / 4.00)
* **Keahlian:** AI & Machine Learning Engineering, Full-Stack Software Development
* **Sertifikasi:** Junior Web Programmer — Badan Nasional Sertifikasi Profesi (BNSP)
* **GitHub:** [@Rizky-777](https://github.com/Rizky-777)
* **LinkedIn:** [Rizky Maulana Harahap](https://www.linkedin.com/in/rizky-maulana-harahap-6198342a0/)
* **Portfolio Web:** [timely-wisp-5cdb20.netlify.app](https://timely-wisp-5cdb20.netlify.app)

---

## 📄 Lisensi
Proyek ini dilisensikan di bawah lisensi **MIT License** — silakan gunakan dan kembangkan untuk tujuan edukasi dan referensi sertifikasi.
