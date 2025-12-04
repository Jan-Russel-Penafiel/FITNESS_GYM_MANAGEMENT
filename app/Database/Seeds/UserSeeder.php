<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@johngym.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'phone' => '+1234567890',
                'date_of_birth' => '1990-01-01',
                'gender' => 'male',
                'address' => '123 Gym Street, Fitness City, FC 12345',
                'emergency_contact' => 'Emergency Contact: +1234567891',
                'role_id' => 1, // Admin role
                'is_active' => 1,
                'email_verified_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@example.com',
                'password' => password_hash('member123', PASSWORD_DEFAULT),
                'phone' => '+1234567892',
                'date_of_birth' => '1995-05-15',
                'gender' => 'male',
                'address' => '456 Member Ave, Health City, HC 54321',
                'emergency_contact' => 'Jane Doe: +1234567893',
                'role_id' => 2, // Member role
                'is_active' => 1,
                'email_verified_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Wilson',
                'email' => 'sarah.wilson@example.com',
                'password' => password_hash('trainer123', PASSWORD_DEFAULT),
                'phone' => '+1234567894',
                'date_of_birth' => '1988-08-22',
                'gender' => 'female',
                'address' => '789 Trainer Blvd, Fitness Town, FT 67890',
                'emergency_contact' => 'Mike Wilson: +1234567895',
                'role_id' => 3, // Trainer role
                'is_active' => 1,
                'email_verified_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('users')->insertBatch($data);
    }
}