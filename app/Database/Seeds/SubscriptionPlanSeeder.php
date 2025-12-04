<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Basic Plan',
                'description' => 'Access to gym equipment and basic facilities',
                'price' => 29.99,
                'duration_months' => 1,
                'features' => json_encode([
                    'Gym equipment access',
                    'Locker room access',
                    'Free parking',
                    'Basic fitness assessment'
                ]),
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Premium Plan',
                'description' => 'All basic features plus group classes and personal training',
                'price' => 49.99,
                'duration_months' => 1,
                'features' => json_encode([
                    'All Basic Plan features',
                    'Group fitness classes',
                    '2 personal training sessions',
                    'Nutritional consultation',
                    'Priority booking'
                ]),
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Elite Plan',
                'description' => 'Premium features plus unlimited personal training and spa access',
                'price' => 79.99,
                'duration_months' => 1,
                'features' => json_encode([
                    'All Premium Plan features',
                    'Unlimited personal training',
                    'Spa and sauna access',
                    'Massage therapy sessions',
                    'VIP locker room',
                    'Nutrition supplements'
                ]),
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Annual Basic',
                'description' => 'Basic plan with annual billing - Save 20%',
                'price' => 287.90,
                'duration_months' => 12,
                'features' => json_encode([
                    'All Basic Plan features',
                    'Annual payment discount',
                    'Free fitness gear',
                    'Priority customer support'
                ]),
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Student Plan',
                'description' => 'Discounted plan for students with valid ID',
                'price' => 19.99,
                'duration_months' => 1,
                'features' => json_encode([
                    'Gym equipment access',
                    'Locker room access',
                    'Student study area',
                    'Flexible hours'
                ]),
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('subscription_plans')->insertBatch($data);
    }
}