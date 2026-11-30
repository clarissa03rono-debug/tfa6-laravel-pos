<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['full_name' => 'Avery Morgan', 'email' => 'avery.morgan@example.test', 'phone' => '(555) 010-1001'],
            ['full_name' => 'Jordan Ellis', 'email' => 'jordan.ellis@example.test', 'phone' => '(555) 010-1002'],
            ['full_name' => 'Casey Rivera', 'email' => 'casey.rivera@example.test', 'phone' => '(555) 010-1003'],
            ['full_name' => 'Riley Bennett', 'email' => 'riley.bennett@example.test', 'phone' => '(555) 010-1004'],
            ['full_name' => 'Taylor Brooks', 'email' => 'taylor.brooks@example.test', 'phone' => '(555) 010-1005'],
        ];

        foreach ($customers as $c) {
            Customer::create($c);
        }
    }
}
