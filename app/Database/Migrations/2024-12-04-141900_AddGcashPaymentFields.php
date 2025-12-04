<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGcashPaymentFields extends Migration
{
    public function up()
    {
        // Add GCash payment fields to user_subscriptions table
        $fields = [
            'payment_method' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => 'card',
                'after' => 'auto_renew'
            ],
            'reference_number' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'after' => 'payment_method'
            ],
            'sender_number' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
                'after' => 'reference_number'
            ],
            'payment_proof' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'sender_number'
            ],
            'payment_verified' => [
                'type' => 'BOOLEAN',
                'default' => false,
                'after' => 'payment_proof'
            ],
            'verified_by' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'payment_verified'
            ],
            'verified_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'verified_by'
            ]
        ];

        $this->forge->addColumn('user_subscriptions', $fields);

        // Add foreign key for verified_by
        $this->forge->addForeignKey('verified_by', 'users', 'id', 'SET NULL', 'CASCADE', 'fk_user_subscriptions_verified_by');
    }

    public function down()
    {
        // Drop foreign key first
        $this->forge->dropForeignKey('user_subscriptions', 'fk_user_subscriptions_verified_by');
        
        // Drop the added columns
        $this->forge->dropColumn('user_subscriptions', [
            'payment_method',
            'reference_number', 
            'sender_number',
            'payment_proof',
            'payment_verified',
            'verified_by',
            'verified_at'
        ]);
    }
}