<?php

namespace App\Services\Auth;

use App\Enums\UserRole;
use App\Models\User;

class DashboardResolverService
{
    public function resolve(User $user): string
    {
        $role = $user->roles->first()?->name ?? $user->role;

        return match ($role) {
            UserRole::Admin->value => UserRole::Admin->dashboardRouteName(),
            UserRole::Drh->value => UserRole::Drh->dashboardRouteName(),
            UserRole::ChefDepartement->value => UserRole::ChefDepartement->dashboardRouteName(),
            UserRole::Encadreur->value => UserRole::Encadreur->dashboardRouteName(),
            default => UserRole::Stagiaire->dashboardRouteName(),
        };
    }
}
