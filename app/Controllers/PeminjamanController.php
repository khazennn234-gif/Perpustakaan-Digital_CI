<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\PeminjamanModel;
use App\Models\MemberModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class PeminjamanController extends BaseController
{
    private function sharedData(string $pageTitle, string $pageSubtitle): array
    {
        return [
            'title' => $pageTitle . ' | Ruang Baca',
            'pageTitle' => $pageTitle,
            'pageSubtitle' => $pageSubtitle,
            'activeMenu' => 'loans',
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

        $keyword = trim((string) $this->request->getGet('q'));

        $builder = db_connect()
            ->table('loans')
            ->select('loans.*, books.title AS book_title, members.name AS member_name')
            ->join('books', 'books.id = loans.book_id')
            ->join('members', 'members.id = loans.member_id');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('books.title', $keyword)
                ->orLike('members.name', $keyword)
                ->orLike('loans.status', $keyword)
                ->groupEnd();
        }

        $data = $this->sharedData(
            'Peminjaman',
            'Catat peminjaman dan pengembalian buku.'
        );

        $data['loans'] = $builder
            ->orderBy('loans.id', 'DESC')
            ->get()
            ->getResultArray();

        $data['keyword'] = $keyword;

        return view('peminjaman/index', $data);
    }

    public function createForm()
    {
        helper('form');

        return view('peminjaman/form', array_merge(
            $this->sharedData(
                'Tambah Peminjaman',
                'Pilih buku dan anggota yang meminjam.'
            ),
            [
                'loan' => [],
                'books' => (new BookModel())->orderBy('title')->findAll(),
                'members' => (new MemberModel())->orderBy('name')->findAll(),
                'formAction' => url_to('loans.store'),
                'submitLabel' => 'Simpan Peminjaman',
            ]
        ));
    }

    public function store()
    {
        if (! $this->validate($this->validationRules())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        if ($this->dateError()) {
            return redirect()->back()
                ->withInput()
                ->with('errors', [
                    'due_date' => 'Tanggal jatuh tempo harus sama dengan atau setelah tanggal pinjam.',
                ]);
        }

        $memberId = (int) $this->request->getPost('member_id');
        $bookId = (int) $this->request->getPost('book_id');
        $status = (string) $this->request->getPost('status');

        if ($status === 'dipinjam') {
            if ($this->hasDuplicateActiveLoan($memberId, $bookId)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', [
                        'book_id' => 'Anggota ini masih meminjam buku tersebut. Buku yang sama baru bisa dipinjam lagi setelah dikembalikan.',
                    ]);
            }

            if ($this->countActiveLoans($memberId) >= 3) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', [
                        'member_id' => 'Peminjaman ditolak. Anggota sudah mencapai batas maksimal 3 buku yang sedang dipinjam.',
                    ]);
            }
        }

        $db = db_connect();
        $db->transStart();

        if ($status === 'dipinjam' && ! $this->decreaseStock($bookId)) {
            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('errors', [
                    'book_id' => 'Stok buku habis. Pilih buku lain.',
                ]);
        }

        (new PeminjamanModel())->insert($this->loanInput());

        $db->transComplete();

        return redirect()
            ->to(url_to('loans.index'))
            ->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    public function editForm(int $id)
    {
        helper('form');

        $loan = (new PeminjamanModel())->find($id);

        if (! $loan) {
            throw PageNotFoundException::forPageNotFound(
                'Data peminjaman tidak ditemukan.'
            );
        }

        return view('peminjaman/form', array_merge(
            $this->sharedData(
                'Edit Peminjaman',
                'Perbarui data peminjaman atau status pengembalian.'
            ),
            [
                'loan' => $loan,
                'books' => (new BookModel())->orderBy('title')->findAll(),
                'members' => (new MemberModel())->orderBy('name')->findAll(),
                'formAction' => url_to('loans.update', $id),
                'submitLabel' => 'Simpan Perubahan',
            ]
        ));
    }

    public function update(int $id)
    {
        $loanModel = new PeminjamanModel();
        $oldLoan = $loanModel->find($id);

        if (! $oldLoan) {
            throw PageNotFoundException::forPageNotFound(
                'Data peminjaman tidak ditemukan.'
            );
        }

        if (! $this->validate($this->validationRules())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        if ($this->dateError()) {
            return redirect()->back()
                ->withInput()
                ->with('errors', [
                    'due_date' => 'Tanggal jatuh tempo harus sama dengan atau setelah tanggal pinjam.',
                ]);
        }

        $newMemberId = (int) $this->request->getPost('member_id');
        $newBookId = (int) $this->request->getPost('book_id');
        $newStatus = (string) $this->request->getPost('status');

        if ($newStatus === 'dipinjam') {
            if ($this->hasDuplicateActiveLoan($newMemberId, $newBookId, $id)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', [
                        'book_id' => 'Anggota ini masih meminjam buku tersebut. Buku yang sama baru bisa dipinjam lagi setelah dikembalikan.',
                    ]);
            }

            $needsNewActiveSlot =
                $oldLoan['status'] !== 'dipinjam'
                || (int) $oldLoan['member_id'] !== $newMemberId;

            if ($needsNewActiveSlot && $this->countActiveLoans($newMemberId) >= 3) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', [
                        'member_id' => 'Peminjaman ditolak. Anggota tersebut sudah mencapai batas maksimal 3 buku yang sedang dipinjam.',
                    ]);
            }
        }

        $db = db_connect();
        $db->transStart();

        // Kembalikan stok pinjaman lama jika masih aktif.
        if ($oldLoan['status'] === 'dipinjam') {
            $this->increaseStock((int) $oldLoan['book_id']);
        }

        // Kurangi stok pinjaman baru jika statusnya masih aktif.
        if ($newStatus === 'dipinjam' && ! $this->decreaseStock($newBookId)) {
            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('errors', [
                    'book_id' => 'Stok buku habis. Pilih buku lain.',
                ]);
        }

        $loanModel->update($id, $this->loanInput($oldLoan));

        $db->transComplete();

        return redirect()
            ->to(url_to('loans.index'))
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new PeminjamanModel();
        $loan = $model->find($id);

        if (! $loan) {
            throw PageNotFoundException::forPageNotFound(
                'Data peminjaman tidak ditemukan.'
            );
        }

        $db = db_connect();
        $db->transStart();

        // Stok dikembalikan jika catatan yang dihapus masih aktif.
        if ($loan['status'] === 'dipinjam') {
            $this->increaseStock((int) $loan['book_id']);
        }

        $model->delete($id);

        $db->transComplete();

        return redirect()
            ->to(url_to('loans.index'))
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    private function validationRules(): array
    {
        return [
            'book_id' => 'required|integer|is_not_unique[books.id]',
            'member_id' => 'required|integer|is_not_unique[members.id]',
            'loan_date' => 'required|valid_date[Y-m-d]',
            'due_date' => 'required|valid_date[Y-m-d]',
            'status' => 'required|in_list[dipinjam,dikembalikan]',
        ];
    }

    private function dateError(): bool
    {
        $loanDate = (string) $this->request->getPost('loan_date');
        $dueDate = (string) $this->request->getPost('due_date');

        return $dueDate < $loanDate;
    }

    private function loanInput(?array $oldLoan = null): array
    {
        $status = (string) $this->request->getPost('status');

        return [
            'book_id' => (int) $this->request->getPost('book_id'),
            'member_id' => (int) $this->request->getPost('member_id'),
            'loan_date' => $this->request->getPost('loan_date'),
            'due_date' => $this->request->getPost('due_date'),
            'status' => $status,
            'returned_at' => $status === 'dikembalikan'
                ? ($oldLoan['returned_at'] ?? date('Y-m-d'))
                : null,
        ];
    }

    private function countActiveLoans(int $memberId): int
    {
        return (new PeminjamanModel())
            ->where('member_id', $memberId)
            ->where('status', 'dipinjam')
            ->countAllResults();
    }

    private function hasDuplicateActiveLoan(
        int $memberId,
        int $bookId,
        ?int $excludeLoanId = null
    ): bool {
        $model = (new PeminjamanModel())
            ->where('member_id', $memberId)
            ->where('book_id', $bookId)
            ->where('status', 'dipinjam');

        if ($excludeLoanId !== null) {
            $model->where('id !=', $excludeLoanId);
        }

        return $model->first() !== null;
    }

    private function decreaseStock(int $bookId): bool
    {
        $db = db_connect();

        $db->table('books')
            ->where('id', $bookId)
            ->where('stock >', 0)
            ->set('stock', 'stock - 1', false)
            ->update();

        return $db->affectedRows() > 0;
    }

    private function increaseStock(int $bookId): void
    {
        db_connect()->table('books')
            ->where('id', $bookId)
            ->set('stock', 'stock + 1', false)
            ->update();
    }
}