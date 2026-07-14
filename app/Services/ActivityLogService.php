<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Encadreur;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    public function log(
        int $userId,
        string $action,
        ?string $modelType = null,
        ?int $modelId = null,
        ?string $description = null,
        ?array $metadata = null
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => $userId,
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $description,
            'metadata' => $metadata,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    public function logUserCreation(int $userId, int $actorId, string $userName, string $role): void
    {
        $this->log(
            userId: $actorId,
            action: 'user.created',
            modelType: User::class,
            modelId: $userId,
            description: "Création de l'utilisateur « {$userName} » avec le rôle {$role}.",
        );
    }

    public function logUserUpdate(int $userId, int $actorId, string $userName): void
    {
        $this->log(
            userId: $actorId,
            action: 'user.updated',
            modelType: User::class,
            modelId: $userId,
            description: "Modification de l'utilisateur « {$userName} ».",
        );
    }

    public function logUserActivation(int $userId, int $actorId, string $userName, string $action): void
    {
        $label = $action === 'activer' ? 'activé' : 'désactivé';
        $this->log(
            userId: $actorId,
            action: "user.{$action}",
            modelType: User::class,
            modelId: $userId,
            description: "Utilisateur « {$userName} » {$label}.",
        );
    }

    public function logUserPasswordReset(int $userId, int $actorId, string $userName): void
    {
        $this->log(
            userId: $actorId,
            action: 'user.password_reset',
            modelType: User::class,
            modelId: $userId,
            description: "Réinitialisation du mot de passe de l'utilisateur « {$userName} ».",
        );
    }

    public function logServiceCreation(int $serviceId, int $actorId, string $serviceName): void
    {
        $this->log(
            userId: $actorId,
            action: 'service.created',
            modelType: Service::class,
            modelId: $serviceId,
            description: "Création du service « {$serviceName} ».",
        );
    }

    public function logServiceUpdate(int $serviceId, int $actorId, string $serviceName): void
    {
        $this->log(
            userId: $actorId,
            action: 'service.updated',
            modelType: Service::class,
            modelId: $serviceId,
            description: "Modification du service « {$serviceName} ».",
        );
    }

    public function logServiceDeletion(int $serviceId, int $actorId, string $serviceName): void
    {
        $this->log(
            userId: $actorId,
            action: 'service.deleted',
            modelType: Service::class,
            modelId: $serviceId,
            description: "Suppression du service « {$serviceName} ».",
        );
    }

    public function logEncadreurCreation(int $encadreurId, int $actorId, string $encadreurName): void
    {
        $this->log(
            userId: $actorId,
            action: 'encadreur.created',
            modelType: Encadreur::class,
            modelId: $encadreurId,
            description: "Ajout de l'encadreur « {$encadreurName} ».",
        );
    }

    public function logEncadreurUpdate(int $encadreurId, int $actorId, string $encadreurName): void
    {
        $this->log(
            userId: $actorId,
            action: 'encadreur.updated',
            modelType: Encadreur::class,
            modelId: $encadreurId,
            description: "Modification de l'encadreur « {$encadreurName} ».",
        );
    }

    public function logDemandeCreation(int $demandeId, int $actorId, string $reference): void
    {
        $this->log(
            userId: $actorId,
            action: 'demande.created',
            modelType: \App\Models\DemandeStage::class,
            modelId: $demandeId,
            description: "Soumission de la demande de stage « {$reference} ».",
        );
    }

    public function logDemandeDecision(int $demandeId, int $actorId, string $reference, string $statut): void
    {
        $this->log(
            userId: $actorId,
            action: 'demande.'.strtolower($statut),
            modelType: \App\Models\DemandeStage::class,
            modelId: $demandeId,
            description: "Décision {$statut} pour la demande « {$reference} ».",
        );
    }

    public function logAffectationCreation(int $affectationId, int $actorId, string $reference): void
    {
        $this->log(
            userId: $actorId,
            action: 'affectation.created',
            modelType: \App\Models\Affectation::class,
            modelId: $affectationId,
            description: "Création de l'affectation pour la demande « {$reference} ».",
        );
    }

    public function logSupervisorAssignment(int $affectationId, int $actorId, string $reference, string $encadreurName): void
    {
        $this->log(
            userId: $actorId,
            action: 'stage.supervisor_assigned',
            modelType: \App\Models\Affectation::class,
            modelId: $affectationId,
            description: "Affectation de l'encadreur {$encadreurName} au stage « {$reference} ».",
        );
    }

    public function logStageStarted(int $affectationId, int $actorId, string $reference): void
    {
        $this->log(
            userId: $actorId,
            action: 'stage.started',
            modelType: \App\Models\Affectation::class,
            modelId: $affectationId,
            description: "Démarrage du stage « {$reference} ».",
        );
    }

    public function logStageObservationCreated(int $observationId, int $actorId, string $reference): void
    {
        $this->log(
            userId: $actorId,
            action: 'stage.observation_added',
            modelType: \App\Models\StageObservation::class,
            modelId: $observationId,
            description: "Ajout d'une observation pour le stage « {$reference} ».",
        );
    }

    public function logStageCompleted(int $affectationId, int $actorId, string $reference): void
    {
        $this->log(
            userId: $actorId,
            action: 'stage.completed',
            modelType: \App\Models\Affectation::class,
            modelId: $affectationId,
            description: "Clôture avec succès du stage « {$reference} ».",
        );
    }

    public function logStageAbandoned(int $affectationId, int $actorId, string $reference, ?string $motif = null): void
    {
        $description = "Déclaration d'abandon du stage « {$reference} ».".($motif ? " Motif: {$motif}" : '');

        $this->log(
            userId: $actorId,
            action: 'stage.abandoned',
            modelType: \App\Models\Affectation::class,
            modelId: $affectationId,
            description: $description,
        );
    }

    public function logDemandeAssignment(int $demandeId, int $actorId, string $reference, string $serviceName): void
    {
        $this->log(
            userId: $actorId,
            action: 'demande.affectee',
            modelType: \App\Models\DemandeStage::class,
            modelId: $demandeId,
            description: "Affectation de la demande « {$reference} » au département {$serviceName}.",
        );
    }

    public function logAffectationTermination(int $affectationId, int $actorId, string $reference): void
    {
        $this->log(
            userId: $actorId,
            action: 'affectation.terminated',
            modelType: \App\Models\Affectation::class,
            modelId: $affectationId,
            description: "Stage terminé pour la demande « {$reference} ».",
        );
    }

    public function logAffectationClosure(int $affectationId, int $actorId, string $reference, string $statut, ?string $motif = null): void
    {
        $action = match ($statut) {
            \App\Models\Affectation::STATUT_TERMINE => 'affectation.terminated',
            \App\Models\Affectation::STATUT_ABANDONNE => 'affectation.abandoned',
            \App\Models\Affectation::STATUT_AUTRE => 'affectation.interrupted',
            default => 'affectation.closed',
        };

        $description = match ($statut) {
            \App\Models\Affectation::STATUT_TERMINE => "Stage terminé pour la demande « {$reference} ».",
            \App\Models\Affectation::STATUT_ABANDONNE => "Stage abandonné pour la demande « {$reference} ». ".($motif ? "Motif: {$motif}" : ''),
            \App\Models\Affectation::STATUT_AUTRE => "Stage interrompu pour la demande « {$reference} ». ".($motif ? "Motif: {$motif}" : ''),
            default => "Clôture du stage pour la demande « {$reference} ».",
        };

        $this->log(
            userId: $actorId,
            action: $action,
            modelType: \App\Models\Affectation::class,
            modelId: $affectationId,
            description: trim($description),
        );
    }

    public function logAttestationCreation(int $attestationId, int $actorId, string $numero): void
    {
        $this->log(
            userId: $actorId,
            action: 'attestation.created',
            modelType: \App\Models\Attestation::class,
            modelId: $attestationId,
            description: "Génération de l'attestation « {$numero} ».",
        );
    }

    public function logBlockedDeletion(int $actorId, string $subject, string $reason): void
    {
        $this->log(
            userId: $actorId,
            action: 'delete.blocked',
            description: "Suppression protégée de {$subject}. {$reason}",
        );
    }

    public function actionLabel(string $action): string
    {
        return match ($action) {
            'user.created' => 'Création utilisateur',
            'user.updated' => 'Modification utilisateur',
            'user.activer' => 'Activation utilisateur',
            'user.desactiver' => 'Désactivation utilisateur',
            'user.password_reset' => 'Réinitialisation mot de passe',
            'service.created' => 'Création service',
            'service.updated' => 'Modification service',
            'service.deleted' => 'Suppression service',
            'encadreur.created' => 'Ajout encadreur',
            'encadreur.updated' => 'Modification encadreur',
            'demande.created' => 'Soumission demande',
            'demande.acceptee' => 'Demande acceptée',
            'demande.affectee' => 'Demande affectée',
            'demande.refusee' => 'Demande refusée',
            'demande.en_attente' => 'Demande en attente',
            'affectation.created' => 'Affectation créée',
            'stage.supervisor_assigned' => 'Encadreur affecté',
            'stage.started' => 'Stage démarré',
            'stage.observation_added' => 'Observation ajoutée',
            'stage.completed' => 'Stage terminé',
            'stage.abandoned' => 'Stage abandonné',
            'affectation.terminated' => 'Stage terminé',
            'affectation.abandoned' => 'Stage abandonné',
            'affectation.interrupted' => 'Stage interrompu',
            'affectation.closed' => 'Stage clôturé',
            'attestation.created' => 'Attestation générée',
            'delete.blocked' => 'Suppression protégée',
            default => $action,
        };
    }
}
