<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class SystemRoleSyncSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->whereNotNull('system_role')->where('system_role','!=','')->chunkById(200, function ($users) {
            foreach ($users as $user) {
                $roleName = trim((string)$user->system_role);
                if ($roleName === '') continue;
                Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
                if (! $user->hasRole($roleName)) {
                    $user->assignRole($roleName);
                }
            }
        });
    }
}

