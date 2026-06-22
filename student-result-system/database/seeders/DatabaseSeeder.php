<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@cms.com',
            'password' => Hash::make('password'),
        ]);

        // Call other seeders
        $this->call([
            InitialDataSeeder::class,
        ]);
    }
}
