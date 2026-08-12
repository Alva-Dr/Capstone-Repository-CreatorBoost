<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Super Admin
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@creatorboost.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_super_admin' => true,
            'subscription_tier' => 'premium',
            'subscription_status' => 'active',
        ]);

        // 2. Regular User - Juan Dela Cruz (matches the frontend design)
        User::factory()->create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@creatorboost.ph',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_super_admin' => false,
            'subscription_tier' => 'pro',
            'subscription_status' => 'active',
        ]);

        // 3. Other user accounts with different subscriptions
        User::factory()->create([
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_super_admin' => false,
            'subscription_tier' => 'free',
            'subscription_status' => 'active',
        ]);

        User::factory()->create([
            'name' => 'Dax Albaracin',
            'email' => 'dax@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_super_admin' => false,
            'subscription_tier' => 'premium',
            'subscription_status' => 'active',
        ]);

        User::factory()->create([
            'name' => 'Sarah Jane',
            'email' => 'sarah@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_super_admin' => false,
            'subscription_tier' => 'pro',
            'subscription_status' => 'expired',
        ]);

        User::factory()->create([
            'name' => 'Kenji Suzuki',
            'email' => 'kenji@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_super_admin' => false,
            'subscription_tier' => 'free',
            'subscription_status' => 'expired',
        ]);
    }
}
