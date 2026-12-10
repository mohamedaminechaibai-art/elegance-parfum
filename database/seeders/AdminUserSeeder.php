<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (blank($password)) {
            throw new \RuntimeException('Set ADMIN_PASSWORD in .env before you seed the admin user.');
        }

        User::query()->updateOrCreate(
            ['email' => 'mohamedaminechaibai@gmail.com'],
            [
                'name' => 'Mohamed Amine Chaibai',
                'password' => $password, // hashed by the model cast
                'is_admin' => true,
            ],
        );
    }
}
