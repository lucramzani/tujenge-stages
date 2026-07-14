<?php

namespace App\Services\DRH;

use App\Models\DemandeStage;
use App\Models\HistoriqueDemande;
use App\Models\User;
use App\Notifications\StageEventNotification;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DemandeStageDecisionService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {
    }

    public function accepter(DemandeStage $demandeStage, User $drh): DemandeStage
    {
        $this->assertDrh($drh);
        $this->assertCanBeTreatedByDrh($demandeStage);

        return DB::transaction(function () use ($demandeStage, $drh): DemandeStage {
            $statutAvant = $demandeStage->statut;

            $demandeStage->update([
                'statut' => DemandeStage::STATUT_ACCEPTEE,
                'motif' => null,
            ]);

            HistoriqueDemande::create([
                'demande_stage_id' => $demandeStage->id,
                'user_id' => $drh->id,
                'statut_avant' => $statutAvant,
                'statut_apres' => DemandeStage::STATUT_ACCEPTEE,
                'motif' => 'Validation de la demande par le DRH.',
            ]);

            $this->activityLogService->logDemandeDecision(
                $demandeStage->id,
                $drh->id,
                $demandeStage->reference,
                DemandeStage::STATUT_ACCEPTEE
            );

            DB::afterCommit(function () use ($demandeStage): void {
                $demandeStage->user?->notify(new StageEventNotification(
                    title: 'Demande validée',
                    message: "Votre demande {$demandeStage->reference} a été validée par le DRH.",
                    url: route('stagiaire.demandes.show', $demandeStage),
                    level: 'info'
                ));
            });

            return $demandeStage->refresh()->load(['user.stagiaire', 'documents', 'historiques.user']);
        });
    }

    public function refuser(DemandeStage $demandeStage, User $drh, string $motif): DemandeStage
    {
        $this->assertDrh($drh);
        $this->assertCanBeTreatedByDrh($demandeStage);

        if (blank($motif)) {
            throw new InvalidArgumentException('Le motif de refus est obligatoire.');
        }

        return DB::transaction(function () use ($demandeStage, $drh, $motif): DemandeStage {
            $statutAvant = $demandeStage->statut;

            $demandeStage->update([
                'statut' => DemandeStage::STATUT_REFUSEE,
                'motif' => $motif,
            ]);

            HistoriqueDemande::create([
                'demande_stage_id' => $demandeStage->id,
                'user_id' => $drh->id,
                'statut_avant' => $statutAvant,
                'statut_apres' => DemandeStage::STATUT_REFUSEE,
                'motif' => $motif,
            ]);

            $this->activityLogService->logDemandeDecision(
                $demandeStage->id,
                $drh->id,
                $demandeStage->reference,
                DemandeStage::STATUT_REFUSEE
            );

            DB::afterCommit(function () use ($demandeStage, $motif): void {
                $demandeStage->user?->notify(new StageEventNotification(
                    title: 'Demande refusée',
                    message: "Votre demande {$demandeStage->reference} a été refusée par le DRH. Motif : {$motif}",
                    url: route('stagiaire.demandes.show', $demandeStage),
                    level: 'warning'
                ));
            });

            return $demandeStage->refresh()->load(['user.stagiaire', 'documents', 'historiques.user']);
        });
    }

    public function annuler(DemandeStage $demandeStage, User $drh, string $motif): DemandeStage
    {
        $this->assertDrh($drh);
        $this->assertCanBeTreatedByDrh($demandeStage);

        if (blank($motif)) {
            throw new InvalidArgumentException('Le motif d\'annulation est obligatoire.');
        }

        return DB::transaction(function () use ($demandeStage, $drh, $motif): DemandeStage {
            $statutAvant = $demandeStage->statut;

            $demandeStage->update([
                'statut' => DemandeStage::STATUT_ANNULEE_DRH,
                'motif' => $motif,
            ]);

            HistoriqueDemande::create([
                'demande_stage_id' => $demandeStage->id,
                'user_id' => $drh->id,
                'statut_avant' => $statutAvant,
                'statut_apres' => DemandeStage::STATUT_ANNULEE_DRH,
                'motif' => $motif,
            ]);

            $this->activityLogService->logDemandeDecision(
                $demandeStage->id,
                $drh->id,
                $demandeStage->reference,
                DemandeStage::STATUT_ANNULEE_DRH
            );

            DB::afterCommit(function () use ($demandeStage, $motif): void {
                $demandeStage->user?->notify(new StageEventNotification(
                    title: 'Demande annulée par le DRH',
                    message: "Votre demande {$demandeStage->reference} a été annulée par le DRH. Motif : {$motif}",
                    url: route('stagiaire.demandes.show', $demandeStage),
                    level: 'danger'
                ));
            });

            return $demandeStage->refresh()->load(['user.stagiaire', 'documents', 'historiques.user']);
        });
    }

    private function assertDrh(User $drh): void
    {
        if ($drh->role !== User::ROLE_DRH) {
            throw new InvalidArgumentException('Accès non autorisé.');
        }
    }

    private function assertCanBeTreatedByDrh(DemandeStage $demandeStage): void
    {
        if (! in_array($demandeStage->statut, [DemandeStage::STATUT_SOUMISE, DemandeStage::STATUT_EN_ATTENTE_DRH], true)) {
            throw new InvalidArgumentException('Cette demande ne peut plus être traitée par le DRH.');
        }
    }
}
