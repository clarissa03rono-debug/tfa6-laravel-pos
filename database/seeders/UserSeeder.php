<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['username' => 'amorgan', 'full_name' => 'Avery Morgan'],
            ['username' => 'jellis', 'full_name' => 'Jordan Ellis'],
            ['username' => 'crivera', 'full_name' => 'Casey Rivera'],
            ['username' => 'rbennett', 'full_name' => 'Riley Bennett'],
            ['username' => 'tbrooks', 'full_name' => 'Taylor Brooks'],
        ];

        foreach ($users as $u) {
            User::create($u);
        }
    }
}
