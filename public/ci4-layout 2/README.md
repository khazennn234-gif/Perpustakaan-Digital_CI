# Starter layout CI4 dari template Spark Admin

Paket ini memecah HTML referensi menjadi layout utama, partial sidebar/navbar/footer, dan halaman dashboard contoh. Tampilan memakai Bootstrap dan file CSS/JS lokal dari template.

## Pasang ke proyek CI4

1. Salin folder `app/Views/layouts`, `app/Views/partials`, dan `app/Views/dashboard` ke folder `app/Views` proyek CI4.
2. Salin `app/Controllers/Dashboard.php` ke folder controller proyek.
3. Tambahkan route dari `Routes.php.example` ke `app/Config/Routes.php`.
4. Salin direktori `assets` dari template Spark Admin ke `public/assets` proyek. File HTML yang ditempel mengharapkan setidaknya `assets/css/main.css`, Bootstrap, Bootstrap Icons, ApexCharts, Flatpickr, dan `assets/js/dashboard.js`.
5. Buka route `/` di browser.

`base_url('assets/...')` di layout menunjuk ke `public/assets/...`. Gunakan URL lokal supaya aplikasi dapat berjalan offline.

## Membuat halaman baru

Buat view baru, misalnya `app/Views/books/index.php`, lalu mulai dengan:

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<!-- isi halaman buku -->
<?= $this->endSection() ?>
```

Di controller kirim `$title`, `$activeMenu`, `$pageTitle`, `$pageSubtitle`, dan variabel data halaman. Navbar, sidebar, dan footer akan tetap dipakai bersama.

## Catatan

Contoh ini menyiapkan kerangka layout, belum menyambungkan dashboard ke tabel/database. Link menu memakai nama route `dashboard`, `books.index`, `members.index`, dan `loans.index`; daftarkan route tersebut saat halaman terkait dibuat atau ubah menu pada `layouts/main.php`.
