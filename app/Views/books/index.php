<?= $this->extend('layouts/main') ?>

<?= $this->section('pageActions') ?>
<a href="<?= url_to('books.new') ?>" class="btn btn-success">
    <i class="bi bi-plus-lg"></i> Tambah Buku
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if ($message = session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= esc($message) ?>
    </div>
<?php endif ?>

<div class="card">
    <div class="card-body">
        <form method="get" action="<?= url_to('books.index') ?>" class="row g-2 mb-4">
            <div class="col-sm-8 col-md-5">
                <input
                    type="search"
                    name="q"
                    class="form-control"
                    placeholder="Cari judul, penulis, atau ISBN"
                    value="<?= esc($keyword) ?>"
                >
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-success" type="submit">
                    <i class="bi bi-search"></i> Cari
                </button>
                <a href="<?= url_to('books.index') ?>" class="btn btn-light">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>ISBN</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($books)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada buku. Klik “Tambah Buku” untuk mulai.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($book['title']) ?></strong>
                                    <div class="small text-muted"><?= esc($book['author']) ?></div>
                                </td>
                                <td><?= esc($book['isbn'] ?: '-') ?></td>
                                <td><?= esc($book['category'] ?: '-') ?></td>
                                <td><?= esc($book['publication_year'] ?: '-') ?></td>
                                <td><?= esc($book['stock']) ?></td>
                                <td class="text-end">
                                    <a
                                        href="<?= url_to('books.edit', $book['id']) ?>"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="<?= url_to('books.delete', $book['id']) ?>"
                                        method="post"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus buku ini?')"
                                    >
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-outline-danger" type="submit">
                                            Hapus
                                        </button>
                                    </form>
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