<?php

namespace App\Services\Encadreur;

use App\Enums\UserRole;
use App\Models\Affectation;
use App\Models\Encadreur;
use App\Models\StageObservation;
use App\Models\User;
use App\Notifications\StageEventNotification;
use App\Repositories\StageRepository;
use App\Repositories\UserRepository;
use App\Services\ActivityLogService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StageService
{
    public function __construct(
        private readonly StageRepository $stageRepository,
        private readonly UserRepository $userRepository,
        private readonly ActivityLogService $activityLogService
    ) {
    }

    public function paginateForEncadreur(User $actor, int $perPage = 10): LengthAwarePaginator
    {
        $encadreur = $this->resolveEncadreur($actor);

        return $this->stageRepository->paginateForEncadreur($encadreur->id, $perPage);
    }

    public function findForEncadreurOrFail(User $actor, int $stageId): Affectation
    {
        $encadreur = $this->resolveEncadreur($actor);

        return $this->stageRepository->findForEncadreurOrFail($stageId, $encadreur->id);
    }

    public function start(User $actor, int $stageId): Affectation
    {
        $encadreur = $this->resolveEncadreur($actor);

        return DB::transaction(function () use ($actor, $encadreur, $stageId): Affectation {
            $stage = $this->stageRepository->lockForEncadreurOrFail($stageId, $encadreur->id);

            if (! $stage->canStart()) {
                throw ValidationException::withMessages([
                    'affectation_id' => 'Ce stage ne peut pas encore démarrer.',
                ]);
            }

            $updatedStage = $this->stageRepository->startStage($stage);

            $reference = $updatedStage->demandeStage?->reference ?? 'N/A';
            $nomStagiaire = $updatedStage->demandeStage?->user?->name ?? 'Stagiaire';
            $serviceNom = $updatedStage->service?->nom ?? 'service';

            $this->activityLogService->logStageStarted(
                $updatedStage->id,
                $actor->id,
                $reference
            );

            DB::afterCommit(function () use ($updatedStage, $reference, $nomStagiaire, $serviceNom): void {
                $message = "Votre stage {$reference} a officiellement démarré au service {$serviceNom}.";

                $updatedStage->demandeStage?->user?->notify(new StageEventNotification(
                    title: 'Stage démarré',
                    message: $message,
                    url: route('stagiaire.dashboard'),
                    level: 'success'
                ));

                $this->notifyDrh(
                    title: 'Stage démarré',
                    message: "Le stage {$reference} de {$nomStagiaire} au service {$serviceNom} a démarré.",
                    url: route('drh.affectations.index'),
                    level: 'info'
                );
            });

            return $updatedStage;
        });
    }

    public function addObservation(User $actor, int $stageId, string $contenu): StageObservation
    {
        $encadreur = $this->resolveEncadreur($actor);

        return DB::transaction(function () use ($actor, $encadreur, $stageId, $contenu): StageObservation {
            $stage = $this->stageRepository->lockForEncadreurOrFail($stageId, $encadreur->id);

            if (! $stage->canReceiveObservations()) {
                throw ValidationException::withMessages([
                    'affectation_id' => 'Les observations ne sont possibles que pour un stage en cours.',
                ]);
            }

            $observation = $this->stageRepository->createObservation($stage, $actor, $contenu);

            $reference = $stage->demandeStage?->reference ?? 'N/A';
            $nomStagiaire = $stage->demandeStage?->user?->name ?? 'Stagiaire';
            $serviceNom = $stage->service?->nom ?? 'service';

            $this->activityLogService->logStageObservationCreated(
                $observation->id,
                $actor->id,
                $reference
            );

            DB::afterCommit(function () use ($stage, $observation, $reference, $nomStagiaire, $serviceNom): void {
                $message = mb_strimwidth(trim((string) $observation->contenu), 0, 180, '...');

                $stage->demandeStage?->user?->notify(new StageEventNotification(
                    title: 'Nouvelle observation',
                    message: "Une observation a été ajoutée à votre stage {$reference} : {$message}",
                    url: route('stagiaire.dashboard'),
                    level: 'info'
                ));

                $this->notifyDrh(
                    title: 'Observation ajoutée',
                    message: "Une observation a été ajoutée pour le stage {$reference} de {$nomStagiaire} au service {$serviceNom}.",
                    url: route('drh.affectations.index'),
                    level: 'info'
                );
            });

            return $observation;
        });
    }

    public function complete(User $actor, int $stageId): Affectation
    {
        $encadreur = $this->resolveEncadreur($actor);

        return DB::transaction(function () use ($actor, $encadreur, $stageId): Affectation {
            $stage = $this->stageRepository->lockForEncadreurOrFail($stageId, $encadreur->id);

            if (! $stage->canReceiveObservations()) {
                throw ValidationException::withMessages([
                    'affectation_id' => 'Ce stage ne peut pas être clôturé.',
                ]);
            }

            $updatedStage = $this->stageRepository->completeStage($stage);

            $reference = $updatedStage->demandeStage?->reference ?? 'N/A';
            $nomStagiaire = $updatedStage->demandeStage?->user?->name ?? 'Stagiaire';
            $serviceNom = $updatedStage->service?->nom ?? 'service';

            $this->activityLogService->logStageCompleted(
                $updatedStage->id,
                $actor->id,
                $reference
            );

            DB::afterCommit(function () use ($updatedStage, $reference, $nomStagiaire, $serviceNom): void {
                $updatedStage->demandeStage?->user?->notify(new StageEventNotification(
                    title: 'Stage terminé',
                    message: "Votre stage {$reference} au service {$serviceNom} est maintenant terminé.",
                    url: route('stagiaire.dashboard'),
                    level: 'success'
                ));

                $this->notifyDrh(
                    title: 'Stage terminé',
                    message: "Le stage {$reference} de {$nomStagiaire} au service {$serviceNom} est terminé.",
                    url: route('drh.affectations.index'),
                    level: 'success'
                );
            });

            return $updatedStage;
        });
    }

    public function abandon(User $actor, int $stageId, string $motifFin): Affectation
    {
        $encadreur = $this->resolveEncadreur($actor);

        return DB::transaction(function () use ($actor, $encadreur, $stageId, $motifFin): Affectation {
            $stage = $this->stageRepository->lockForEncadreurOrFail($stageId, $encadreur->id);

            if (! $stage->canReceiveObservations()) {
                throw ValidationException::withMessages([
                    'affectation_id' => 'Ce stage ne peut pas être abandonné.',
                ]);
            }

            $updatedStage = $this->stageRepository->abandonStage($stage, $motifFin);

            $reference = $updatedStage->demandeStage?->reference ?? 'N/A';
            $nomStagiaire = $updatedStage->demandeStage?->user?->name ?? 'Stagiaire';
            $serviceNom = $updatedStage->service?->nom ?? 'service';

            $this->activityLogService->logStageAbandoned(
                $updatedStage->id,
                $actor->id,
                $reference,
                $motifFin
            );

            DB::afterCommit(function () use ($updatedStage, $reference, $nomStagiaire, $serviceNom, $motifFin): void {
                $updatedStage->demandeStage?->user?->notify(new StageEventNotification(
                    title: 'Stage abandonné',
                    message: "Votre stage {$reference} au service {$serviceNom} a été déclaré abandonné. Motif : {$motifFin}",
                    url: route('stagiaire.dashboard'),
                    level: 'warning'
                ));

                $this->notifyDrh(
                    title: 'Stage abandonné',
                    message: "Le stage {$reference} de {$nomStagiaire} au service {$serviceNom} a été déclaré abandonné.",
                    url: route('drh.affectations.index'),
                    level: 'warning'
                );
            });

            return $updatedStage;
        });
    }

    private function resolveEncadreur(User $actor): Encadreur
    {
        if (! $actor->isEncadreur() || ! $actor->encadreur) {
            throw ValidationException::withMessages([
                'affectation_id' => 'Accès non autorisé.',
            ]);
        }

        return $actor->encadreur;
    }

    private function notifyDrh(string $title, string $message, ?string $url, string $level): void
    {
        /** @var EloquentCollection<int, User> $drhs */
        $drhs = $this->userRepository->activeByRole(UserRole::Drh->value);

        $drhs->each(function (User $drh) use ($title, $message, $url, $level): void {
            $drh->notify(new StageEventNotification(
                title: $title,
                message: $message,
                url: $url,
                level: $level
            ));
        });
    }
}
