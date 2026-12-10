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
            $this->command?->warn('Skipping AdminUserSeeder: ADMIN_EMAIL or ADMIN_PASSWORD not set.');
            return;
        }

        $admin = User::query()->where('is_admin', true)->first() ?? new User();

        $admin->fill([
            'name' => env('ADMIN_NAME', 'Store Admin'),
            'email' => $email,
            'password' => $password,
            'is_admin' => true,
        ])->save();
    }
}