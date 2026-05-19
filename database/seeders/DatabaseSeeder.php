<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin account
        User::updateOrCreate(
            ['email' => 'admin@hyperedge.com'],
            [
                'first_name'        => 'HyperEdge',
                'last_name'         => 'Admin',
                'password'          => Hash::make('admin123'),
                'role'              => 'admin',
                'email_verified'    => true,
                'email_verified_at' => now(),
                'is_active'         => true,
            ]
        );

        $this->command->info('Admin account created: admin@hyperedge.com / admin123');
    }
}
