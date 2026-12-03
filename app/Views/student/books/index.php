<?= $this->extend('layouts/main') ?>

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

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Stok tersedia</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($books)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada buku.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td><strong><?= esc($book['title']) ?></strong></td>
                                <td><?= esc($book['author'] ?? '-') ?></td>
                                <td><?= esc($book['stock']) ?></td>
                                <td class="text-end">
                                    <?php if ((int) $book['stock'] > 0): ?>
                                        <form
                                            action="<?= url_to('student.loans.store') ?>"
                                            method="post"
                                            class="d-inline"
                                            onsubmit="return confirm('Ajukan peminjaman buku ini?')"
                                        >
                                            <?= csrf_field() ?>
                                            <input
                                                type="hidden"
                                                name="book_id"
                                                value="<?= esc($book['id']) ?>"
                                            >
                                            <button type="submit" class="btn btn-sm btn-success">
                                                Pinjam
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Stok habis</span>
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