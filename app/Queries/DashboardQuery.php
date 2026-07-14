<?php

namespace App\Queries;

use App\Enums\DemandeStageStatus;
use App\Models\ActivityLog;
use App\Models\Affectation;
use App\Models\DemandeStage;
use App\Models\Encadreur;
use App\Models\Service;
use App\Models\User;

class DashboardQuery
{
    public function admin(): array
    {
        $userSummary = User::query()
            ->selectRaw('COUNT(*) as total_users, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_users')
            ->first();

        $usersByRole = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role')
            ->all();

        $demandesSummary = DemandeStage::query()
            ->selectRaw(
                'SUM(CASE WHEN statut IN (?, ?) THEN 1 ELSE 0 END) as demandes_a_traiter, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as demandes_acceptees',
                [DemandeStage::STATUT_SOUMISE, DemandeStage::STATUT_EN_ATTENTE_DRH, DemandeStage::STATUT_ACCEPTEE]
            )
            ->first();

        return [
            'total_users' => (int) ($userSummary?->total_users ?? 0),
            'active_users' => (int) ($userSummary?->active_users ?? 0),
            'total_services' => Service::count(),
            'total_encadreurs' => Encadreur::count(),
            'users_by_role' => $this->normalizeRoles($usersByRole),
            'demandes_a_traiter' => (int) ($demandesSummary?->demandes_a_traiter ?? 0),
            'demandes_acceptees' => (int) ($demandesSummary?->demandes_acceptees ?? 0),
            'recent_logs' => ActivityLog::query()
                ->with('user')
                ->latest()
                ->take(10)
                ->get(),
        ];
    }

    public function drh(): array
    {
        $demandesSummary = DemandeStage::query()
            ->selectRaw(
                'COUNT(*) as total, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as soumise, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as en_attente_drh, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as annulee_drh, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as acceptee, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as refusee',
                [
                    DemandeStage::STATUT_SOUMISE,
                    DemandeStage::STATUT_EN_ATTENTE_DRH,
                    DemandeStage::STATUT_ANNULEE_DRH,
                    DemandeStage::STATUT_ACCEPTEE,
                    DemandeStage::STATUT_REFUSEE,
                ]
            )
            ->first();

        $demandes = DemandeStage::query()
            ->with(['user.stagiaire', 'affectation.service', 'affectation.encadreur.user'])
            ->latest()
            ->take(5)
            ->get();

        $affectations = Affectation::query()
            ->with(['demandeStage.user.stagiaire', 'service', 'encadreur.user'])
            ->latest()
            ->take(5)
            ->get();

        return [
            'stats' => [
                'total' => (int) ($demandesSummary?->total ?? 0),
                'soumise' => (int) ($demandesSummary?->soumise ?? 0),
                'en_attente_drh' => (int) ($demandesSummary?->en_attente_drh ?? 0),
                'annulee_drh' => (int) ($demandesSummary?->annulee_drh ?? 0),
                'acceptee' => (int) ($demandesSummary?->acceptee ?? 0),
                'refusee' => (int) ($demandesSummary?->refusee ?? 0),
                'a_traiter' => (int) ($demandesSummary?->soumise ?? 0) + (int) ($demandesSummary?->en_attente_drh ?? 0),
                'a_affecter' => DemandeStage::query()
                    ->where('statut', DemandeStage::STATUT_ACCEPTEE)
                    ->whereDoesntHave('affectation')
                    ->count(),
                'affectees' => Affectation::count(),
            ],
            'recentes' => $demandes,
            'affectationsRecentes' => $affectations,
        ];
    }

    public function chefDepartement(): array
    {
        $stageSummary = Affectation::query()
            ->selectRaw(
                'COUNT(*) as total, '.
                'SUM(CASE WHEN statut = ? AND encadreur_id IS NULL THEN 1 ELSE 0 END) as a_affecter, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as a_demarrer, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as en_cours, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as termines',
                [
                    Affectation::STATUT_EN_ATTENTE_ENCADREUR,
                    Affectation::STATUT_EN_ATTENTE_DEBUT,
                    Affectation::STATUT_EN_COURS,
                    Affectation::STATUT_TERMINE,
                ]
            )
            ->first();

        $stats = [
            'stages_a_affecter' => (int) ($stageSummary?->a_affecter ?? 0),
            'stages_a_demarrer' => (int) ($stageSummary?->a_demarrer ?? 0),
            'stages_en_cours' => (int) ($stageSummary?->en_cours ?? 0),
            'stages_termines' => (int) ($stageSummary?->termines ?? 0),
            'encadreurs' => Encadreur::count(),
        ];

        return [
            'stats' => $stats,
            'stages' => Affectation::query()
                ->with(['demandeStage.user.stagiaire', 'service', 'encadreur.user'])
                ->where('statut', Affectation::STATUT_EN_ATTENTE_ENCADREUR)
                ->whereNull('encadreur_id')
                ->latest()
                ->take(6)
                ->get(),
        ];
    }

    public function encadreur(User $user): array
    {
        $encadreur = $user->encadreur;

        $affectations = Affectation::query()
            ->with(['demandeStage.user.stagiaire', 'service', 'observations.user'])
            ->when($encadreur, fn ($query) => $query->where('encadreur_id', $encadreur->id))
            ->latest()
            ->take(5)
            ->get();

        $summary = $encadreur
            ? Affectation::query()
                ->where('encadreur_id', $encadreur->id)
                ->selectRaw(
                    'COUNT(*) as total, '.
                    'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as a_demarrer, '.
                    'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as en_cours, '.
                    'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as termines',
                    [
                        Affectation::STATUT_EN_ATTENTE_DEBUT,
                        Affectation::STATUT_EN_COURS,
                        Affectation::STATUT_TERMINE,
                    ]
                )
                ->first()
            : null;

        $stats = [
            'total' => (int) ($summary?->total ?? 0),
            'a_demarrer' => (int) ($summary?->a_demarrer ?? 0),
            'en_cours' => (int) ($summary?->en_cours ?? 0),
            'termines' => (int) ($summary?->termines ?? 0),
        ];

        return [
            'stats' => $stats,
            'affectations' => $affectations,
        ];
    }

