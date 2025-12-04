<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSubscriptionPlansTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'duration_months' => [
                'type'       => 'INT',
                'constraint' => 3,
                'unsigned'   => true,
            ],
            'price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'features' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'is_active' => [
                'type'    => 'BOOLEAN',
                'default' => true,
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
        $this->forge->createTable('subscription_plans');

        // Insert default subscription plans
        $data = [
            [
                'name' => 'Basic',
                'description' => 'Basic gym access',
                'duration_months' => 1,
                'price' => 29.99,
                'features' => json_encode(['Gym Access', 'Locker Room']),
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Premium',
                'description' => 'Premium gym access with classes',
                'duration_months' => 3,
                'price' => 79.99,
                'features' => json_encode(['Gym Access', 'Locker Room', 'Group Classes', 'Personal Training Session']),
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'VIP',
                'description' => 'VIP access with all amenities',
                'duration_months' => 12,
                'price' => 299.99,
                'features' => json_encode(['Gym Access', 'Locker Room', 'Group Classes', 'Personal Training', 'Nutrition Consultation', 'Sauna Access']),
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('subscription_plans')->insertBatch($data);
    }

    public function down()
    {
        $this->forge->dropTable('subscription_plans');
    }
}
