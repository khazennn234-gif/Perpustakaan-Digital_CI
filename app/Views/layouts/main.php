<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title ?? 'Ruang Baca') ?></title>
    <meta
        name="description"
        content="<?= esc($description ?? 'Sistem manajemen perpustakaan Ruang Baca') ?>"
    >

    <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon.ico') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/apexcharts/apexcharts.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">

    <?= $this->renderSection('styles') ?>
</head>
<body>
    <?= $this->include('partials/sidebar') ?>

    <div class="main-wrapper">
        <?= $this->include('partials/navbar') ?>

        <main class="container-fluid px-4 px-xl-5 py-4">
            <div class="page-header">
                <div>
                    <h1 class="page-title">
                        <?= esc($pageTitle ?? 'Dashboard') ?>
                    </h1>
                    <p class="page-subtitle">
                        <?= esc($pageSubtitle ?? '') ?>
                    </p>
                </div>

                <?= $this->renderSection('pageActions') ?>
            </div>

            <?php $successMessage = session()->getFlashdata('success'); ?>

            <?= $this->renderSection('content') ?>
        </main>

        <?= $this->include('partials/footer') ?>
    </div>

    <script src="<?= base_url('assets/libs/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/apexcharts/apexcharts.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/flatpickr/flatpickr.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/dashboard.js') ?>"></script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>