<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-12 col-md-4">
        <section class="card alert-green-card h-100">
            <div class="card-body">
                <span class="alert-green-badge">Koleksi</span>
                <div class="alert-green-date">Perpustakaan</div>
                <div class="alert-green-text">Semua buku dan anggota dapat dikelola dari satu tempat.</div>
            </div>
        </section>
    </div>
    <div class="col-12 col-md-4">
        <section class="card h-100"><div class="card-body">
            <h2 class="card-title">Mulai dari koleksi buku</h2>
            <p class="text-muted">Tambahkan judul, penulis, kategori, dan jumlah eksemplar.</p>
            <a class="btn btn-success" href="<?= url_to('books.index') ?>">Buka koleksi</a>
        </div></section>
    </div>
    <div class="col-12 col-md-4">
        <section class="card h-100"><div class="card-body">
            <h2 class="card-title">Aktivitas peminjaman</h2>
            <p class="text-muted">Catat peminjaman dan pantau pengembalian buku.</p>
            <a class="btn btn-outline-success" href="<?= url_to('loans.index') ?>">Buka peminjaman</a>
        </div></section>
    </div>
</div>
<?= $this->endSection() ?>
