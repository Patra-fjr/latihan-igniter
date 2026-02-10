<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAllForeignKeys extends Migration
{
    public function up()
    {
        // Foreign key dari menu ke kategori
        $this->db->query('ALTER TABLE menu ADD CONSTRAINT fk_menu_kategori FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE CASCADE ON UPDATE CASCADE');

        // Foreign key dari order ke meja
        $this->db->query('ALTER TABLE `order` ADD CONSTRAINT fk_order_meja FOREIGN KEY (id_meja) REFERENCES meja(id_meja) ON DELETE CASCADE ON UPDATE CASCADE');

        // Foreign key dari detail_orders ke order
        $this->db->query('ALTER TABLE detail_orders ADD CONSTRAINT fk_detail_order FOREIGN KEY (id_order) REFERENCES `order`(id_order) ON DELETE CASCADE ON UPDATE CASCADE');

        // Foreign key dari detail_orders ke menu
        $this->db->query('ALTER TABLE detail_orders ADD CONSTRAINT fk_detail_menu FOREIGN KEY (id_menu) REFERENCES menu(id_menu) ON DELETE CASCADE ON UPDATE CASCADE');

        // Foreign key dari transaksi ke order
        $this->db->query('ALTER TABLE transaksi ADD CONSTRAINT fk_transaksi_order FOREIGN KEY (id_order) REFERENCES `order`(id_order) ON DELETE CASCADE ON UPDATE CASCADE');

        // Foreign key dari transaksi ke admin
        $this->db->query('ALTER TABLE transaksi ADD CONSTRAINT fk_transaksi_admin FOREIGN KEY (id_admin) REFERENCES admin(id_admin) ON DELETE CASCADE ON UPDATE CASCADE');
    }

    public function down()
    {
        // Drop semua foreign key
        $this->db->query('ALTER TABLE menu DROP FOREIGN KEY fk_menu_kategori');
        $this->db->query('ALTER TABLE `order` DROP FOREIGN KEY fk_order_meja');
        $this->db->query('ALTER TABLE detail_orders DROP FOREIGN KEY fk_detail_order');
        $this->db->query('ALTER TABLE detail_orders DROP FOREIGN KEY fk_detail_menu');
        $this->db->query('ALTER TABLE transaksi DROP FOREIGN KEY fk_transaksi_order');
        $this->db->query('ALTER TABLE transaksi DROP FOREIGN KEY fk_transaksi_admin');
    }
}