<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'treasurer@sites.evsu.edu.ph'],
            ['name' => 'SiTES Treasurer', 'password' => Hash::make('treasurer123'), 'role' => 'treasurer']
        );
        User::updateOrCreate(
            ['email' => 'president@sites.evsu.edu.ph'],
            ['name' => 'SiTES President', 'password' => Hash::make('president123'), 'role' => 'president']
        );
        User::updateOrCreate(
            ['email' => 'auditor@sites.evsu.edu.ph'],
            ['name' => 'SiTES Auditor', 'password' => Hash::make('auditor123'), 'role' => 'auditor']
        );
    }
}