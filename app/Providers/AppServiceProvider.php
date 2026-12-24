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
        app()->setLocale('id');

        Gate::define('manage-users', fn (User $user) => $user->isAdmin());
        Gate::define('manage-study-programs', fn (User $user) => $user->isAdmin());
        Gate::define('manage-facilities', fn (User $user) => $user->isAdmin());
        Gate::define('manage-profile', fn (User $user) => $user->isAdmin());
    }
}
