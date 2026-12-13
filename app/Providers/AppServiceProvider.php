<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Dipakai di Blade: @can('owner') ... @endcan
        // 'owner' = akses setingkat owner (owner atau superadmin).
        Gate::define('owner', fn (User $user): bool => $user->hasOwnerAccess());
        // 'superadmin' = khusus superadmin (mis. kelola user).
        Gate::define('superadmin', fn (User $user): bool => $user->isSuperadmin());
    }
}
