<?php
$role = session()->get('role');

$isAdmin = $role === 'admin';
$isMahasiswa = $role === 'mahasiswa';

$searchRoute = $isMahasiswa
    ? 'student.books.index'
    : 'books.index';

$homeRoute = $isMahasiswa
    ? 'student.loans.index'
    : 'dashboard';

$displayName = session()->get('name') ?? ($isAdmin ? 'Administrator' : 'Mahasiswa');
$displayEmail = session()->get('email') ?? '';
?>

<header class="navbar-custom">
    <div class="navbar-left">
        <button
            class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
            id="desktop-sidebar-toggle"
            aria-label="Kecilkan navigasi"
            type="button"
        >
            <i class="bi bi-chevron-bar-left"></i>
        </button>

        <button
            class="sidebar-toggle-btn me-2"
            id="sidebar-toggle"
            aria-label="Buka navigasi"
            type="button"
        >
            <i class="bi bi-list"></i>
        </button>

        <?php if ($isAdmin): ?>
            <div class="dropdown ms-2">
                <button
                    class="btn-quick-action dropdown-toggle"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah</span>
                </button>

                <ul class="dropdown-menu dropdown-menu-quick-action">
                    <li><h6 class="dropdown-header">Aksi cepat</h6></li>
                    <li>
                        <a class="dropdown-item" href="<?= url_to('books.index') ?>">
                            <i class="bi bi-book me-2"></i>Kelola buku
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?= url_to('member.index') ?>">
                            <i class="bi bi-person-plus me-2"></i>Kelola anggota
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?= url_to('loans.index') ?>">
                            <i class="bi bi-arrow-left-right me-2"></i>Kelola peminjaman
                        </a>
                    </li>
                </ul>
            </div>
        <?php elseif ($isMahasiswa): ?>
            <a href="<?= url_to('student.books.index') ?>" class="btn-quick-action ms-2 text-decoration-none">
                <i class="bi bi-book"></i>
                <span>Lihat Buku</span>
            </a>
        <?php endif ?>
    </div>

    <form
        class="navbar-search-wrapper"
        action="<?= url_to($searchRoute) ?>"
        method="get"
        role="search"
    >
        <input
            type="search"
            class="navbar-search-input"
            name="q"
            placeholder="Cari judul atau penulis..."
            aria-label="Cari buku"
            value="<?= esc(service('request')->getGet('q') ?? '') ?>"
        >
        <button class="navbar-search-btn" type="submit" aria-label="Cari">
            <i class="bi bi-search"></i>
        </button>
    </form>

    <div class="navbar-actions">
        <button
            class="navbar-action-btn me-1"
            aria-label="Layar penuh"
            id="btn-fullscreen"
            type="button"
        >
            <i class="bi bi-arrows-fullscreen"></i>
        </button>

        <div class="dropdown ms-2">
            <button
                class="navbar-profile-btn dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
            >
                <span class="navbar-profile-img d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle">
                    <i class="bi bi-person-fill"></i>
                </span>
                <span class="navbar-profile-name d-none d-md-inline">
                    <?= esc($displayName) ?>
                </span>
                <i class="bi bi-chevron-down navbar-profile-caret"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile">
                <li>
                    <h6 class="dropdown-header">
                        <?= esc($displayEmail) ?>
                        <br>
                        <small><?= esc(ucfirst($role ?? '')) ?></small>
                    </h6>
                </li>

                <li>
                    <a class="dropdown-item" href="<?= url_to($homeRoute) ?>">
                        <i class="bi bi-house me-2"></i>
                        <?= $isMahasiswa ? 'Peminjaman Saya' : 'Dashboard' ?>
                    </a>
                </li>

                <?php if ($isMahasiswa): ?>
                    <li>
                        <a class="dropdown-item" href="<?= url_to('student.books.index') ?>">
                            <i class="bi bi-book me-2"></i>Koleksi Buku
                        </a>
                    </li>
                <?php endif ?>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form action="<?= url_to('logout') ?>" method="post">
                        <?= csrf_field() ?>
                        <button class="dropdown-item" type="submit">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>