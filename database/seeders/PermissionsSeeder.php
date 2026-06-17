<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use App\Models\Menu;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $actions = ['view','create','update','delete'];
        $menus = Menu::all();
        foreach ($menus as $menu) {
            foreach ($actions as $action) {
                $name = $action.' '.$menu->key; // e.g. "view dashboard"
                Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            }
        }
    }
}
