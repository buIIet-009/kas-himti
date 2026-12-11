<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Arya Destian',
            'nim' => '231011400949',
            'email' => 'bendahara@himti.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $members = [
            ['name' => 'Budi Santoso', 'nim' => '231011400101', 'email' => 'budi@himti.test'],
            ['name' => 'Siti Rahmawati', 'nim' => '231011400102', 'email' => 'siti@himti.test'],
            ['name' => 'Dimas Pratama', 'nim' => '231011400103', 'email' => 'dimas@himti.test'],
            ['name' => 'Nadia Putri', 'nim' => '231011400104', 'email' => 'nadia@himti.test'],
            ['name' => 'Rizky Hidayat', 'nim' => '231011400105', 'email' => 'rizky@himti.test'],
        ];

        foreach ($members as $m) {
            User::create([
                'name' => $m['name'],
                'nim' => $m['nim'],
                'email' => $m['email'],
                'password' => Hash::make('password123'),
                'role' => 'member',
                'is_active' => true,
            ]);
        }
    }
}
