<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Module de comptabilité
        Gate::define('comptabilite.consulter', fn ($user) => in_array((int) $user->role_id, array_merge(
            config('comptabilite.roles_consultation', []),
            config('comptabilite.roles_saisie', [])
        ), true));

        Gate::define('comptabilite.saisir', fn ($user) => in_array((int) $user->role_id, config('comptabilite.roles_saisie', []), true));
    }
}
