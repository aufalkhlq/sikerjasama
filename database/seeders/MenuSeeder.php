<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['key' => 'dashboard', 'name' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'dashboard', 'parent_id' => null, 'order' => 1],
            ['key' => 'tasklist', 'name' => 'Daftar Kerja', 'route' => 'tasklist.index', 'icon' => 'dashboard', 'parent_id' => null, 'order' => 2],
            ['key' => 'akun-rekanan', 'name' => 'Akun Rekanan', 'route' => 'akun-rekanan.index', 'icon' => 'person_outline', 'parent_id' => null, 'order' => 3],
            ['key' => 'cooperation-group', 'name' => 'Cooperation', 'route' => null, 'icon' => 'workspaces', 'parent_id' => null, 'order' => 4],
            ['key' => 'field-of-cooperation', 'name' => 'Field of Cooperation', 'route' => 'field-of-cooperation.index', 'icon' => 'circle', 'parent_id' => fn() => Menu::where('key','cooperation-group')->first()?->id, 'order' => 1],
            ['key' => 'type-of-cooperation', 'name' => 'Type of Cooperation', 'route' => 'type-of-cooperation.index', 'icon' => 'circle', 'parent_id' => fn() => Menu::where('key','cooperation-group')->first()?->id, 'order' => 2],
            ['key' => 'cooperation-running', 'name' => 'Kerjasama Berjalan', 'route' => 'cooperation.index', 'icon' => 'checklist', 'parent_id' => null, 'order' => 5],
            ['key' => 'management-user', 'name' => 'Management User', 'route' => 'management-user.index', 'icon' => 'group', 'parent_id' => null, 'order' => 6],
            ['key' => 'role-management', 'name' => 'Role Management', 'route' => 'roles.index', 'icon' => 'admin_panel_settings', 'parent_id' => null, 'order' => 7],
            ['key' => 'menu-management', 'name' => 'Menu Management', 'route' => 'menus.index', 'icon' => 'menu', 'parent_id' => null, 'order' => 7],
            ['key' => 'repository', 'name' => 'Repository', 'route' => 'repository.index', 'icon' => 'folder', 'parent_id' => null, 'order' => 8],
            ['key' => 'profile', 'name' => 'Profile', 'route' => 'profile.show', 'icon' => 'person', 'parent_id' => null, 'order' => 100],
        ];

        // Ensure parent first
        usort($menus, fn($a,$b) => $a['order'] <=> $b['order']);

        foreach ($menus as $data) {
            $parentId = null;
            if (is_callable($data['parent_id'])) {
                $parentId = $data['parent_id']();
            } else {
                $parentId = $data['parent_id'];
            }
            Menu::firstOrCreate(
                ['key' => $data['key']],
                [
                    'name' => $data['name'],
                    'route' => $data['route'],
                    'icon' => $data['icon'],
                    'parent_id' => $parentId,
                    'order' => $data['order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
