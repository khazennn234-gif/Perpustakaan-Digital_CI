<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<?php if (! empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif ?>

<div class="card">
    <div class="card-body">
        <form action="<?= esc($formAction) ?>" method="post">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="isbn">ISBN</label>
                    <input
                        class="form-control"
                        id="isbn"
                        name="isbn"
                        value="<?= esc(old('isbn', $book['isbn'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="title">Judul buku</label>
                    <input
                        class="form-control"
                        id="title"
                        name="title"
                        required
                        value="<?= esc(old('title', $book['title'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="author">Penulis</label>
                    <input
                        class="form-control"
                        id="author"
                        name="author"
                        required
                        value="<?= esc(old('author', $book['author'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="category">Kategori</label>
                    <input
                        class="form-control"
                        id="category"
                        name="category"
                        value="<?= esc(old('category', $book['category'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="publication_year">Tahun terbit</label>
                    <input
                        class="form-control"
                        id="publication_year"
                        name="publication_year"
                        type="number"
                        min="1000"
                        max="2100"
                        value="<?= esc(old('publication_year', $book['publication_year'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="stock">Stok</label>
                    <input
                        class="form-control"
                        id="stock"
                        name="stock"
                        type="number"
                        min="0"
                        required
                        value="<?= esc(old('stock', $book['stock'] ?? 0)) ?>"
                    >
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-success" type="submit">
                    <?= esc($submitLabel) ?>
                </button>
                <a href="<?= url_to('books.index') ?>" class="btn btn-light">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>