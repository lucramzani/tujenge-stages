<?php

namespace App\Services\ChefDepartement;

use App\Models\Affectation;
use App\Models\User;
use App\Notifications\SupervisorAssignedNotification;
use App\Repositories\StageRepository;
use App\Services\ActivityLogService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Collection;
use Throwable;

class StageService
{
    public function __construct(
        private readonly StageRepository $stageRepository,
        private readonly ActivityLogService $activityLogService
    ) {
    }

    public function paginateWithoutSupervisor(int $perPage = 10): LengthAwarePaginator
    {
        return $this->stageRepository->paginateWithoutSupervisor($perPage);
    }

    public function findWithoutSupervisorOrFail(int $stageId): Affectation
    {
        return $this->stageRepository->findWithoutSupervisorOrFail($stageId);
    }

    public function findForChefOrFail(int $stageId): Affectation
    {
        return $this->stageRepository->findForChefOrFail($stageId);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function availableEncadreursForStage(Affectation $stage): Collection
    {
        return $this->stageRepository->availableEncadreursForStage($stage);
    }

    public function assignSupervisor(User $actor, int $stageId, int $encadreurId): Affectation
    {
        return DB::transaction(function () use ($actor, $stageId, $encadreurId): Affectation {
            $stage = $this->stageRepository->lockWithoutSupervisorOrFail($stageId);

            if (! $stage->needsSupervisor()) {
                throw ValidationException::withMessages([
                    'affectation_id' => 'Ce stage a déjà un encadreur ou n’est pas éligible.',
                ]);
            }

            $encadreur = $this->stageRepository->findEncadreurOrFail($encadreurId);

            if ((int) $encadreur->service_id !== (int) $stage->service_id) {
                throw ValidationException::withMessages([
                    'encadreur_id' => 'L’encadreur sélectionné doit appartenir au même département.',
                ]);
            }

            if ($encadreur->affectations_count >= $encadreur->capacite_max) {
                throw ValidationException::withMessages([
                    'encadreur_id' => 'Cet encadreur a atteint sa capacité maximale.',
                ]);
            }

            $updatedStage = $this->stageRepository->assignSupervisor($stage, $encadreur);

            $this->activityLogService->logSupervisorAssignment(
                $updatedStage->id,
                $actor->id,
                $updatedStage->demandeStage?->reference ?? 'N/A',
                $encadreur->user?->name ?? 'Encadreur'
            );

            DB::afterCommit(function () use ($updatedStage, $encadreur): void {
                try {
                    $stagiaire = $updatedStage->demandeStage?->user;
                    $drhs = User::query()
                        ->where('role', User::ROLE_DRH)
                        ->where('is_active', true)
                        ->get();

                    if ($stagiaire) {
                        $stagiaire->notify(new SupervisorAssignedNotification(
                            title: 'Encadreur affecté',
                            message: "Un encadreur a été désigné pour votre stage {$updatedStage->demandeStage?->reference}.",
                            url: route('stagiaire.dashboard'),
                            level: 'success'
                        ));
                    }

                    if ($encadreur->user) {
                        $encadreur->user->notify(new SupervisorAssignedNotification(
                            title: 'Nouveau stagiaire',
                            message: "Vous avez été désigné comme encadreur pour le stage {$updatedStage->demandeStage?->reference}.",
                            url: route('encadreur.stagiaires.show', $updatedStage),
                            level: 'info'
                        ));
                    }

                    if ($drhs->isNotEmpty()) {
                        Notification::send($drhs, new SupervisorAssignedNotification(
                            title: 'Encadreur désigné',
                            message: "Le stage {$updatedStage->demandeStage?->reference} a reçu son encadreur.",
                            url: route('drh.affectations.index'),
                            level: 'info'
                        ));
                    }
                } catch (Throwable $exception) {
                    report($exception);
                }
            });

            return $updatedStage;
        });
    }
}
