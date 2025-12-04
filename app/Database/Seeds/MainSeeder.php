<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // Run seeders in the correct order to respect foreign key constraints
        $this->call('RoleSeeder');
        $this->call('SubscriptionPlanSeeder');
        $this->call('UserSeeder');
        
        echo "All seeders completed successfully!\n";
        echo "Default admin credentials:\n";
        echo "Email: admin@johngym.com\n";
        echo "Password: admin123\n";
    }
}