<?php

namespace App\Repositories;

use App\Enums\DemandeStageStatus;
use App\Models\DemandeStage;
use App\Models\Document;
use App\Models\HistoriqueDemande;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

class DemandeStageRepository
{
    public function hasActiveSubmissionForUser(int $userId): bool
    {
        return DemandeStage::query()
            ->where('user_id', $userId)
            ->whereIn('statut', DemandeStageStatus::activeValues())
            ->exists();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): DemandeStage
    {
        return DemandeStage::create($data);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createDocument(DemandeStage $demandeStage, array $data): Document
    {
        return $demandeStage->documents()->create($data);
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

    public function findWithRelations(DemandeStage $demandeStage): DemandeStage
    {
        return $demandeStage->fresh(['user.stagiaire', 'documents', 'historiques.user']);
    }

    public function paginatePendingForDrh(int $perPage = 10): LengthAwarePaginator
    {
        return DemandeStage::query()
            ->with(['user.stagiaire', 'documents', 'historiques.user'])
            ->withCount('documents')
            ->whereIn('statut', [DemandeStageStatus::Soumise->value, DemandeStageStatus::EnAttenteDrh->value, 'EN_ATTENTE'])
            ->latest()
            ->paginate($perPage);
    }

    public function findPendingForDrhOrFail(int $id): DemandeStage
    {
        $demandeStage = DemandeStage::query()->findOrFail($id);

        if (! $demandeStage->isAwaitingDrhDecision()) {
            throw (new ModelNotFoundException())->setModel(DemandeStage::class, [$id]);
        }

        return $this->findWithRelations($demandeStage);
    }

    public function lockForDecision(int $id): DemandeStage
    {
        return DemandeStage::query()
            ->whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function updateDecision(DemandeStage $demandeStage, string $status, ?string $motif = null): DemandeStage
    {
        $demandeStage->update([
            'statut' => $status,
            'motif' => $motif,
        ]);

        return $demandeStage->refresh();
    }
}
