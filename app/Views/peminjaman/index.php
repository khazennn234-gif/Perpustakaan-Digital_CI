<?= $this->extend('layouts/main') ?>

<?= $this->section('pageActions') ?>
<a href="<?= url_to('loans.new') ?>" class="btn btn-success">
    <i class="bi bi-plus-lg"></i> Tambah Peminjaman
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $successMessage = session()->getFlashdata('success'); ?>

<?php if ($successMessage): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc($successMessage) ?>
        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Tutup"
        ></button>
    </div>
<?php endif ?>

<div class="card">
    <div class="card-body">
        <form method="get" action="<?= url_to('loans.index') ?>" class="row g-2 mb-4">
            <div class="col-sm-8 col-md-5">
                <input
                    type="search"
                    name="q"
                    class="form-control"
                    placeholder="Cari judul buku, nama anggota, atau status"
                    value="<?= esc($keyword ?? '') ?>"
                >
            </div>

            <div class="col-auto">
                <button class="btn btn-outline-success" type="submit">Cari</button>
                <a href="<?= url_to('loans.index') ?>" class="btn btn-light">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Anggota</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($loans)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data peminjaman.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($loans as $loan): ?>
                            <tr>
                                <td><?= esc($loan['book_title']) ?></td>
                                <td><?= esc($loan['member_name']) ?></td>
                                <td><?= esc($loan['loan_date']) ?></td>
                                <td><?= esc($loan['due_date']) ?></td>
                                <td>
                                    <?php if ($loan['status'] === 'dipinjam'): ?>
                                        <span class="badge text-bg-warning">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-success">Dikembalikan</span>
                                        <div class="small text-muted">
                                            <?= esc($loan['returned_at']) ?>
                                        </div>
                                    <?php endif ?>
                                </td>
                                <td class="text-end">
                                    <a
                                        href="<?= url_to('loans.edit', $loan['id']) ?>"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="<?= url_to('loans.delete', $loan['id']) ?>"
                                        method="post"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data peminjaman ini?')"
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