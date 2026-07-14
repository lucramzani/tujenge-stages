<?php

namespace App\Actions\Encadreur;

use App\Models\Affectation;
use App\Models\User;
use App\Services\Encadreur\StageService;

class StartStageAction
{
    public function __construct(
        private readonly StageService $stageService
    ) {
    }

    public function execute(User $actor, int $stageId): Affectation
    {
        return $this->stageService->start($actor, $stageId);
    }
}
