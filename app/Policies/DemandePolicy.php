<?php

namespace App\Policies;

use App\Models\DemandeStage;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DemandePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_DRH, User::ROLE_STAGIAIRE, User::ROLE_ENCADREUR], true);
    }

    public function view(User $user, DemandeStage $demandeStage): bool
    {
        if ($user->isAdmin() || $user->isDrh()) {
            return true;
        }

        if ($user->isStagiaire()) {
            return (int) $demandeStage->user_id === (int) $user->id;
        }

        if ($user->isEncadreur()) {
            return $demandeStage->affectation()
                ->whereHas('encadreur', fn ($query) => $query->where('user_id', $user->id))
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isStagiaire() && $user->stagiaire?->isComplete() === true;
    }

    public function decide(User $user, DemandeStage $demandeStage): bool
    {
        return $user->isDrh() || $user->isAdmin();
    }
}