    public function stagiaire(User $user): array
    {
        $demandes = $user->demandesStage()
            ->with(['affectation.service', 'affectation.encadreur.user', 'documents'])
            ->latest()
            ->take(5)
            ->get();

        $derniereDemande = $user->demandesStage()
            ->with([
                'affectation.service',
                'affectation.encadreur.user',
                'affectation.observations.user',
                'documents',
                'historiques.user',
            ])
            ->latest()
            ->first();

        $stageCourant = $derniereDemande?->affectation
            && in_array($derniereDemande->affectation->statut, [
                Affectation::STATUT_EN_ATTENTE_DEBUT,
                Affectation::STATUT_EN_COURS,
            ], true)
            ? $derniereDemande->affectation
            : null;

        $summary = DemandeStage::query()
            ->where('user_id', $user->id)
            ->selectRaw(
                'COUNT(*) as total, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as soumises, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as acceptees, '.
                'SUM(CASE WHEN statut = ? THEN 1 ELSE 0 END) as refusees',
                [
                    DemandeStage::STATUT_SOUMISE,
                    DemandeStage::STATUT_ACCEPTEE,
                    DemandeStage::STATUT_REFUSEE,
                ]
            )
            ->first();

        return [
            'stats' => [
                'total' => (int) ($summary?->total ?? 0),
                'soumises' => (int) ($summary?->soumises ?? 0),
                'acceptees' => (int) ($summary?->acceptees ?? 0),
                'refusees' => (int) ($summary?->refusees ?? 0),
                'profil_complete' => (bool) $user->stagiaire?->isComplete(),
            ],
            'demandes' => $demandes,
            'derniereDemande' => $derniereDemande,
            'stageCourant' => $stageCourant,
            'stageActif' => $stageCourant,
            'timeline' => $this->buildTimeline($derniereDemande),
            'stagiaire' => $user->stagiaire,
        ];
    }

    /**
     * @param array<string, int|string|null> $roles
     *
     * @return array<string, int>
     */
    private function normalizeRoles(array $roles): array
    {
        return [
            User::ROLE_ADMIN => (int) ($roles[User::ROLE_ADMIN] ?? 0),
            User::ROLE_DRH => (int) ($roles[User::ROLE_DRH] ?? 0),
            User::ROLE_CHEF_DEPARTEMENT => (int) ($roles[User::ROLE_CHEF_DEPARTEMENT] ?? 0),
            User::ROLE_ENCADREUR => (int) ($roles[User::ROLE_ENCADREUR] ?? 0),
            User::ROLE_STAGIAIRE => (int) ($roles[User::ROLE_STAGIAIRE] ?? 0),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildTimeline(?DemandeStage $demandeStage): array
    {
        if (! $demandeStage) {
            return [];
        }

        $events = [];

        $events[] = [
            'date' => $demandeStage->created_at,
            'title' => 'Demande soumise',
            'description' => 'La demande de stage a été envoyée.',
            'level' => 'info',
        ];

        foreach ($demandeStage->historiques->sortBy('created_at') as $historique) {
            if ((string) $historique->statut_apres === DemandeStageStatus::Soumise->value) {
                continue;
            }

            $statusLabel = DemandeStageStatus::tryFrom((string) $historique->statut_apres)?->label()
                ?? (string) $historique->statut_apres;

            $events[] = [
                'date' => $historique->created_at,
                'title' => 'Changement de statut',
                'description' => trim(
                    sprintf(
                        'Statut : %s%s',
                        $statusLabel,
                        $historique->motif ? ' - '.$historique->motif : ''
                    )
                ),
                'level' => 'warning',
            ];
        }

        if ($demandeStage->affectation) {
            $events[] = [
                'date' => $demandeStage->affectation->created_at,
                'title' => 'Département affecté',
                'description' => sprintf(
                    'Affectation au service %s.',
                    $demandeStage->affectation->service?->nom ?? 'inconnu'
                ),
                'level' => 'success',
            ];

            if ($demandeStage->affectation->started_at) {
                $events[] = [
                    'date' => $demandeStage->affectation->started_at,
                    'title' => 'Stage démarré',
                    'description' => 'Le stage a officiellement commencé.',
                    'level' => 'info',
                ];
            }

            foreach ($demandeStage->affectation->observations->sortBy('created_at') as $observation) {
                $events[] = [
                    'date' => $observation->created_at,
                    'title' => 'Observation encadreur',
                    'description' => $observation->contenu,
                    'level' => 'info',
                ];
            }

            if ($demandeStage->affectation->termine_at) {
                $events[] = [
                    'date' => $demandeStage->affectation->termine_at,
                    'title' => $demandeStage->affectation->isClosed() ? $demandeStage->affectation->statusLabel() : 'Clôture du stage',
                    'description' => $demandeStage->affectation->motif_fin ?: 'Le stage a été clôturé.',
                    'level' => $demandeStage->affectation->statut === Affectation::STATUT_TERMINE ? 'success' : 'danger',
                ];
            }
        }

        usort($events, static function (array $left, array $right): int {
            $leftDate = $left['date']?->getTimestamp() ?? 0;
            $rightDate = $right['date']?->getTimestamp() ?? 0;

            return $leftDate <=> $rightDate;
        });

        return $events;
    }
}
