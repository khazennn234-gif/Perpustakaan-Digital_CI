<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LibrarySeeder extends Seeder
{
    public function run()
    {
        $bookSamples = [
            [
                'isbn' => '9786020324784',
                'title' => 'Laut Bercerita',
                'author' => 'Leila S. Chudori',
                'category' => 'Novel',
                'publication_year' => 2017,
                'stock' => 5,
            ],
            [
                'isbn' => '9786020633177',
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'category' => 'Pengembangan Diri',
                'publication_year' => 2018,
                'stock' => 4,
            ],
            [
                'isbn' => '9789799731234',
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'category' => 'Sastra',
                'publication_year' => 1980,
                'stock' => 3,
            ],
            [
                'isbn' => '9786020651929',
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'category' => 'Pengembangan Diri',
                'publication_year' => 2018,
                'stock' => 6,
            ],
            [
                'isbn' => '9786020332959',
                'title' => 'Pulang',
                'author' => 'Tere Liye',
                'category' => 'Novel',
                'publication_year' => 2015,
                'stock' => 2,
            ],
        ];

        foreach ($bookSamples as $book) {
            $exists = $this->db->table('books')
                ->where('isbn', $book['isbn'])
                ->countAllResults();

            if ($exists === 0) {
                $this->db->table('books')->insert($book);
            }
        }

        $memberSamples = [
            [
                'name' => 'Nabila',
                'email' => 'nabila@example.com',
                'phone_number' => '081234567801',
                'address' => 'Palu Barat',
            ],
            [
                'name' => 'Rizky Pratama',
                'email' => 'rizky@example.com',
                'phone_number' => '081234567802',
                'address' => 'Sigi',
            ],
            [
                'name' => 'Ayu Lestari',
                'email' => 'ayu@example.com',
                'phone_number' => '081234567803',
                'address' => 'Palu Utara',
            ],
            [
                'name' => 'Fajar Ramadhan',
                'email' => 'fajar@example.com',
                'phone_number' => '081234567804',
                'address' => 'Palu Timur',
            ],
            [
                'name' => 'Dewi Anggraini',
                'email' => 'dewi@example.com',
                'phone_number' => '081234567805',
                'address' => 'Palu Selatan',
            ],
        ];

        foreach ($memberSamples as $member) {
            $exists = $this->db->table('members')
                ->where('email', $member['email'])
                ->countAllResults();

            if ($exists === 0) {
                $this->db->table('members')->insert($member);
            }
        }

        $books = $this->db->table('books')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $members = $this->db->table('members')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($books) || empty($members)) {
            return;
        }

        $today = date('Y-m-d');

        // Tambahkan satu contoh peminjaman aktif jika stok tersedia.
        $activeBook = null;

        foreach ($books as $book) {
            if ((int) $book['stock'] > 0) {
                $activeBook = $book;
                break;
            }
        }

        if ($activeBook !== null) {
            $activeMember = $members[0];

            $duplicateActiveLoan = $this->db->table('loans')
                ->where('book_id', $activeBook['id'])
                ->where('member_id', $activeMember['id'])
                ->where('status', 'dipinjam')
                ->countAllResults();

            $memberLoanCount = $this->db->table('loans')
                ->where('member_id', $activeMember['id'])
                ->where('status', 'dipinjam')
                ->countAllResults();

            if ($duplicateActiveLoan === 0 && $memberLoanCount < 3) {
                $this->db->table('loans')->insert([
                    'book_id' => $activeBook['id'],
                    'member_id' => $activeMember['id'],
                    'loan_date' => date('Y-m-d', strtotime('-2 days')),
                    'due_date' => date('Y-m-d', strtotime('+5 days')),
                    'returned_at' => null,
                    'status' => 'dipinjam',
                ]);

                $this->db->table('books')
                    ->where('id', $activeBook['id'])
                    ->where('stock >', 0)
                    ->set('stock', 'stock - 1', false)
                    ->update();
            }
        }

        // Tambahkan satu contoh peminjaman yang sudah dikembalikan.
        if (count($books) > 1 && count($members) > 1) {
            $returnedBook = $books[1];
            $returnedMember = $members[1];

            $duplicateReturnedLoan = $this->db->table('loans')
                ->where('book_id', $returnedBook['id'])
                ->where('member_id', $returnedMember['id'])
                ->where('status', 'dikembalikan')
                ->countAllResults();

            if ($duplicateReturnedLoan === 0) {
                $this->db->table('loans')->insert([
                    'book_id' => $returnedBook['id'],
                    'member_id' => $returnedMember['id'],
                    'loan_date' => date('Y-m-d', strtotime('-14 days')),
                    'due_date' => date('Y-m-d', strtotime('-7 days')),
                    'returned_at' => date('Y-m-d', strtotime('-8 days')),
                    'status' => 'dikembalikan',
                ]);
            }
        }
    }
}