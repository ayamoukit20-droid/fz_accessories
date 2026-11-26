<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminCreate extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'admin:create';

    /**
     * The console command description.
     */
    protected $description = 'Create the first admin user interactively and securely';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('');
        $this->info('╔══════════════════════════════════════╗');
        $this->info('║   FZ Accessories — Create Admin      ║');
        $this->info('╚══════════════════════════════════════╝');
        $this->info('');

        // Check if an admin already exists
        if (User::where('is_admin', true)->exists()) {
            $this->warn('⚠  An admin user already exists.');
            if (!$this->confirm('Do you want to create another admin?', false)) {
                $this->info('Cancelled.');
                return self::SUCCESS;
            }
        }

        // Collect name
        $name = $this->ask('Full name');
        if (empty(trim($name))) {
            $this->error('Name cannot be empty.');
            return self::FAILURE;
        }

        // Collect & validate email
        $email = $this->ask('Email address');
        $validator = Validator::make(['email' => $email], ['email' => 'required|email|unique:users,email']);
        if ($validator->fails()) {
            $this->error('Invalid or already-used email: ' . $validator->errors()->first('email'));
            return self::FAILURE;
        }

        // Collect password (hidden input)
        $password = $this->secret('Password (min 8 characters, hidden)');
        if (strlen($password) < 8) {
            $this->error('Password must be at least 8 characters.');
            return self::FAILURE;
        }

        $confirm = $this->secret('Confirm password');
        if ($password !== $confirm) {
            $this->error('Passwords do not match.');
            return self::FAILURE;
        }

        // Create the admin
        $user = User::create([
            'name'     => $name,
            'email'    => $email,
            'password' => Hash::make($password),
            'is_admin' => true,
        ]);

        $this->info('');
        $this->info('✅ Admin created successfully!');
        $this->table(['Field', 'Value'], [
            ['Name',  $user->name],
            ['Email', $user->email],
            ['Role',  'Administrator'],
        ]);
        $this->info('');
        $this->info('You can now log in at: /admin/login');

        return self::SUCCESS;
    }
}

