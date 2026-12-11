<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'email' => 'treasurer@sites.evsu.edu.ph',
                'name' => 'SiTES  Treasurer (Admin)',
                'role' => 'treasurer',
            ],
            [
                'email' => 'president@sites.evsu.edu.ph',
                'name' => 'SiTES  President',
                'role' => 'president',
            ],
            [
                'email' => 'adviser@sites.evsu.edu.ph',
                'name' => 'SiTES Adviser',
                'role' => 'adviser',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('sites2026'),
                    'role' => $account['role'],
                ]
            );
        }
    }
}