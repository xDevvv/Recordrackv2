<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'recordrack:create-admin';

    protected $description = 'Create an approved school administrator';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Name'));
        $email = strtolower(trim((string) $this->ask('Email')));
        $password = $this->secret('Password (hidden)');
        $check = Validator::make(compact('name', 'email', 'password'), ['name' => 'required|string|max:255', 'email' => 'required|email|max:255|unique:users', 'password' => ['required', 'string', 'min:12', Password::defaults()]]);
        if ($check->fails()) {
            foreach ($check->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }
        try {
            User::create(compact('name', 'email', 'password') + ['role' => 'admin', 'approval_status' => 'approved', 'email_verified_at' => now()]);
        } catch (UniqueConstraintViolationException) {
            $this->error('Email is already registered.');

            return self::FAILURE;
        }
        $this->info('Administrator created.');

        return self::SUCCESS;
    }
}
