<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateSuperAdminCommand extends Command
{
    protected $signature = 'admin:create {--email=admin@gas.com} {--name=Super Admin} {--password=password} {--phone=}';
    protected $description = 'Create or promote a Super Admin user';

    public function handle()
    {
        $email = $this->option('email');
        $name = $this->option('name');
        $password = $this->option('password');
        $phone = $this->option('phone');

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->update([
                'name' => $name,
                'role' => 'super_admin',
                'password' => Hash::make($password),
                'is_active' => true,
                'phone' => $phone ?: $user->phone,
            ]);
            $this->info("Existing user [{$email}] promoted to Super Admin successfully.");
        } else {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'role' => 'super_admin',
                'password' => Hash::make($password),
                'is_active' => true,
                'phone' => $phone,
            ]);
            $this->info("New Super Admin [{$email}] created successfully.");
        }

        $this->table(
            ['Field', 'Value'],
            [
                ['Name', $user->name],
                ['Email', $user->email],
                ['Role', $user->role],
                ['Password', $password],
                ['Status', $user->is_active ? 'Active' : 'Inactive'],
            ]
        );

        return Command::SUCCESS;
    }
}
