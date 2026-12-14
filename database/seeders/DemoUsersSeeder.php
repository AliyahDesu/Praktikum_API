<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin Kampus', 
                'email' => 'admin@kampus.test',
                'role' => 'admin'
            ],
            [
                'name' => 'Mahasiswa Demo', 
                'email' => 'student@kampus.test',
                'role' => 'student'
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew([
                'email' => $account['email'],
            ]);

            $user->name = $account['name'];
            $user->role = $account['role'];
            $user->password = Hash::make('BelajarPWL2026!');
            $user->save();
        }
    }
}
