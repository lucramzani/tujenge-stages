<?php

namespace App\Services\DRH;

use App\Enums\DemandeStageStatus;
use App\Models\Affectation;
use App\Models\DemandeStage;
use App\Models\User;
use App\Notifications\DepartmentAssignedNotification;
use App\Services\ActivityLogService;
use App\Repositories\AffectationRepository;
use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Throwable;

class AffectationService
{
    public function __construct(
        private readonly AffectationRepository $affectationRepository,
        private readonly UserRepository $userRepository,
        private readonly ActivityLogService $activityLogService
    ) {
    }

    public function paginateValidatedWithoutAssignment(int $perPage = 10): LengthAwarePaginator
    {
        return $this->affectationRepository->paginateValidatedWithoutAssignment($perPage);
    }

    public function findValidatedWithoutAssignmentOrFail(int $demandeStageId): DemandeStage
    {
        return $this->affectationRepository->findValidatedWithoutAssignmentOrFail($demandeStageId);
    }

    public function firstValidatedWithoutAssignment(): ?DemandeStage
    {
        return $this->affectationRepository->firstValidatedWithoutAssignment();
    }

    /**
     * @return Collection<int, Affectation>
     */
    public function latestAssignments(int $limit = 10): Collection
    {
        return $this->affectationRepository->latestAssignments($limit);
    }

    public function servicesForAssignment(): Collection
    {
        return $this->affectationRepository->servicesForAssignment();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function encadreursForAssignment(): Collection
    {
        return $this->affectationRepository->encadreursForAssignment();
    }

    public function assign(User $actor, int $demandeStageId, int $serviceId): Affectation
    {
        return DB::transaction(function () use ($actor, $demandeStageId, $serviceId): Affectation {
            $demandeStage = $this->affectationRepository->lockValidatedDemandForAssignment($demandeStageId);

            if ($demandeStage->statut !== DemandeStage::STATUT_ACCEPTEE) {
                throw ValidationException::withMessages([
                    'demande_stage_id' => 'Seules les demandes validées par le DRH peuvent être affectées.',
                ]);
            }

            if ($demandeStage->affectation()->exists()) {
                throw ValidationException::withMessages([
                    'demande_stage_id' => 'Cette demande a déjà été affectée.',
                ]);
            }

            $service = $this->affectationRepository->findServiceOrFail($serviceId);

            $affectation = $this->affectationRepository->create([
                'demande_stage_id' => $demandeStage->id,
                'service_id' => $service->id,
                'encadreur_id' => null,
                'statut' => Affectation::STATUT_EN_ATTENTE_ENCADREUR,
            ]);

            $this->affectationRepository->updateDemandeStatus(
                $demandeStage,
                DemandeStageStatus::Affectee->value
            );

            $this->affectationRepository->createHistorique(
                $demandeStage,
                $actor,
                [
                    'statut_avant' => DemandeStage::STATUT_ACCEPTEE,
                    'statut_apres' => DemandeStage::STATUT_AFFECTEE,
                    'motif' => "Affectation au département {$service->nom} par le DRH.",
                ]
            );

            $this->activityLogService->logAffectationCreation(
                $affectation->id,
                $actor->id,
                $demandeStage->reference
            );

            $this->activityLogService->logDemandeAssignment(
                $demandeStage->id,
                $actor->id,
                $demandeStage->reference,
                $service->nom
            );

            DB::afterCommit(function () use ($demandeStage, $affectation, $service): void {
                try {
                    $stagiaire = $demandeStage->user;
                    $chefsDepartement = $this->userRepository->activeByRole(User::ROLE_CHEF_DEPARTEMENT);

                    if ($stagiaire) {
                        $stagiaire->notify(new DepartmentAssignedNotification(
                            title: 'Département attribué',
                            message: "Votre demande {$demandeStage->reference} a été affectée au département {$service->nom}.",
                            url: route('stagiaire.dashboard'),
                            level: 'success'
                        ));
                    }

                    if ($chefsDepartement->isNotEmpty()) {
                        Notification::send($chefsDepartement, new DepartmentAssignedNotification(
                            title: 'Nouvelle affectation',
                            message: "Le dossier {$demandeStage->reference} a été affecté au département {$service->nom}.",
                            url: route('chef-departement.dashboard'),
                            level: 'info'
                        ));
                    }
                } catch (Throwable $exception) {
                    report($exception);
                }
            });

            return $affectation->fresh(['demandeStage.user.stagiaire', 'service']);
        });
    }

}
