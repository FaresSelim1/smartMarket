<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = trim((string) env('ADMIN_EMAIL', 'admin@market.com'));
        $password = (string) env('ADMIN_PASSWORD', 'password');

        if ($email === '') {
            $email = 'admin@market.com';
        }

        if ($password === '') {
            $password = 'password';
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin User',
                'password' => $password,
            ]
        );
    }
}
