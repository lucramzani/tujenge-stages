<?php

namespace App\Repositories;

use App\Models\Affectation;
use App\Models\Encadreur;
use App\Models\StageObservation;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class StageRepository
{
    public function paginateWithoutSupervisor(int $perPage = 10): LengthAwarePaginator
    {
        return Affectation::query()
            ->with(['demandeStage.user.stagiaire', 'service', 'encadreur.user'])
            ->where('statut', Affectation::STATUT_EN_ATTENTE_ENCADREUR)
            ->whereNull('encadreur_id')
            ->latest()
            ->paginate($perPage);
    }

    public function paginateForEncadreur(int $encadreurId, int $perPage = 10): LengthAwarePaginator
    {
        return Affectation::query()
            ->with(['demandeStage.user.stagiaire', 'service', 'encadreur.user'])
            ->where('encadreur_id', $encadreurId)
            ->latest()
            ->paginate($perPage);
    }

    public function findWithoutSupervisorOrFail(int $id): Affectation
    {
        $stage = Affectation::query()
            ->with(['demandeStage.user.stagiaire', 'demandeStage.documents', 'service', 'encadreur.user'])
            ->findOrFail($id);

        if (! $stage->needsSupervisor()) {
            throw (new ModelNotFoundException())->setModel(Affectation::class, [$id]);
        }

        return $stage;
    }

    public function findForChefOrFail(int $id): Affectation
    {
        return Affectation::query()
            ->with([
                'demandeStage.user.stagiaire',
                'demandeStage.documents',
                'service',
                'encadreur.user',
                'observations.user',
            ])
            ->findOrFail($id);
    }

    public function lockWithoutSupervisorOrFail(int $id): Affectation
    {
        $stage = Affectation::query()
            ->whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();

        if (! $stage->needsSupervisor()) {
            throw (new ModelNotFoundException())->setModel(Affectation::class, [$id]);
        }

        return $stage;
    }

    public function findForEncadreurOrFail(int $id, int $encadreurId): Affectation
    {
        $stage = Affectation::query()
            ->with(['demandeStage.user.stagiaire', 'demandeStage.documents', 'service', 'encadreur.user', 'observations.user'])
            ->whereKey($id)
            ->where('encadreur_id', $encadreurId)
            ->firstOrFail();

        return $stage;
    }

    public function lockForEncadreurOrFail(int $id, int $encadreurId): Affectation
    {
        $stage = Affectation::query()
            ->with(['demandeStage.user.stagiaire', 'demandeStage.documents', 'service', 'encadreur.user', 'observations.user'])
            ->whereKey($id)
            ->where('encadreur_id', $encadreurId)
            ->lockForUpdate()
            ->firstOrFail();

        return $stage;
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function availableEncadreursForStage(Affectation $stage): Collection
    {
        return Encadreur::query()
            ->with(['user', 'service'])
            ->withCount('affectations')
            ->where('service_id', $stage->service_id)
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

    public function findEncadreurOrFail(int $encadreurId): Encadreur
    {
        return Encadreur::query()
            ->with(['user', 'service'])
            ->withCount('affectations')
            ->findOrFail($encadreurId);
    }

    public function assignSupervisor(Affectation $stage, Encadreur $encadreur): Affectation
    {
        $stage->update([
            'encadreur_id' => $encadreur->id,
            'statut' => Affectation::STATUT_EN_ATTENTE_DEBUT,
            'started_at' => null,
        ]);

        return $stage->refresh()->load(['demandeStage.user.stagiaire', 'service', 'encadreur.user']);
    }

    public function startStage(Affectation $stage): Affectation
    {
        $stage->update([
            'statut' => Affectation::STATUT_EN_COURS,
            'started_at' => now(),
        ]);

        return $stage->refresh()->load(['demandeStage.user.stagiaire', 'service', 'encadreur.user', 'observations.user']);
    }

    public function completeStage(Affectation $stage): Affectation
    {
        $stage->update([
            'statut' => Affectation::STATUT_TERMINE,
            'termine_at' => now(),
            'motif_fin' => null,
        ]);

        return $stage->refresh()->load(['demandeStage.user.stagiaire', 'service', 'encadreur.user', 'observations.user']);
    }

    public function abandonStage(Affectation $stage, string $motifFin): Affectation
    {
        $stage->update([
            'statut' => Affectation::STATUT_ABANDONNE,
            'termine_at' => now(),
            'motif_fin' => $motifFin,
        ]);

        return $stage->refresh()->load(['demandeStage.user.stagiaire', 'service', 'encadreur.user', 'observations.user']);
    }

    public function createObservation(Affectation $stage, User $user, string $contenu): StageObservation
    {
        return $stage->observations()->create([
            'user_id' => $user->id,
            'contenu' => $contenu,
        ])->refresh()->load(['user', 'affectation']);
    }
}
