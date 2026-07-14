<?php

namespace App\Policies;

use App\Models\Affectation;
use App\Models\User;

class AffectationPolicy extends StagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin()
            || $user->isDrh()
            || $user->isChefDepartement()
            || $user->isEncadreur()
            || $user->isStagiaire();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isDrh() || $user->isChefDepartement();
    }

    public function assignDepartment(User $user): bool
    {
        return $this->create($user);
    }

    public function assignSupervisor(User $user): bool
    {
        return $user->isAdmin() || $user->isChefDepartement();
    }

    public function view(User $user, Affectation $affectation): bool
    {
        return $user->isAdmin()
            || $user->isDrh()
            || $user->isChefDepartement()
            || ($user->isStagiaire() && (int) $affectation->demandeStage?->user_id === (int) $user->id)
            || ($user->isEncadreur() && (int) $affectation->encadreur?->user_id === (int) $user->id);
    }
}
