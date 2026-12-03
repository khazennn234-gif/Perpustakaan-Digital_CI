<?php
$role = session()->get('role');

if ($role === 'admin') {
    $navigation = [
        [
            'group' => 'Menu',
            'items' => [
                [
                    'key'   => 'dashboard',
                    'label' => 'Dashboard',
                    'icon'  => 'bi-grid-fill',
                    'route' => 'dashboard',
                ],
            ],
        ],
        [
            'group' => 'Perpustakaan',
            'items' => [
                [
                    'key'   => 'books',
                    'label' => 'Koleksi Buku',
                    'icon'  => 'bi-book',
                    'route' => 'books.index',
                ],
                [
                    'key'   => 'member',
                    'label' => 'Anggota',
                    'icon'  => 'bi-people',
                    'route' => 'member.index',
                ],
                [
                    'key'   => 'loans',
                    'label' => 'Peminjaman',
                    'icon'  => 'bi-arrow-left-right',
                    'route' => 'loans.index',
                ],
            ],
        ],
    ];

    $brandRoute = 'dashboard';
} elseif ($role === 'mahasiswa') {
    $navigation = [
        [
            'group' => 'Layanan Mahasiswa',
            'items' => [
                [
                    'key'   => 'student-books',
                    'label' => 'Koleksi Buku',
                    'icon'  => 'bi-book',
                    'route' => 'student.books.index',
                ],
                [
                    'key'   => 'student-loans',
                    'label' => 'Peminjaman Saya',
                    'icon'  => 'bi-arrow-left-right',
                    'route' => 'student.loans.index',
                ],
            ],
        ],
    ];

    $brandRoute = 'student.loans.index';
} else {
    $navigation = [];
    $brandRoute = 'login.form';
}
?>

<aside class="sidebar-wrapper" id="sidebar">
    <a href="<?= url_to($brandRoute) ?>" class="sidebar-brand">
        <i class="bi bi-asterisk"></i>
        <span>Ruang Baca</span>
    </a>

    <div class="flex-grow-1 overflow-y-auto">
        <?php foreach ($navigation as $group): ?>
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">
                    <?= esc($group['group']) ?>
                </div>

                <ul class="sidebar-menu-list">
                    <?php foreach ($group['items'] as $item): ?>
                        <?php $active = ($activeMenu ?? '') === $item['key']; ?>

                        <li class="sidebar-menu-item">
                            <a
                                href="<?= url_to($item['route']) ?>"
                                class="sidebar-menu-link <?= $active ? 'active' : '' ?>"
                                <?= $active ? 'aria-current="page"' : '' ?>
                                title="<?= esc($item['label']) ?>"
                            >
                                <i class="bi <?= esc($item['icon']) ?>"></i>
                                <span><?= esc($item['label']) ?></span>
                            </a>
                        </li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endforeach ?>
    </div>

    <div class="sidebar-profile">
        <div class="sidebar-profile-img d-flex align-items-center justify-content-center bg-success text-white rounded-circle">
            <i class="bi bi-person-fill"></i>
        </div>

        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">
                <?= esc(session()->get('name') ?? 'Pengguna') ?>
            </div>
            <div class="sidebar-profile-email">
                <?= esc(session()->get('email') ?? '') ?>
            </div>
        </div>

        <?php if (session()->get('logged_in')): ?>
            <form action="<?= url_to('logout') ?>" method="post" class="ms-auto">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-light" title="Keluar">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        <?php endif ?>
    </div>
</aside>