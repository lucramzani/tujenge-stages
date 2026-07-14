<?php

namespace App\Services\Encadreur;

use App\Models\Affectation;
use App\Models\User;
use App\Notifications\StageEventNotification;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AffectationOutcomeService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {
    }

    public function report(Affectation $affectation, User $encadreurUser, string $statut, ?string $motifFin = null): Affectation
    {
        if (! $encadreurUser->isEncadreur()) {
            throw ValidationException::withMessages([
                'statut' => 'Acces non autorise.',
            ]);
        }

        if ((int) $affectation->encadreur?->user_id !== (int) $encadreurUser->id) {
            throw ValidationException::withMessages([
                'statut' => 'Vous ne pouvez modifier que vos propres stagiaires.',
            ]);
        }

        if ($affectation->isClosed()) {
            throw ValidationException::withMessages([
                'statut' => 'Ce stage a deja ete cloture.',
            ]);
        }

        if (! in_array($statut, [
            Affectation::STATUT_TERMINE,
            Affectation::STATUT_ABANDONNE,
            Affectation::STATUT_AUTRE,
        ], true)) {
            throw ValidationException::withMessages([
                'statut' => 'Statut invalide.',
            ]);
        }

        if (in_array($statut, [Affectation::STATUT_ABANDONNE, Affectation::STATUT_AUTRE], true) && blank($motifFin)) {
            throw ValidationException::withMessages([
                'motif_fin' => 'Le motif est obligatoire pour une interruption du stage.',
            ]);
        }

        return DB::transaction(function () use ($affectation, $encadreurUser, $statut, $motifFin): Affectation {
            $affectation->update([
                'statut' => $statut,
                'termine_at' => now(),
                'motif_fin' => $motifFin,
            ]);

            $reference = $affectation->demandeStage?->reference ?? 'N/A';
            $nomStagiaire = $affectation->demandeStage?->user?->name ?? 'Stagiaire';
            $serviceNom = $affectation->service?->nom ?? 'service';

            $this->activityLogService->logAffectationClosure(
                $affectation->id,
                $encadreurUser->id,
                $reference,
                $statut,
                $motifFin
            );

            $title = $statut === Affectation::STATUT_TERMINE
                ? 'Stage terminé'
                : 'Stage interrompu';

            $message = $statut === Affectation::STATUT_TERMINE
                ? "Le stage {$reference} a été signalé comme terminé par votre encadreur."
                : "Le stage {$reference} a été signalé comme interrompu par votre encadreur.";

            $affectation->demandeStage?->user?->notify(new StageEventNotification(
                title: $title,
                message: $message,
                url: route('stagiaire.dashboard'),
                level: $statut === Affectation::STATUT_TERMINE ? 'success' : 'warning'
            ));

            User::query()
                ->where('role', User::ROLE_DRH)
                ->get()
                ->each(function (User $drh) use ($affectation, $reference, $nomStagiaire, $serviceNom, $statut, $motifFin): void {
                    $drh->notify(new StageEventNotification(
                        title: $statut === Affectation::STATUT_TERMINE ? 'Stage terminé' : 'Stage interrompu',
                        message: $statut === Affectation::STATUT_TERMINE
                            ? "Le stage {$reference} de {$nomStagiaire} au service {$serviceNom} est terminé."
                            : "Le stage {$reference} de {$nomStagiaire} au service {$serviceNom} a été interrompu.",
                        url: route('drh.affectations.index'),
                        level: $statut === Affectation::STATUT_TERMINE ? 'success' : 'warning'
                    ));
                });

            return $affectation->refresh();
        });
    }
}
