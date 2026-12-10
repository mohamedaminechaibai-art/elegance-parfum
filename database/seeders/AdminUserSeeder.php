<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (blank($email) || blank($password)) {
            throw new \RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD in .env before seeding the admin user.');
        }

        $admin = User::query()->where('is_admin', true)->first() ?? new User();

        $admin->fill([
            'name' => env('ADMIN_NAME', 'Store Admin'),
            'email' => $email,
            'password' => $password, // hashed automatically by the User model cast
            'is_admin' => true,
        ])->save();
    }
}