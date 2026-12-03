<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        // Kalau sudah login, langsung arahkan sesuai role.
        if (session()->get('logged_in')) {
            return $this->redirectByRole();
        }

        return view('auth/login', [
            'title' => 'Masuk | Ruang Baca',
        ]);
    }

    public function login()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Masukkan email dan password dengan benar.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('email', trim((string) $this->request->getPost('email')))
            ->first();

        if (! $user || ! password_verify(
            (string) $this->request->getPost('password'),
            $user['password_hash']
        )) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email atau password salah.');
        }

        session()->regenerate();

        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'member_id' => $user['member_id'],
            'name'      => $user['name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ]);

        return $this->redirectByRole();
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(url_to('login.form'))
            ->with('success', 'Kamu berhasil keluar.');
    }

    private function redirectByRole()
    {
        if (session()->get('role') === 'admin') {
            return redirect()->to(url_to('dashboard'));
        }

        return redirect()->to(url_to('student.loans.index'));
    }
}