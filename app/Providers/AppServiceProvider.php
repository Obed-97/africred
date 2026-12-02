<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Observers\ComptabiliteObserver;
use App\Services\Comptabilite\ComptabiliteService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Comptabilisation automatique des opérations
        foreach (ComptabiliteService::SOURCES as $modele) {
            $modele::observe(ComptabiliteObserver::class);
        }
        // Suppression d'un client : ses crédits, recouvrements et dépôts sont effacés en cascade
        \App\Models\Client::observe(ComptabiliteObserver::class);
    }
}
