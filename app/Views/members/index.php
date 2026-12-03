<?= $this->extend('layouts/main') ?>

<?= $this->section('pageActions') ?>
<a href="<?= url_to('member.new') ?>" class="btn btn-success">
    <i class="bi bi-plus-lg"></i> Tambah Anggota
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
        <form method="get" action="<?= url_to('member.index') ?>" class="row g-2 mb-4">
            <div class="col-sm-8 col-md-5">
                <input
                    type="search"
                    name="q"
                    class="form-control"
                    placeholder="Cari nama, email, atau telepon"
                    value="<?= esc($keyword ?? '') ?>"
                >
            </div>

            <div class="col-auto">
                <button class="btn btn-outline-success" type="submit">Cari</button>
                <a href="<?= url_to('member.index') ?>" class="btn btn-light">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($members)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada data anggota.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($members as $member): ?>
                            <tr>
                                <td><strong><?= esc($member['name']) ?></strong></td>
                                <td><?= esc($member['email'] ?: '-') ?></td>
                                <td><?= esc($member['phone_number'] ?: '-') ?></td>
                                <td><?= esc($member['address'] ?: '-') ?></td>
                                <td class="text-end">
                                    <a
                                        href="<?= url_to('member.edit', $member['id']) ?>"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="<?= url_to('member.delete', $member['id']) ?>"
                                        method="post"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus anggota ini?')"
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