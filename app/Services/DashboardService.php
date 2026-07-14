<?php

namespace App\Services;

use App\Models\User;
use App\Queries\DashboardQuery;

class DashboardService
{
    public function __construct(
        private readonly DashboardQuery $dashboardQuery
    ) {
    }

    public function admin(): array
    {
        return $this->dashboardQuery->admin();
    }

    public function drh(): array
    {
        return $this->dashboardQuery->drh();
    }

    public function chefDepartement(): array
    {
        return $this->dashboardQuery->chefDepartement();
    }

    public function encadreur(User $user): array
    {
        return $this->dashboardQuery->encadreur($user);
    }

    public function stagiaire(User $user): array
    {
        return $this->dashboardQuery->stagiaire($user);
    }
}
