<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Pengujian regresi untuk bug validasi data yang tercatat di
 * docs/bug-analysis.md (BUG-01 s/d BUG-05).
 *
 * Semua skenario dijalankan pada SQLite in-memory melalui konfigurasi
 * grup "tests", sehingga aman dijalankan di GitHub Actions.
 *
 * @internal
 */
final class DataValidationTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    /**
     * null = jalankan seluruh migrasi (termasuk namespace App)
     * pada database uji SQLite in-memory.
     */
    protected $namespace = null;

    /**
     * Sesi minimal agar lolos filter role:admin.
     */
    private function sesiAdmin(): array
    {
        return [
            'logged_in' => true,
            'user_id'   => 1,
            'member_id' => null,
            'name'      => 'Administrator',
            'email'     => 'admin@ruangbaca.test',
            'role'      => 'admin',
        ];
    }

    private function bukuValid(array $override = []): array
    {
        return array_merge([
            'isbn'             => '9780000000010',
            'title'            => 'Buku Valid',
            'author'           => 'Penulis Tes',
            'category'         => 'Novel',
            'publication_year' => '2024',
            'stock'            => '2',
        ], $override);
    }

    private function insertBuku(array $data): int
    {
        db_connect()->table('books')->insert(array_merge([
            'isbn'      => null,
            'title'     => 'Buku Awal',
            'author'    => 'Penulis',
            'category'  => 'Novel',
            'stock'     => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ], $data));

        return (int) db_connect()->insertID();
    }

    private function insertAnggota(array $data): int
    {
        // Tabel members tidak memiliki kolom timestamp (lihat migrasi Member).
        db_connect()->table('members')->insert(array_merge([
            'name'         => 'Anggota Awal',
            'email'        => 'anggota.awal@example.com',
            'phone_number' => '081234567890',
            'address'      => null,
        ], $data));

        return (int) db_connect()->insertID();
    }

    // ---------------------------------------------------------------
    // BUG-01: ISBN duplikat diterima sistem
    // ---------------------------------------------------------------

    public function testIsbnDuplikatDitolak(): void
    {
        $this->insertBuku([
            'isbn'  => '9786020324784',
            'title' => 'Laut Bercerita',
        ]);

        $response = $this->withSession($this->sesiAdmin())->post(
            'books',
            $this->bukuValid([
                'isbn'  => '9786020324784',
                'title' => 'Buku Duplikat ISBN',
            ])
        );

        $response->assertRedirect();
        $response->assertSessionHas('errors');
        $this->dontSeeInDatabase('books', ['title' => 'Buku Duplikat ISBN']);
        $this->dontSeeInDatabase('books', ['isbn' => '9786020324784', 'title' => 'Buku Duplikat ISBN']);
    }

    public function testEditBukuDenganIsbnSamaSendiriTetapBoleh(): void
    {
        $bookId = $this->insertBuku([
            'isbn'  => '9786020324784',
            'title' => 'Laut Bercerita',
        ]);

        $response = $this->withSession($this->sesiAdmin())->post(
            'books/update/' . $bookId,
            $this->bukuValid([
                'isbn'  => '9786020324784',
                'title' => 'Laut Bercerita Edisi Revisi',
            ])
        );

        $response->assertRedirect();
        $this->seeInDatabase('books', [
            'id'    => $bookId,
            'title' => 'Laut Bercerita Edisi Revisi',
        ]);
    }

    // ---------------------------------------------------------------
    // BUG-03: ISBN > 20 karakter diterima lalu terpotong diam-diam
    // ---------------------------------------------------------------

    public function testIsbnLebihDariDuaPuluhKarakterDitolak(): void
    {
        $response = $this->withSession($this->sesiAdmin())->post(
            'books',
            $this->bukuValid([
                'isbn'  => '1234567890123456789012345',
                'title' => 'Buku ISBN Panjang',
            ])
        );

        $response->assertRedirect();
        $response->assertSessionHas('errors');
        $this->dontSeeInDatabase('books', ['title' => 'Buku ISBN Panjang']);
    }

    // ---------------------------------------------------------------
    // BUG-04: field category tidak dikirim -> error 500
    // ---------------------------------------------------------------

    public function testKategoriTidakDikirimTidakMenyebabkanError(): void
    {
        $response = $this->withSession($this->sesiAdmin())->post('books', [
            'isbn'   => '9780000000020',
            'title'  => 'Buku Tanpa Kategori',
            'author' => 'Penulis Tes',
            'stock'  => '1',
            // field "category" sengaja tidak dikirim
        ]);

        $response->assertRedirect();
        $this->seeInDatabase('books', [
            'title'    => 'Buku Tanpa Kategori',
            'category' => '',
        ]);
    }

    public function testBukuBaruValidTersimpan(): void
    {
        $response = $this->withSession($this->sesiAdmin())->post(
            'books',
            $this->bukuValid()
        );

        $response->assertRedirect();
        $this->seeInDatabase('books', ['isbn' => '9780000000010', 'title' => 'Buku Valid']);
    }

    // ---------------------------------------------------------------
    // BUG-02: email anggota duplikat diterima sistem
    // ---------------------------------------------------------------

    public function testEmailAnggotaDuplikatDitolak(): void
    {
        $this->insertAnggota(['email' => 'nabila@example.com']);

        $response = $this->withSession($this->sesiAdmin())->post('member', [
            'name'         => 'Nabila Dua',
            'email'        => 'nabila@example.com',
            'phone_number' => '081234567891',
            'address'      => 'Palu',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('errors');
        $this->dontSeeInDatabase('members', ['name' => 'Nabila Dua']);
    }

    // ---------------------------------------------------------------
    // BUG-05: email kosong -> error 500 (NULL ke kolom NOT NULL)
    // ---------------------------------------------------------------

    public function testEmailKosongDitolakDenganPesanValidasi(): void
    {
        $response = $this->withSession($this->sesiAdmin())->post('member', [
            'name'         => 'Tanpa Email',
            'email'        => '',
            'phone_number' => '0811111111',
            'address'      => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('errors');
        $this->dontSeeInDatabase('members', ['name' => 'Tanpa Email']);
    }

    public function testAnggotaBaruValidTersimpan(): void
    {
        $response = $this->withSession($this->sesiAdmin())->post('member', [
            'name'         => 'Anggota Baru',
            'email'        => 'baru@example.com',
            'phone_number' => '081200000001',
            'address'      => 'Palu',
        ]);

        $response->assertRedirect();
        $this->seeInDatabase('members', ['email' => 'baru@example.com']);
    }

    // ---------------------------------------------------------------
    // Regresi: logika peminjaman (stok habis ditolak, stok berkurang)
    // ---------------------------------------------------------------

    public function testPeminjamanBukuStokNolDitolak(): void
    {
        $bookId   = $this->insertBuku(['isbn' => '9780000000030', 'title' => 'Buku Stok Nol', 'stock' => 0]);
        $memberId = $this->insertAnggota([]);

        $response = $this->withSession($this->sesiAdmin())->post('loans', [
            'book_id'   => (string) $bookId,
            'member_id' => (string) $memberId,
            'loan_date' => '2026-12-03',
            'due_date'  => '2026-12-10',
            'status'    => 'dipinjam',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('errors');
        $this->dontSeeInDatabase('loans', ['book_id' => $bookId, 'status' => 'dipinjam']);
    }

    public function testPeminjamanValidMengurangiStok(): void
    {
        $bookId   = $this->insertBuku(['isbn' => '9780000000040', 'title' => 'Buku Dipinjam', 'stock' => 2]);
        $memberId = $this->insertAnggota([]);

        $response = $this->withSession($this->sesiAdmin())->post('loans', [
            'book_id'   => (string) $bookId,
            'member_id' => (string) $memberId,
            'loan_date' => '2026-12-03',
            'due_date'  => '2026-12-10',
            'status'    => 'dipinjam',
        ]);

        $response->assertRedirect();
        $this->seeInDatabase('loans', ['book_id' => $bookId, 'status' => 'dipinjam']);
        $this->seeInDatabase('books', ['id' => $bookId, 'stock' => 1]);
    }
}
