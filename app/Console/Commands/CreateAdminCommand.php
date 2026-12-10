<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:setup';
    protected $description = 'Interactively create or update the store admin account without storing secrets in .env';

    public function handle(): int
    {
        $email = $this->ask('Admin email');
        $password = $this->secret('Admin password (hidden, min 12 chars)');
        $confirm = $this->secret('Confirm password');

        if ($password !== $confirm) {
            $this->error('Passwords do not match.');
            return self::FAILURE;
        }

        $validator = Validator::make(
            ['email' => $email, 'password' => $password],
            ['email' => ['required', 'email'], 'password' => ['required', 'string', 'min:12']]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        $admin = User::query()->where('is_admin', true)->first() ?? new User();
        $admin->fill([
            'name' => 'Store Admin',
            'email' => $email,
            'password' => $password, // Bcrypt-hashed by User model cast
            'is_admin' => true,
        ])->save();

        $this->info("Admin account saved for {$email}.");
        return self::SUCCESS;
    }
}