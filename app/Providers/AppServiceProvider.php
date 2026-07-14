<?php

namespace App\Providers;

use App\Models\Affectation;
use App\Models\DemandeStage;
use App\Models\User;
use App\Policies\AffectationPolicy;
use App\Policies\DemandePolicy;
use App\Policies\UserPolicy;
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
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(DemandeStage::class, DemandePolicy::class);
        Gate::policy(Affectation::class, AffectationPolicy::class);
    }
}
