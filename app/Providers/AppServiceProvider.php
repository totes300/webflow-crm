<?php

namespace App\Providers;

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
        // Backup permissions for all authenticated users
        Gate::define('create-backup', fn ($user) => true);
        Gate::define('download-backup', fn ($user) => true);
        Gate::define('delete-backup', fn ($user) => true);
    }
}
