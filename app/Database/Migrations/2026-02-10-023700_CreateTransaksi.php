<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransaksi extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id_transaksi' => [
            'type'           => 'VARCHAR',
            'constraint'     => '10',
        ],
        'id_order' => [
            'type'           => 'VARCHAR',
            'constraint'     => '100',
        ],
        'id_admin' => [
            'type'           => 'VARCHAR',
            'constraint'     => '10',
        ],
        'tanggal_transaksi' => [
            'type'           => 'DATE',
        ],
        'waktu_transaksi' => [
            'type'           => 'TIME',
        ],
        'metode_transaksi' => [
            'type'           => 'ENUM',
            'constraint'     => ['Tunai', 'Transfer'],
            'default'        => 'Tunai',
        ],
        'status_transaksi' => [
            'type'           => 'ENUM',
            'constraint'     => ['Selesai', 'Belum Bayar'],
            'default'        => 'Belum Bayar',
        ],
    ]);
    
    $this->forge->addKey('id_transaksi', true);
    $this->forge->createTable('transaksi');
}

public function down()
{
    $this->forge->dropTable('transaksi');
}
}
