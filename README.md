# inventory

# SI Inventory Barang

Sistem Informasi Inventory Barang berbasis PHP native dan MySQL.
Proyek praktikum mata kuliah **Praktek Pemrograman WEB II** — Politeknik Bisnis Indonesia.

## Fitur (Pertemuan 10)

- Koneksi database dengan PDO
- Dashboard ringkasan stok dan daftar stok menipis
- Daftar seluruh data barang dari database
- Daftar kategori beserta jumlah barang

## Teknologi

- PHP 8 (XAMPP)
- MySQL / MariaDB
- HTML dan CSS
 
## Cara Menjalankan

1. Salin folder `inventory` ke `C:\xampp\htdocs\`
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel
3. Buka `http://localhost/phpmyadmin`, lalu impor file `database/db_inventorybrg.sql`
4. Buka `http://localhost/inventory`
 
## Fitur (Pertemuan 11)

- Tambah data barang dengan validasi server-side
- Ubah data barang (stok hanya berubah lewat transaksi)
- Semua query yang memuat input memakai prepared statement (aman dari SQL injection)
- Flash message dan pola Post/Redirect/Get
- Perlindungan CSRF dengan token

## Fitur (Pertemuan 12)

- Hapus data barang lewat POST + token CSRF + konfirmasi
- Barang yang sudah memiliki riwayat transaksi tidak bisa dihapus (foreign key ON DELETE RESTRICT)
- Pencarian kode/nama barang dengan LIKE ber-parameter (prepared statement)
- Filter barang per kategori
- Pagination 5 barang per halaman dengan COUNT, LIMIT, dan OFFSET

## Identitas

- Nama: FAISAL MAHMUDA      
- NIM: 25110026
- Kelas: TK Grup D
