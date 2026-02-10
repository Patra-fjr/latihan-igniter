<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMenu extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id_menu' => [
            'type'           => 'VARCHAR',
            'constraint'     => '10',
        ],
        'id_kategori' => [
            'type'           => 'VARCHAR',
            'constraint'     => '10',
        ],
        'nama_menu' => [
            'type'           => 'VARCHAR',
            'constraint'     => '255',
        ],
        'harga' => [
            'type'           => 'DECIMAL',
            'constraint'     => '10,2',
        ],
        'status_menu' => [
            'type'           => 'VARCHAR',
            'constraint'     => '255',
        ],
        'gambar' => [
            'type'           => 'VARCHAR',
            'constraint'     => '255',
        ],
        'deskripsi' => [
            'type'           => 'VARCHAR',
            'constraint'     => '255',
        ],
        'created_at' => [
            'type'           => 'TIMESTAMP',
            'null'           => true,
        ],
    ]);
    
    $this->forge->addKey('id_menu', true);
    $this->forge->createTable('menu');
}

public function down()
{
    $this->forge->dropTable('menu');
}
}
