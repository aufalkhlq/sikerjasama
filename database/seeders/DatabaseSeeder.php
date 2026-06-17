<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password']
        );

        $this->call([
            MenuSeeder::class,
            PermissionsSeeder::class,
            GuardSyncSeeder::class,
            RolesSeeder::class,
            SystemRoleSyncSeeder::class,
            UserDosenSeeder::class,
        ]);
    }
}
