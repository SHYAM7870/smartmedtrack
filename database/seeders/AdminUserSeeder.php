<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'kamilashyamsankar@gmail.com');
        $adminPassword = env('ADMIN_PASSWORD', '786670');

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'first_name' => 'Admin',
                'last_name' => 'Authority',
                'name' => 'Admin Authority',
                'phone' => '+1 (800) 555-0199',
                'password' => $adminPassword,
                'role' => 'admin',
                'status' => 'approved',
            ]
        );
    }
}
