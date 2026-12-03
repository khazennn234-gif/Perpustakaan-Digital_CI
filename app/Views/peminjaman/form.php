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
                    <label for="book_id" class="form-label">Buku</label>
                    <select class="form-select" id="book_id" name="book_id" required>
                        <option value="">Pilih buku</option>
                        <?php foreach ($books as $book): ?>
                            <?php $selectedBook = old('book_id', $loan['book_id'] ?? ''); ?>
                            <option
                                value="<?= esc($book['id']) ?>"
                                <?= (string) $selectedBook === (string) $book['id'] ? 'selected' : '' ?>
                            >
                                <?= esc($book['title']) ?> — stok <?= esc($book['stock']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="member_id" class="form-label">Anggota</label>
                    <select class="form-select" id="member_id" name="member_id" required>
                        <option value="">Pilih anggota</option>
                        <?php foreach ($members as $member): ?>
                            <?php $selectedMember = old('member_id', $loan['member_id'] ?? ''); ?>
                            <option
                                value="<?= esc($member['id']) ?>"
                                <?= (string) $selectedMember === (string) $member['id'] ? 'selected' : '' ?>
                            >
                                <?= esc($member['name']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="loan_date" class="form-label">Tanggal pinjam</label>
                    <input
                        type="date"
                        class="form-control"
                        id="loan_date"
                        name="loan_date"
                        required
                        value="<?= esc(old('loan_date', $loan['loan_date'] ?? date('Y-m-d'))) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label for="due_date" class="form-label">Tanggal jatuh tempo</label>
                    <input
                        type="date"
                        class="form-control"
                        id="due_date"
                        name="due_date"
                        required
                        value="<?= esc(old('due_date', $loan['due_date'] ?? date('Y-m-d', strtotime('+7 days')))) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <?php $selectedStatus = old('status', $loan['status'] ?? 'dipinjam'); ?>
                    <select class="form-select" id="status" name="status" required>
                        <option value="dipinjam" <?= $selectedStatus === 'dipinjam' ? 'selected' : '' ?>>
                            Dipinjam
                        </option>
                        <option value="dikembalikan" <?= $selectedStatus === 'dikembalikan' ? 'selected' : '' ?>>
                            Dikembalikan
                        </option>
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <?= esc($submitLabel) ?>
                </button>
                <a href="<?= url_to('loans.index') ?>" class="btn btn-light">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>