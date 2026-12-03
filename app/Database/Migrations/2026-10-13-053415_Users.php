<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Users extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id' => [
            'type'           => 'INT',
            'constraint'     => 11,
            'unsigned'       => true,
            'auto_increment' => true,
        ],
        'member_id' => [
            'type'       => 'INT',
            'constraint' => 11,
            'unsigned'   => true,
            'null'       => true,
        ],
        'name' => [
            'type'       => 'VARCHAR',
            'constraint' => 100,
        ],
        'email' => [
            'type'       => 'VARCHAR',
            'constraint' => 150,
        ],
        'password_hash' => [
            'type'       => 'VARCHAR',
            'constraint' => 255,
        ],
        'role' => [
            'type'       => 'VARCHAR',
            'constraint' => 20,
            'default'    => 'mahasiswa',
        ],
        'created_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
        'updated_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
    ]);

    $this->forge->addKey('id', true);
    $this->forge->addUniqueKey('email');
    $this->forge->addForeignKey(
        'member_id', // kolom di tabel users
        'members',   // tabel tujuan
        'id',        // primary key di tabel members
        'SET NULL',
        'CASCADE'
    );
    $this->forge->createTable('users');
}

public function down()
{
    $this->forge->dropTable('users');
}

}
