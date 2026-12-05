# Perpustakaan Digital — Ruang Baca

Aplikasi pengelolaan perpustakaan berbasis web dibangun dengan **CodeIgniter 4** dan **PHP 8.3**.
Mendukung dua peran pengguna: **admin** (mengelola buku, anggota, dan peminjaman) dan
**mahasiswa** (menjelajah koleksi serta mengajukan peminjaman).

Proyek ini merupakan deliverable UAS mata kuliah Rekayasa Perangkat Lunak dan menerapkan
praktik **CI/CD GitHub Actions** dengan pengujian otomatis.

## Fitur

| Modul | Keterangan |
|---|---|
| Autentikasi | Login/logout berbasis sesi, pembatasan akses peran (`admin`, `mahasiswa`) |
| Koleksi Buku | Tambah, ubah, hapus, pencarian; validasi ISBN unik & maks. 20 karakter |
| Anggota | Tambah, ubah, hapus; validasi email unik & format email |
| Peminjaman | Tambah, ubah, hapus; validasi stok, batas 3 pinjaman aktif, jatuh tempo ≥ tanggal pinjam, otomatis kurang/balik stok |
| Dashboard | Ringkasan aktivitas perpustakaan |
| Panel Mahasiswa | Daftar buku, pengajuan peminjaman, riwayat peminjaman pribadi |

## Teknologi

- PHP 8.2+ (dikembangkan & diuji pada PHP 8.3)
- CodeIgniter 4.7
- MySQL / MariaDB (pengembangan lokal: XAMPP MariaDB 10.11)
- SQLite in-memory untuk pengujian otomatis
- PHPUnit 10.5
- GitHub Actions untuk CI/CD

## Persyaratan

- PHP >= 8.2 dengan ekstensi: `intl`, `mbstring`, `mysqli`, `curl`, `openssl`, `zip`
- Composer 2
- MySQL/MariaDB

## Cara Menjalankan

```bash
# 1. Salin file environment lalu sesuaikan kredensial database
cp .env.example .env

# 2. Install dependensi
composer install

# 3. Buat database (contoh) lalu migrasi + isi data awal
mysql -u root -e "CREATE DATABASE perpustakaan CHARACTER SET utf8mb4;"
php spark migrate
php spark db:seed LibrarySeeder
php spark db:seed UserSeeder

# 4. Jalankan server pengembangan
php spark serve
# aplikasi: http://localhost:8080
```

> **Catatan:** `perpustakaan.sql` pada repo ini adalah dump lama yang sudah tidak sinkron
> dengan skema aplikasi (lihat BUG-08). Gunakan **migrasi resmi**
> (`php spark migrate`) untuk menyiapkan database.

## Akun Demo

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@ruangbaca.test` | `admin123` |
| Mahasiswa | `nabila@example.com` | `mahasiswa123` |

## Menjalankan Pengujian

```bash
# Seluruh pengujian (SQLite in-memory, tidak butuh database MySQL)
php vendor/bin/phpunit --no-coverage

# Satu file pengujian saja
php vendor/bin/phpunit --no-coverage --filter DataValidationTest
```

`--no-coverage` dipakai karena konfigurasi `phpunit.dist.xml` men-set `failOnWarning=true`
sehingga peringatan "No code coverage driver available" akan membuat exit code ≠ 0.

## Struktur Proyek

```
app/                  # Controllers, Models, Views, Config, Migrations, Seeds, Filters
public/               # Front controller (index.php) & aset publik
tests/                # Pengujian PHPUnit (unit, database, session)
writable/             # Cache, log, session, upload (ditulis saat runtime)
.github/workflows/    # Workflow GitHub Actions (CI/CD)
phpunit.dist.xml      # Konfigurasi PHPUnit
spark                 # CLI CodeIgniter
```

## Alur Kerja Git & CI/CD

1. Setiap perubahan dikerjakan di **branch terpisah** (`fix/…`, `ci/…`, `chore/…`).
2. Perubahan masuk ke `main` melalui **Pull Request** — bukan push langsung.
3. Setiap PR memicu workflow `.github/workflows/ci-cd.yml`:
   - **Job `test`** — lint PHP + `composer install` + PHPUnit.
   - **Job `deploy`** — menyusun artefak rilis (hanya pada push ke `main` setelah test hijau).

## Lisensi

Proyek ini menggunakan lisensi MIT — lihat [`LICENSE`](LICENSE).
