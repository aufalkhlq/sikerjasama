<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuardSyncSeeder extends Seeder
{
    public function run(): void
    {
        // Normalize all spatie permission/role guard_name to 'web'
        DB::table('permissions')->update(['guard_name' => 'web']);
        DB::table('roles')->update(['guard_name' => 'web']);
    }
}

