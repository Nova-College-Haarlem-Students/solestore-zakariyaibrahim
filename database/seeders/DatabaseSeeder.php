<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Roles first
        $this->call([
            RoleSeeder::class,
        ]);

        // 2. Grab a role ID and create the user directly
        $role = Role::first();

        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'role_id' => $role->id,
        ]);

        // 3. Call the rest of your seeders in dependency order
        $this->call([
            BrandSeeder::class,
            SneakerSeeder::class,
            PriceSeeder::class,
            ReviewSeeder::class,
            OrderSeeder::class,
            OrderrowSeeder::class,
        ]);
    }
}