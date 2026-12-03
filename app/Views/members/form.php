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
                    <label for="name" class="form-label">Nama lengkap</label>
                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        required
                        value="<?= esc(old('name', $member['name'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="<?= esc(old('email', $member['email'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label for="phone_number" class="form-label">Nomor telepon</label>
                    <input
                        type="text"
                        class="form-control"
                        id="phone_number"
                        name="phone_number"
                        value="<?= esc(old('phone_number', $member['phone_number'] ?? '')) ?>"
                    >
                </div>

                <div class="col-12">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea
                        class="form-control"
                        id="address"
                        name="address"
                        rows="3"
                    ><?= esc(old('address', $member['address'] ?? '')) ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <?= esc($submitLabel) ?>
                </button>
                <a href="<?= url_to('member.index') ?>" class="btn btn-light">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>