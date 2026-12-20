<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Super-admins pass every permission check.
        \Illuminate\Support\Facades\Gate::before(fn ($user) => $user->hasRole('super-admin') ? true : null);
    }
}
