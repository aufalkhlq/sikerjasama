<?php

namespace App\Providers;

use App\Domain\Contracts\AgencyRepository;
use App\Domain\Contracts\FileStorage;
use App\Domain\Contracts\UserRepository;
use App\Domain\Contracts\CooperationProposalRepository;
use App\Infrastructure\Persistence\EloquentAgencyRepository;
use App\Infrastructure\Persistence\EloquentUserRepository;
use App\Infrastructure\Persistence\EloquentCooperationProposalRepository;
use App\Infrastructure\Storage\PortalFileStorage;
use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AgencyRepository::class, EloquentAgencyRepository::class);
        $this->app->bind(FileStorage::class, PortalFileStorage::class);
        $this->app->bind(UserRepository::class, EloquentUserRepository::class);
        $this->app->bind(CooperationProposalRepository::class, EloquentCooperationProposalRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Keep Spatie roles in sync with legacy users.system_role
        User::saved(function (User $user) {
            $roleName = trim((string)$user->system_role);
            if ($roleName !== '') {
                $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
                if (! $user->hasRole($roleName)) {
                    $user->assignRole($roleName);
                }
            }
        });
    }
}
