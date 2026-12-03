<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Belum login: arahkan ke halaman login.
        if (! session()->get('logged_in')) {
            return redirect()->to(url_to('login.form'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $roleYangDiizinkan = $arguments[0] ?? null;
        $rolePengguna = session()->get('role');

        // Role tidak cocok: arahkan ke halaman sesuai role pengguna.
        if ($rolePengguna !== $roleYangDiizinkan) {
            if ($rolePengguna === 'admin') {
                return redirect()->to(url_to('dashboard'));
            }

            return redirect()->to(url_to('student.loans.index'));
        }

        // Mahasiswa harus terhubung dengan data anggota.
        if ($rolePengguna === 'mahasiswa' && ! session()->get('member_id')) {
            session()->destroy();

            return redirect()->to(url_to('login.form'))
                ->with('error', 'Akun mahasiswa belum terhubung dengan data anggota.');
        }
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak perlu tindakan setelah halaman dimuat.
    }
}