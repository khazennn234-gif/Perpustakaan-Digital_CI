<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $member = $this->db->table('members')
            ->where('email', 'nabila@example.com')
            ->get()
            ->getRowArray();

        if (! $member) {
            echo "Anggota dengan email tersebut tidak ditemukan. Ganti email di UserSeeder.\n";
            return;
        }

        $this->db->table('users')->insert([
            'member_id'    => $member['id'],
            'name'         => $member['name'],
            'email'        => $member['email'],
            'password_hash'=> password_hash('mahasiswa123', PASSWORD_DEFAULT),
            'role'         => 'mahasiswa',
        ]);

        $this->db->table('users')->insert([
            'member_id'     => null,
            'name'          => 'Administrator',
            'email'         => 'admin@ruangbaca.test',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role'          => 'admin',
        ]);
    }
}