<?php

namespace App\Providers;

use App\Models\EventOrganizer;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Gate;
use App\Policies\EventOrganizerPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     */
    protected $policies = [
        EventOrganizer::class => EventOrganizerPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
        Gate::after(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        // User::preventLazyLoading(! $this->app->isProduction());
    }
}
