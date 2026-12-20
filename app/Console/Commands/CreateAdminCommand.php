<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('admin:create {--email=} {--name=}')]
#[Description('Create a database-backed admin account')]
class CreateAdminCommand extends Command
{
    public function handle(): int
    {
        $minimumPasswordLength = User::query()->where('is_admin', true)->exists() ? 12 : 8;
        $name = $this->option('name') ?: $this->ask('Admin name');
        $email = $this->option('email') ?: $this->ask('Admin email');
        $password = $this->secret("Admin password (minimum {$minimumPasswordLength} characters)");
        $confirmation = $this->secret('Confirm admin password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:'.$minimumPasswordLength, 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create([
            ...$validator->validated(),
            'is_admin' => true,
        ]);

        $this->info('Admin account created.');

        if ($minimumPasswordLength === 8) {
            $this->warn('Change this initial password after your first sign-in.');
        }

        return self::SUCCESS;
    }
}
