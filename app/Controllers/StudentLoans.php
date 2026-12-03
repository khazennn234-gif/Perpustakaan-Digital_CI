<?php

namespace App\Controllers;

class StudentLoans extends BaseController
{
    private const MAX_ACTIVE_LOANS = 3;
    private const LOAN_DAYS = 7;

    public function books()
    {
        $books = db_connect()
            ->table('books')
            ->orderBy('title', 'ASC')
            ->get()
            ->getResultArray();

        return view('student/books/index', [
            'title'       => 'Koleksi Buku',
            'pageTitle'   => 'Koleksi Buku',
            'pageSubtitle'=> 'Pilih buku yang ingin kamu pinjam.',
            'activeMenu'  => 'student-books',
            'books'       => $books,
        ]);
    }

    public function index()
    {
        $memberId = session()->get('member_id');

        if (! $memberId) {
            return redirect()->to(url_to('login.form'))
                ->with('error', 'Akun mahasiswa belum terhubung dengan data anggota.');
        }

        $loans = db_connect()
            ->table('loans')
            ->select('loans.*, books.title AS book_title, books.author AS book_author')
            ->join('books', 'books.id = loans.book_id')
            ->where('loans.member_id', $memberId)
            ->orderBy('loans.loan_date', 'DESC')
            ->get()
            ->getResultArray();

        $activeLoans = db_connect()
            ->table('loans')
            ->where('member_id', $memberId)
            ->where('status', 'dipinjam')
            ->countAllResults();

        return view('student/loans/index', [
            'title'        => 'Peminjaman Saya',
            'pageTitle'    => 'Peminjaman Saya',
            'pageSubtitle' => 'Lihat status dan batas peminjaman buku.',
            'activeMenu'   => 'student-loans',
            'loans'        => $loans,
            'activeLoans'  => $activeLoans,
            'maxLoans'     => self::MAX_ACTIVE_LOANS,
        ]);
    }

    public function store()
    {
        $memberId = session()->get('member_id');

        if (! $memberId) {
            return redirect()->to(url_to('login.form'))
                ->with('error', 'Akun mahasiswa belum terhubung dengan data anggota.');
        }

        $bookId = (int) $this->request->getPost('book_id');

        if ($bookId < 1) {
            return redirect()->to(url_to('student.books.index'))
                ->with('error', 'Buku yang dipilih tidak valid.');
        }

        $db = db_connect();
        $db->transBegin();

        // Kunci baris anggota agar dua pengajuan bersamaan tidak melewati batas pinjaman.
        $db->query(
            'SELECT id FROM members WHERE id = ? FOR UPDATE',
            [$memberId]
        );

        $activeLoans = $db->table('loans')
            ->where('member_id', $memberId)
            ->where('status', 'dipinjam')
            ->countAllResults();

        if ($activeLoans >= self::MAX_ACTIVE_LOANS) {
            $db->transRollback();

            return redirect()->to(url_to('student.books.index'))
                ->with('error', 'Batas maksimal peminjaman adalah 3 buku. Kembalikan buku terlebih dahulu.');
        }

        $duplicateLoan = $db->table('loans')
            ->where('member_id', $memberId)
            ->where('book_id', $bookId)
            ->where('status', 'dipinjam')
            ->countAllResults();

        if ($duplicateLoan > 0) {
            $db->transRollback();

            return redirect()->to(url_to('student.books.index'))
                ->with('error', 'Kamu masih meminjam buku yang sama dan belum mengembalikannya.');
        }

        // Kunci dan periksa stok buku.
        $book = $db->query(
            'SELECT id, stock FROM books WHERE id = ? FOR UPDATE',
            [$bookId]
        )->getRowArray();

        if (! $book) {
            $db->transRollback();

            return redirect()->to(url_to('student.books.index'))
                ->with('error', 'Buku tidak ditemukan.');
        }

        if ((int) $book['stock'] < 1) {
            $db->transRollback();

            return redirect()->to(url_to('student.books.index'))
                ->with('error', 'Stok buku sedang habis.');
        }

        $loanDate = date('Y-m-d');
        $dueDate  = date('Y-m-d', strtotime('+' . self::LOAN_DAYS . ' days'));

        $db->table('loans')->insert([
            'book_id'    => $bookId,
            'member_id'  => $memberId,
            'loan_date'  => $loanDate,
            'due_date'   => $dueDate,
            'returned_at'=> null,
            'status'     => 'dipinjam',
        ]);

        // Kurangi stok satu buku.
        $db->table('books')
            ->where('id', $bookId)
            ->update([
                'stock' => (int) $book['stock'] - 1,
            ]);

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->to(url_to('student.books.index'))
                ->with('error', 'Peminjaman gagal disimpan. Silakan coba lagi.');
        }

        $db->transCommit();

        return redirect()->to(url_to('student.loans.index'))
            ->with('success', 'Pengajuan peminjaman berhasil. Batas pengembalian: ' . $dueDate);
    }
}