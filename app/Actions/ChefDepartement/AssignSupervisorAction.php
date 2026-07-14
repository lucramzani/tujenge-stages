<?php

namespace App\Actions\ChefDepartement;

use App\Models\Affectation;
use App\Models\User;
use App\Services\ChefDepartement\StageService;

class AssignSupervisorAction
{
    public function __construct(
        private readonly StageService $service
    ) {
    }

    public function execute(User $actor, int $stageId, int $encadreurId): Affectation
    {
        return $this->service->assignSupervisor($actor, $stageId, $encadreurId);
    }
}
