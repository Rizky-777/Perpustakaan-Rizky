# Lampiran 4 — Form Instalasi Software Tools

## A. Tabel Instalasi Software

| No | Nama Software | Versi | Fungsi | Sumber Installer | Status | Bukti |
|---|---|---|---|---|---|---|
| 1 | PHP | 7.4 / 8.x | Interpreter bahasa backend PHP | Bawaan XAMPP (apachefriends.org) | Berhasil | `docs/instalasi/01-versi-tools.png`, `03-phpinfo.png` |
| 2 | MySQL / MariaDB | Terbaru | Sistem Manajemen Basis Data (RDBMS) | Bawaan XAMPP (apachefriends.org) | Berhasil | `docs/instalasi/01-versi-tools.png`, `04-database.png` |
| 3 | Apache | 2.4 | Web Server lokal untuk menjalankan PHP | Bawaan XAMPP (apachefriends.org) | Berhasil | `docs/instalasi/02-service-running.png` |
| 4 | Visual Studio Code | Terbaru | Code Editor / Text Editor utama | code.visualstudio.com | Berhasil | - |
| 5 | Git | Terbaru | Version Control System (opsional untuk UJK) | git-scm.com | Berhasil | `docs/instalasi/01-versi-tools.png` |

## B. Catatan Kendala Instalasi & Konfigurasi

| No | Kendala | Penyebab | Solusi yang Diterapkan |
|---|---|---|---|
| 1 | Port 80 bentrok (Apache gagal start) | Port 80 digunakan oleh aplikasi lain (seperti Skype / IIS / VMware) | Mengganti Listen port Apache ke 8080 pada file `httpd.conf` atau menutup aplikasi yang menggunakan port 80. |
| 2 | MySQL gagal start di XAMPP | Port 3306 digunakan oleh service MySQL lain atau file data corrupt | Menghentikan service MySQL bawaan Windows di `services.msc` atau mengganti port MariaDB ke 3307. |
| 3 | Extension PDO MySQL tidak aktif | Fitur ekstensi bawaan ter-disable pada pengaturan PHP | Membuka `php.ini`, mencari `;extension=pdo_mysql`, dan menghapus tanda titik koma (`;`) untuk mengaktifkannya. |
