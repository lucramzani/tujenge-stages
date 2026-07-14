<?php

namespace App\Actions\Encadreur;

use App\Models\Affectation;
use App\Models\User;
use App\Services\Encadreur\StageService;

class AbandonStageAction
{
    public function __construct(
        private readonly StageService $stageService
    ) {
    }

    public function execute(User $actor, int $stageId, string $motifFin): Affectation
    {
        return $this->stageService->abandon($actor, $stageId, $motifFin);
    }
}
