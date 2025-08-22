<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        // Gate to check if the user is an admin (role_id = 1)
        Gate::define('edit', function ($user) {
            return $user->role_id === 1; // Admin role
        });

        // Gate for admin: Can view all reviews (role_id = 1)
        Gate::define('view-all-reviews', function ($user) {
            return $user->id === 1; // Admin role
        });

        // Gate for regular users: Can view only their reviews
        Gate::define('view-own-reviews', function ($user, $review) {
            return $user->id === $review->user_id; // User owns the review
        });
    }
}
