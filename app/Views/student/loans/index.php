<?= $this->extend('layouts/main') ?>

<?= $this->section('pageActions') ?>
<a href="<?= url_to('student.books.index') ?>" class="btn btn-success">
    <i class="bi bi-book"></i> Lihat Koleksi Buku
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if ($error = session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= esc($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif ?>

<?php if ($success = session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif ?>

<div class="alert alert-info">
    Buku yang sedang dipinjam: <strong><?= esc($activeLoans) ?> dari <?= esc($maxLoans) ?></strong>.
    Maksimal peminjaman adalah <?= esc($maxLoans) ?> buku.
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($loans)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Kamu belum memiliki data peminjaman.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($loans as $loan): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($loan['book_title']) ?></strong>
                                    <div class="small text-muted">
                                        <?= esc($loan['book_author'] ?? '') ?>
                                    </div>
                                </td>
                                <td><?= esc($loan['loan_date']) ?></td>
                                <td><?= esc($loan['due_date']) ?></td>
                                <td>
                                    <?php if ($loan['status'] === 'dipinjam'): ?>
                                        <span class="badge text-bg-warning">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-success">Dikembalikan</span>
                                        <?php if (! empty($loan['returned_at'])): ?>
                                            <div class="small text-muted">
                                                <?= esc($loan['returned_at']) ?>
                                            </div>
                                        <?php endif ?>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>