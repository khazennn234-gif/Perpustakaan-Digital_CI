# Perpustakaan Digital — Ruang Baca (CodeIgniter 4)

Aplikasi web **Sistem Informasi Perpustakaan Digital (Ruang Baca)** berbasis **CodeIgniter 4** dan **MySQL** untuk mengelola koleksi buku, data anggota, serta transaksi peminjaman dan pengembalian buku dengan sistem autentikasi berbasis peran (*role-based access control*).

## Fitur Utama

### Admin (`role:admin`)
- **Dashboard**: Ringkasan aktivitas perpustakaan.
- **Manajemen Buku (CRUD)**: Tambah, lihat, ubah, dan hapus data buku (ISBN, judul, penulis, kategori, tahun terbit, dan stok).
- **Manajemen Anggota (CRUD)**: Kelola data anggota perpustakaan (nama, email, nomor telepon, dan alamat).
- **Manajemen Peminjaman (CRUD)**: Kelola transaksi peminjaman dan pengembalian buku beserta tanggal pinjam, jatuh tempo, dan status.

### Mahasiswa (`role:mahasiswa`)
- **Koleksi Buku**: Melihat daftar buku yang tersedia di perpustakaan.
- **Peminjaman Saya**: Mengajukan peminjaman buku dan memantau status serta batas peminjaman aktif (maksimal 3 peminjaman aktif dengan durasi peminjaman 7 hari).

### Autentikasi
- Login dan logout dengan verifikasi password terenkripsi (`password_verify`) serta pengalihan halaman otomatis sesuai peran pengguna (`admin` atau `mahasiswa`).

## Teknologi yang Digunakan
- **Backend**: PHP 8.2+, CodeIgniter 4 (`^4.7`)
- **Database**: MySQL (`perpustakaan.sql` tersedia di root proyek)
- **Frontend**: CodeIgniter Views + Spark Admin v1

## Cara Menjalankan Proyek (Lokal)

1. **Clone repository**
   ```bash
   git clone https://github.com/khazennn234-gif/Perpustakaan-Digital_CI.git
   cd Perpustakaan-Digital_CI
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**
   - Salin file konfigurasi environment ke `.env` dan sesuaikan `app.baseURL` serta konfigurasi database MySQL:
     ```env
     database.default.hostname = localhost
     database.default.database = perpustakaan
     database.default.username = root
     database.default.password =
     database.default.DBDriver = MySQLi
     ```

4. **Import Database**
   - Buat database bernama `perpustakaan` di MySQL, lalu import file `perpustakaan.sql`.

5. **Jalankan Server Lokal**
   ```bash
   php spark serve
   ```
   Akses aplikasi melalui browser di `http://localhost:8080`.
