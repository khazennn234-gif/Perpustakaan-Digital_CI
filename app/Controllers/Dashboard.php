<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index(): string
    {
        return view('dashboard/index', [
            'title' => 'Dashboard | Ruang Baca',
            'activeMenu' => 'dashboard',
            'pageTitle' => 'Dashboard',
            'pageSubtitle' => 'Ringkasan aktivitas perpustakaan hari ini.',
            'adminName' => 'Administrator',
            'adminEmail' => 'admin@email.com',
        ]);
    }
}
