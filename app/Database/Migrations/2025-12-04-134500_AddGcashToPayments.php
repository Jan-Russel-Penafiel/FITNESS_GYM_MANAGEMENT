<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGcashToPayments extends Migration
{
    public function up()
    {
        // Add reference_number column to payments table
        $fields = [
            'reference_number' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'after' => 'transaction_id'
            ]
        ];
        
        $this->forge->addColumn('payments', $fields);
        
        // Modify payment_method ENUM to include 'gcash'
        $sql = "ALTER TABLE payments MODIFY COLUMN payment_method ENUM('cash', 'card', 'gcash', 'bank_transfer', 'online') DEFAULT 'cash'";
        $this->db->query($sql);
    }

    public function down()
    {
        // Drop reference_number column
        $this->forge->dropColumn('payments', 'reference_number');
        
        // Revert payment_method ENUM to original values
        $sql = "ALTER TABLE payments MODIFY COLUMN payment_method ENUM('cash', 'card', 'bank_transfer', 'online') DEFAULT 'cash'";
        $this->db->query($sql);
    }
}
