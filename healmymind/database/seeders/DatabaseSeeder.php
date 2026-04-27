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

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // ==================== DATA SEMENTARA TANPA KOLOM BARU ====================

        // Create Admin User (sementara tanpa kolom baru)
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@healmymind.id',
            'password' => Hash::make('admin123'),
            // Kolom role dll akan ditambahkan setelah migration
        ]);

        $this->command->info('Admin user created (basic data only)');
        $this->command->info('Email: admin@healmymind.id');
        $this->command->info('Password: admin123');
        $this->command->info('NOTE: Run migrations first to add role columns!');
    }
}