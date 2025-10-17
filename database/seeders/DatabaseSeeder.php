<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\RaportSeeder;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\RolePermissionSeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Tambahkan seeder lain di sini jika perlu
        $this->call(RolePermissionSeeder::class);
        $this->call(AdminUserSeeder::class);
        $this->call(RaportSeeder::class);
    }
}
