<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Models\Menu;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        // Ensure system_role is mapped to a Spatie role & permissions (lazy sync)
        if ($user instanceof User && $user->system_role) {
            $roleName = trim($user->system_role);
            if ($roleName !== '' && ! $user->hasRole($roleName)) {
                // Create role if missing with all permissions (or customize here)
                $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
                if ($role->permissions()->count() === 0) {
                    $allPerms = Permission::where('guard_name','web')->pluck('name')->toArray();
                    $role->syncPermissions($allPerms); // grant all by default
                }
                $user->assignRole($roleName);
            }
        }

        $permissions = [];
        $roles = [];

        if ($user) {
            $roles = $user->getRoleNames()->toArray();
            $permissions = $user->getAllPermissions()->pluck('name')->toArray();
        }

        // Build a map for quick checks on frontend
        $can = [];
        foreach ($permissions as $p) { $can[$p] = true; }
        // Always allow dashboard view for all authenticated users
        $can['view dashboard'] = true;

        // Build menu tree filtered by 'view <key>' permission
        $menus = Menu::with('children')->whereNull('parent_id')->where('is_active', true)
            ->orderBy('order')->get()
            ->map(function ($m) use ($can) {
                $children = $m->children->filter(fn($c) => isset($can['view '.$c->key]))
                    ->map(fn($c) => [
                        'key' => $c->key,
                        'name' => $c->name,
                        'route' => $c->route,
                        'icon' => $c->icon,
                        'order' => $c->order,
                    ])->values();

                $visible = isset($can['view '.$m->key]) || $children->isNotEmpty();
                if ($m->key === 'dashboard') { $visible = true; }
                if (! $visible) return null;

                return [
                    'key' => $m->key,
                    'name' => $m->name,
                    'route' => $m->route,
                    'icon' => $m->icon,
                    'children' => $children,
                ];
            })->filter()->values();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user,
                'roles' => $roles,
                'permissions' => $permissions,
                'can' => $can,
            ],
            'menus' => $menus,
        ];
    }
}
