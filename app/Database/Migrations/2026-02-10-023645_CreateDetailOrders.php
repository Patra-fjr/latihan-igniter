<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailOrders extends Migration  // Ganti ini (tambah 's')
{
    public function up()
    {
        $this->forge->addField([
            'id_detailorder' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_order' => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'id_menu' => [
                'type'           => 'VARCHAR',
                'constraint'     => '10',
            ],
            'quantity' => [
                'type'           => 'INT',
                'constraint'     => 11,
            ],
            'subtotal' => [
                'type'           => 'DECIMAL',
                'constraint'     => '10,2',
            ],
        ]);
        
        $this->forge->addKey('id_detailorder', true);
        $this->forge->createTable('detail_orders');  // Ganti ini (tambah 's')
    }

    public function down()
    {
        $this->forge->dropTable('detail_orders');  // Ganti ini (tambah 's')
    }
}