<?php

namespace App\Controllers;

use App\Models\MemberModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class MemberController extends BaseController
{
    private function sharedData(string $pageTitle, string $pageSubtitle): array
    {
        return [
            'title' => $pageTitle . ' | Ruang Baca',
            'pageTitle' => $pageTitle,
            'pageSubtitle' => $pageSubtitle,
            'activeMenu' => 'members',
            'adminName' => 'Administrator',
            'adminEmail' => 'admin@email.com',

            'menuItems' => [
                [
                    'group' => 'Menu',
                    'items' => [
                        [
                            'key' => 'dashboard',
                            'label' => 'Dashboard',
                            'icon' => 'bi-grid-fill',
                            'route' => 'dashboard',
                        ],
                    ],
                ],
                [
                    'group' => 'Perpustakaan',
                    'items' => [
                        [
                            'key' => 'books',
                            'label' => 'Koleksi Buku',
                            'icon' => 'bi-book',
                            'route' => 'books.index',
                        ],
                        [
                            'key' => 'members',
                            'label' => 'Anggota',
                            'icon' => 'bi-people',
                            'route' => 'member.index',
                        ],
                        [
                            'key' => 'loans',
                            'label' => 'Peminjaman',
                            'icon' => 'bi-arrow-left-right',
                            'route' => 'loans.index',
                        ],
                    ],
                ],
            ],
        ];
    }

    public function index()
    {
        helper('form');

        $model = new MemberModel();
        $keyword = trim((string) $this->request->getGet('q'));

        if ($keyword !== '') {
            $model->groupStart()
                ->like('name', $keyword)
                ->orLike('email', $keyword)
                ->orLike('phone_number', $keyword)
                ->groupEnd();
        }

        $data = $this->sharedData(
            'Anggota Perpustakaan',
            'Kelola data anggota perpustakaan.'
        );

        $data['members'] = $model
            ->orderBy('id', 'DESC')
            ->findAll();

        $data['keyword'] = $keyword;

        return view('members/index', $data);
    }

    public function createForm()
    {
        helper('form');

        return view('members/form', array_merge(
            $this->sharedData(
                'Tambah Anggota',
                'Masukkan informasi anggota baru.'
            ),
            [
                'member' => [],
                'formAction' => url_to('member.store'),
                'submitLabel' => 'Simpan Anggota',
            ]
        ));
    }

    public function store()
    {
        $rules = [
            // BUG-02/BUG-05: email wajib unik & panjang maksimal 100
            // (sinkron dengan kolom VARCHAR(100) pada tabel members).
            'name' => 'required|max_length[100]',
            'email' => 'required|valid_email|max_length[100]|is_unique[members.email]',
            'phone_number' => 'required|max_length[20]',
            'address' => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        (new MemberModel())->insert($this->memberInput());

        return redirect()
            ->to(url_to('member.index'))
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function editForm(int $id)
    {
        helper('form');

        $member = (new MemberModel())->find($id);

        if (! $member) {
            throw PageNotFoundException::forPageNotFound(
                'Anggota tidak ditemukan.'
            );
        }

        return view('members/form', array_merge(
            $this->sharedData(
                'Edit Anggota',
                'Perbarui informasi anggota.'
            ),
            [
                'member' => $member,
                'formAction' => url_to('member.update', $id),
                'submitLabel' => 'Simpan Perubahan',
            ]
        ));
    }

    public function update(int $id)
    {
        $model = new MemberModel();

        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound(
                'Anggota tidak ditemukan.'
            );
        }

        $rules = [
            'name' => 'required|max_length[100]',
            // Saat edit, email lama sendiri diabaikan saat cek duplikat.
            'email' => 'required|valid_email|max_length[100]|is_unique[members.email,id,' . $id . ']',
            'phone_number' => 'required|max_length[20]',
            'address' => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model->update($id, $this->memberInput());

        return redirect()
            ->to(url_to('member.index'))
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new MemberModel();

        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound(
                'Anggota tidak ditemukan.'
            );
        }

        $model->delete($id);

        return redirect()
            ->to(url_to('member.index'))
            ->with('success', 'Anggota berhasil dihapus.');
    }

    private function memberInput(): array
    {
        return [
            'name' => trim((string) $this->request->getPost('name')),
            // BUG-05: email kolom NOT NULL; nilai null (field tidak dikirim
            // atau kosong) membuat insert gagal 500. Kini divalikasi 'required'.
            'email' => trim((string) $this->request->getPost('email')),
            'phone_number' => trim(
                (string) $this->request->getPost('phone_number')
            ),
            'address' => $this->request->getPost('address') ?: null,
        ];
    }
}