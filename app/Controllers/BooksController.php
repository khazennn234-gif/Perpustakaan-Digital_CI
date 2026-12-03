<?php

namespace App\Controllers;

use App\Models\BookModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class BooksController extends BaseController
{
    private function sharedData(string $pageTitle, string $pageSubtitle): array
    {
        return [
            'title' => $pageTitle . ' | Ruang Baca',
            'pageTitle' => $pageTitle,
            'pageSubtitle' => $pageSubtitle,
            'activeMenu' => 'books',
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
                    ],
                ],
            ],
        ];
    }

    public function index()
    {
        helper('form');

        $model = new BookModel();
        $keyword = trim((string) $this->request->getGet('q'));

        if ($keyword !== '') {
            $model->groupStart()
                ->like('title', $keyword)
                ->orLike('author', $keyword)
                ->orLike('isbn', $keyword)
                ->groupEnd();
        }

        $data = $this->sharedData(
            'Koleksi Buku',
            'Kelola data buku dan jumlah stok perpustakaan.'
        );

        $data['books'] = $model->orderBy('id', 'DESC')->findAll();
        $data['keyword'] = $keyword;

        return view('books/index', $data);
    }

    public function createForm()
    {
        helper('form');

        return view('books/form', array_merge(
            $this->sharedData('Tambah Buku', 'Masukkan informasi buku baru.'),
            [
                'book' => [],
                'formAction' => url_to('books.create'),
                'submitLabel' => 'Simpan Buku',
            ]
        ));
    }

    public function create()
    {
        $rules = [
            // BUG-01/BUG-03: ISBN wajib unik dan maksimal 20 karakter
            // (sinkron dengan kolom VARCHAR(20) pada tabel books).
            'isbn' => 'permit_empty|is_unique[books.isbn]|max_length[20]',
            'title' => 'required|max_length[200]',
            'author' => 'required|max_length[150]',
            'category' => 'permit_empty|max_length[100]',
            'publication_year' => 'permit_empty|integer|greater_than[999]|less_than[2101]',
            'stock' => 'required|integer|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model = new BookModel();
        $model->insert($this->bookInput());

        return redirect()->to(url_to('books.index'))
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function editForm(int $id)
    {
        helper('form');

        $book = (new BookModel())->find($id);

        if (! $book) {
            throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
        }

        return view('books/form', array_merge(
            $this->sharedData('Edit Buku', 'Perbarui informasi buku.'),
            [
                'book' => $book,
                'formAction' => url_to('books.update', $id),
                'submitLabel' => 'Simpan Perubahan',
            ]
        ));
    }

    public function update(int $id)
    {
        $model = new BookModel();

        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
        }

        $rules = [
            // Saat edit, ISBN lama sendiri diabaikan saat cek duplikat.
            'isbn' => 'permit_empty|is_unique[books.isbn,id,' . $id . ']|max_length[20]',
            'title' => 'required|max_length[200]',
            'author' => 'required|max_length[150]',
            'category' => 'permit_empty|max_length[100]',
            'publication_year' => 'permit_empty|integer|greater_than[999]|less_than[2101]',
            'stock' => 'required|integer|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model->update($id, $this->bookInput());

        return redirect()->to(url_to('books.index'))
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new BookModel();

        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
        }

        $model->delete($id);

        return redirect()->to(url_to('books.index'))
            ->with('success', 'Buku berhasil dihapus.');
    }

    private function bookInput(): array
    {
        return [
            'isbn' => $this->request->getPost('isbn'),
            'title' => $this->request->getPost('title'),
            'author' => $this->request->getPost('author'),
            // BUG-04: field category boleh tidak dikirim; nilai null
            // menyebabkan error 500 (kolom NOT NULL), jadi dipaksa ''.
            'category' => $this->request->getPost('category') ?? '',
            'publication_year' => $this->request->getPost('publication_year') ?: null,
            'stock' => $this->request->getPost('stock'),
        ];
    }
}