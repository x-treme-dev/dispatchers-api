<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        User::class => UserPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Дополнительные Gates (опционально)
        Gate::define('manage-users', function (User $user) {
            return in_array($user->role, ['super_admin', 'admin']);
        });

        Gate::define('manage-super-admin', function (User $user) {
            return $user->role === 'super_admin';
        });
    }
}