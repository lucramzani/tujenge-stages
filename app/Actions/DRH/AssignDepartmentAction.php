<?php

namespace App\Actions\DRH;

use App\Models\Affectation;
use App\Models\User;
use App\Services\DRH\AffectationService;

class AssignDepartmentAction
{
    public function __construct(
        private readonly AffectationService $service
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function execute(User $actor, array $data): Affectation
    {
        return $this->service->assign(
            $actor,
            (int) $data['demande_stage_id'],
            (int) $data['service_id'],
        );
    }
}
