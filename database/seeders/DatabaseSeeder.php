<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        if (! User::query()->where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'username' => 'testuser',
                'email' => 'test@example.com',
            ]);
        }

        if (app()->environment('local') && ! User::query()->where('email', 'admin@siber-situbondo.test')->exists()) {
            User::query()->create([
                'name' => 'Admin Kantor',
                'username' => 'admin',
                'email' => 'admin@siber-situbondo.test',
                'password' => Hash::make('admin12345'),
                'is_admin' => true,
            ]);
        }
    }
}
