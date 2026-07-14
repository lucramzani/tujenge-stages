<?php

namespace App\Actions;

use App\Models\DemandeStage;
use App\Models\User;
use App\Services\Stagiaire\DemandeStageService;
use Illuminate\Http\UploadedFile;

class SubmitDemandeStageAction
{
    public function __construct(
        private readonly DemandeStageService $demandeStageService
    ) {
    }

    public function canSubmit(User $user): bool
    {
        return $this->demandeStageService->canSubmit($user);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function execute(User $user, array $data, UploadedFile $lettre): DemandeStage
    {
        return $this->demandeStageService->submit($user, $data, $lettre);
    }
}
