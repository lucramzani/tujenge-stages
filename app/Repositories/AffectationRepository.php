<?php

namespace App\Repositories;

use App\Enums\DemandeStageStatus;
use App\Models\Affectation;
use App\Models\DemandeStage;
use App\Models\Encadreur;
use App\Models\HistoriqueDemande;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

class AffectationRepository
{
    public function paginateValidatedWithoutAssignment(int $perPage = 10): LengthAwarePaginator
    {
        return DemandeStage::query()
            ->with(['user.stagiaire', 'documents'])
            ->withCount('documents')
            ->where('statut', DemandeStageStatus::Acceptee->value)
            ->whereDoesntHave('affectation')
            ->latest()
            ->paginate($perPage);
    }

    public function findValidatedWithoutAssignmentOrFail(int $demandeStageId): DemandeStage
    {
        $demandeStage = DemandeStage::query()
            ->with(['user.stagiaire', 'documents', 'historiques.user', 'affectation.service', 'affectation.encadreur.user'])
            ->findOrFail($demandeStageId);

        if ($demandeStage->statut !== DemandeStageStatus::Acceptee->value || $demandeStage->affectation()->exists()) {
            throw (new ModelNotFoundException())->setModel(DemandeStage::class, [$demandeStageId]);
        }

        return $demandeStage;
    }

    public function firstValidatedWithoutAssignment(): ?DemandeStage
    {
        return DemandeStage::query()
            ->with(['user.stagiaire', 'documents'])
            ->where('statut', DemandeStageStatus::Acceptee->value)
            ->whereDoesntHave('affectation')
            ->latest()
            ->first();
    }

    /**
     * @return Collection<int, Affectation>
     */
    public function latestAssignments(int $limit = 10): Collection
    {
        return Affectation::query()
            ->with(['demandeStage.user.stagiaire', 'service', 'encadreur.user', 'attestation'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * @return Collection<int, Service>
     */
    public function servicesForAssignment(): Collection
    {
        return Service::query()
            ->orderBy('nom')
            ->get();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function encadreursForAssignment(): Collection
    {
        return Encadreur::query()
            ->with(['user', 'service'])
            ->withCount('affectations')
            ->orderBy('user_id')
            ->get()
            ->map(static function (Encadreur $encadreur): array {
                return [
                    'id' => $encadreur->id,
                    'user_id' => $encadreur->user_id,
                    'service_id' => $encadreur->service_id,
                    'nom' => $encadreur->user?->name,
                    'service_nom' => $encadreur->service?->nom,
                    'capacite_max' => $encadreur->capacite_max,
                    'affectations_count' => $encadreur->affectations_count,
                    'reste' => max(0, $encadreur->capacite_max - $encadreur->affectations_count),
                    'complet' => $encadreur->affectations_count >= $encadreur->capacite_max,
                ];
            });
    }

    public function lockValidatedDemandForAssignment(int $demandeStageId): DemandeStage
    {
        return DemandeStage::query()
            ->whereKey($demandeStageId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function findServiceOrFail(int $serviceId): Service
    {
        return Service::query()->findOrFail($serviceId);
    }

    public function findEncadreurOrFail(int $encadreurId): Encadreur
    {
        return Encadreur::query()
            ->with(['user', 'service'])
            ->withCount('affectations')
            ->findOrFail($encadreurId);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): Affectation
    {
        return Affectation::create($data);
    }

    public function updateDemandeStatus(DemandeStage $demandeStage, string $status): DemandeStage
    {
        $demandeStage->update([
            'statut' => $status,
        ]);

        return $demandeStage->refresh();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createHistorique(DemandeStage $demandeStage, User $user, array $data): HistoriqueDemande
    {
        return $demandeStage->historiques()->create([
            'user_id' => $user->id,
            'statut_avant' => $data['statut_avant'],
            'statut_apres' => $data['statut_apres'],
            'motif' => $data['motif'] ?? null,
        ]);
    }
}
