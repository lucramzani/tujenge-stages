<?php

namespace App\Actions\Encadreur;

use App\Models\StageObservation;
use App\Models\User;
use App\Services\Encadreur\StageService;

class AddObservationAction
{
    public function __construct(
        private readonly StageService $stageService
    ) {
    }

    public function execute(User $actor, int $stageId, string $contenu): StageObservation
    {
        return $this->stageService->addObservation($actor, $stageId, $contenu);
    }
}
