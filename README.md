# CleanFlow - Sistem Informasi Manajemen Laundry Berbasis OOP PHP

Aplikasi **CleanFlow Laundry** adalah sistem manajemen laundry modern yang dirancang untuk membantu admin/staf laundry mengelola data master (Pelanggan, Layanan, Paket) dan memproses transaksi secara digital. Sistem ini dibangun dengan menerapkan prinsip pemrograman berorientasi objek (Object-Oriented Programming/OOP) menggunakan PHP dan PDO MySQL demi menjaga keamanan dan keterbacaan kode secara optimal.

---

## 1. Analisis Kebutuhan Sistem

### A. Deskripsi Sistem

CleanFlow Laundry adalah web application yang mengotomatisasi pencatatan manual pada bisnis laundry kiloan. Aplikasi ini menyediakan visualisasi dashboard yang dinamis, pengelolaan master data pelanggan, tarif layanan per kilogram, paket kecepatan pengerjaan, dan pencatatan transaksi yang secara otomatis menghitung total tarif serta mengkalkulasikan tanggal estimasi selesai laundry.

### B. Masalah yang Diselesaikan

- **Ketidakakuratan Perhitungan Biaya**: Kesalahan manusia (human error) saat mengalikan berat pakaian dengan tarif layanan dan menjumlahkannya dengan biaya tambahan paket.
- **Kesulitan Melacak Status Pakaian**: Sulit melacak status pengerjaan pakaian pelanggan (apakah masih dalam antrean, sedang dicuci, atau sudah siap diambil/selesai).
- **Keamanan & Konsistensi Data**: Pencatatan kertas rentan hilang dan rusak. Database relasional menjamin seluruh data terintegrasi (contoh: menghapus pelanggan otomatis membersihkan riwayat transaksinya).

### C. Pengguna Sistem

- **Admin / Staf Laundry**: Mengelola master data, mencatat order masuk, memperbarui status cucian, menerima pembayaran, dan memantau ringkasan omzet di dashboard.

### D. Kebutuhan Fungsional (Functional Requirements)

1. **Sistem Autentikasi/Dashboard Utama**: Menampilkan ringkasan statistik (jumlah transaksi, pelanggan, antrean aktif, total omzet lunas).
2. **Manajemen Master Pelanggan (CRUD)**: Merekam data nama, nomor telepon aktif, dan alamat pelanggan.
3. **Manajemen Master Layanan (CRUD)**: Merekam tipe layanan (Cuci Basah, Cuci Kering, Setrika Saja, dll) dan tarif dasar per kg.
4. **Manajemen Master Paket (CRUD)**: Mengelola pilihan paket durasi kerja (Reguler, Ekspres, Kilat) dan biaya flat tambahannya.
5. **Manajemen Transaksi Order**:
   - Memilih pelanggan, layanan, dan paket terkait.
   - **Hitung Total Otomatis**: Secara instan menghitung total tarif berdasarkan berat input (`berat * tarif_layanan + biaya_tambahan_paket`) di sisi client (JavaScript) dan memvalidasinya di server (PHP).
   - **Status Transaksi**: Melacak alur laundry melalui opsi status `Antre`, `Dicuci`, dan `Selesai`.
   - **Status Pembayaran**: Melacak apakah pesanan `Belum Bayar` atau `Lunas`.
6. **Pencarian Real-Time (Search Bar)**: Melakukan filtering instan pada baris tabel transaksi dan data master secara responsif.
7. **Validasi Formulir**: Memastikan nomor telepon hanya berupa angka, berat cucian di atas nol, serta menghindari input kosong baik dari sisi JavaScript maupun verifikasi PHP di backend.

### E. Kebutuhan Non-Fungsional (Non-Functional Requirements)

- **Kinerja (Performance)**: Desain UI modern dengan Glassmorphism CSS murni tanpa overhead framework CSS eksternal berat seperti Tailwind.
- **Keamanan Data**: Menggunakan PDO (PHP Data Objects) dengan prepared statement untuk menangkal ancaman _SQL Injection_.
- **Responsivitas**: Tampilan adaptif pada browser mobile (smartphone), tablet, maupun desktop.

---

## 2. Struktur Arsitektur Kode (OOP)

Sistem ini didesain menggunakan pola OOP yang bersih dan modular:

- **`config/Database.php`**: Class Database yang mengelola koneksi PDO ke MySQL server.
- **`classes/Pelanggan.php`**: Class Pelanggan untuk memproses operasi CRUD dan statistik pelanggan.
- **`classes/Layanan.php`**: Class Layanan untuk mengelola jenis layanan cuci/setrika.
- **`classes/Paket.php`**: Class Paket untuk mengelola jenis paket kecepatan dan biaya tambahan.
- **`classes/Transaksi.php`**: Class Transaksi (Order_Laundry) yang menggabungkan master data dengan relasi foreign keys, melakukan kalkulasi matematika harga/estimasi selesai secara internal di backend.

---

## 3. Langkah Instalasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan aplikasi CleanFlow Laundry di komputer Anda secara lokal (menggunakan XAMPP/Laragon):

### A. Prasyarat

- PHP >= 7.4 dipasang di komputer Anda.
- Web server Apache dan database server MySQL (misalnya melalui XAMPP).

### B. Langkah 1: Kloning / Ekstrak Repositori

Pindahkan seluruh folder proyek ini ke direktori root web server Anda:

- Jika menggunakan XAMPP di Windows: `C:\xampp\htdocs\pWeb`

### C. Langkah 2: Impor Database MySQL

1. Aktifkan modul **Apache** dan **MySQL** pada control panel XAMPP.
2. Buka web browser dan akses **phpMyAdmin** (`http://localhost/phpmyadmin/`).
3. Buat database baru bernama `uas_laundry`.
4. Pilih database `uas_laundry` tersebut, masuk ke tab **Import**, pilih file SQL yang terletak di:
   `database/uas_laundry.sql`
5. Klik tombol **Import/Go**. Seluruh tabel (`pelanggan`, `layanan`, `paket`, `order_laundry`) beserta data seeder awal akan otomatis terbuat.

### D. Langkah 3: Konfigurasi Database (Opsional)

Jika konfigurasi database Anda berbeda dari standar (misalnya menggunakan password atau port kustom), silakan ubah konstanta koneksi di dalam file:
[Database.php](file:///e:/File%20Bisma/Kuliah/pWeb/config/Database.php)

```php
private $host = "localhost";
private $db_name = "uas_laundry";
private $username = "root";
private $password = ""; // Isi jika database Anda berpassword
```

### E. Langkah 4: Menjalankan Aplikasi

Buka browser Anda dan navigasi ke URL berikut:
`http://localhost/pWeb/`

Anda akan langsung diarahkan ke Dashboard CleanFlow Laundry yang indah dan modern!

---

## 4. Pengujian Fitur Khusus

1. **Hitung Total Otomatis**: Buka menu **Transaksi Laundry**, pilih Pelanggan, pilih Layanan, pilih Paket, masukkan berat (misal: `2.5`). Anda akan melihat estimasi total biaya dan estimasi tanggal selesai berubah secara dinamis di bagian bawah form secara instan.
2. **Pencarian Real-Time**: Ketikkan kata kunci nama pelanggan pada kolom cari (search bar) di tabel riwayat transaksi/pelanggan. Tabel akan memfilter baris data secara instan seiring Anda mengetik.
3. **Pembaruan Status Cepat (Quick Update)**: Pada kolom status laundry dan status bayar di tabel transaksi, pilih status baru dari dropdown menu. Halaman akan memperbarui status di database secara otomatis saat Anda mengubah pilihan.
