<?php

namespace App\Policies;

use App\Models\Affectation;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StagePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isDrh() || $user->isEncadreur() || $user->isStagiaire();
    }

    public function view(User $user, Affectation $affectation): bool
    {
        if ($user->isAdmin() || $user->isDrh()) {
            return true;
        }

        if ($user->isStagiaire()) {
            return (int) $affectation->demandeStage?->user_id === (int) $user->id;
        }

        if ($user->isEncadreur()) {
            return (int) $affectation->encadreur?->user_id === (int) $user->id;
        }

        return false;
    }

    public function terminate(User $user, Affectation $affectation): bool
    {
        return $this->reportOutcome($user, $affectation);
    }

    public function generateAttestation(User $user, ?Affectation $affectation = null): bool
    {
        return $user->isAdmin() || $user->isDrh();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isDrh();
    }

    public function reportOutcome(User $user, Affectation $affectation): bool
    {
        return $this->ownsStage($user, $affectation) && $affectation->canReceiveObservations();
    }

    public function start(User $user, Affectation $affectation): bool
    {
        return $this->ownsStage($user, $affectation) && $affectation->canStart();
    }

    public function addObservation(User $user, Affectation $affectation): bool
    {
        return $this->ownsStage($user, $affectation) && $affectation->canReceiveObservations();
    }

    public function createDailyNote(User $user, Affectation $affectation): bool
    {
        return $user->isStagiaire()
            && (int) $affectation->demandeStage?->user_id === (int) $user->id
            && $affectation->canReceiveObservations();
    }

    public function approveDailyNote(User $user, Affectation $affectation): bool
    {
        return $this->ownsStage($user, $affectation) && $affectation->canReceiveObservations();
    }

    public function complete(User $user, Affectation $affectation): bool
    {
        return $this->ownsStage($user, $affectation) && $affectation->canReceiveObservations();
    }

    public function abandon(User $user, Affectation $affectation): bool
    {
        return $this->ownsStage($user, $affectation) && $affectation->canReceiveObservations();
    }

    private function ownsStage(User $user, Affectation $affectation): bool
    {
        return $user->isEncadreur()
            && (int) $affectation->encadreur?->user_id === (int) $user->id;
    }
}
