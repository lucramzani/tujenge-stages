<?php

namespace App\Services\Reporting;

use App\Models\Affectation;
use App\Models\DemandeStage;
use App\Models\Encadreur;
use App\Models\Service;
use App\Models\Stagiaire;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReportService
{
    /**
     * Build all report datasets from a single filter set.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function build(array $filters = []): array
    {
        $filters = $this->normalizeFilters($filters);

        $demandesQuery = $this->filteredDemandesQuery($filters);
        $affectationsQuery = $this->filteredAffectationsQuery($filters);

        $statusCounts = (clone $demandesQuery)
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $kpis = [
            'total_demandes' => (clone $demandesQuery)->count(),
            'acceptes' => (int) ($statusCounts[DemandeStage::STATUT_ACCEPTEE] ?? 0),
            'refusees' => (int) ($statusCounts[DemandeStage::STATUT_REFUSEE] ?? 0),
            'en_attente_drh' => (int) ($statusCounts[DemandeStage::STATUT_EN_ATTENTE_DRH] ?? 0),
            'annulees_drh' => (int) ($statusCounts[DemandeStage::STATUT_ANNULEE_DRH] ?? 0),
            'stages_en_cours' => (clone $affectationsQuery)
                ->where('statut', Affectation::STATUT_EN_COURS)
                ->count(),
            'stages_termines' => (clone $affectationsQuery)
                ->where('statut', Affectation::STATUT_TERMINE)
                ->count(),
            'stagiaires' => $this->stagiairesCount($filters),
            'encadreurs' => $this->encadreursCount($filters),
            'duree_moyenne' => $this->averageStageDuration($filters),
        ];

        return [
            'filters' => $filters,
            'kpis' => $kpis,
            'by_university' => $this->groupDemandesByField($filters, 'stagiaires.universite'),
            'by_filiere' => $this->groupDemandesByField($filters, 'stagiaires.filiere'),
            'by_service' => $this->groupAffectationsByField($filters, 'services.nom'),
            'by_status' => $this->statusBreakdown($statusCounts),
            'monthly_evolution' => $this->monthlyEvolution($filters),
            'encadreurs_load' => $this->encadreurLoad($filters),
            'services' => Service::query()->orderBy('nom')->get(['id', 'nom']),
            'universities' => Stagiaire::query()
                ->select('universite')
                ->distinct()
                ->orderBy('universite')
                ->pluck('universite')
                ->filter()
                ->values(),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function normalizeFilters(array $filters): array
    {
        return [
            'year' => (int) ($filters['year'] ?? now()->year),
            'month' => isset($filters['month']) && $filters['month'] !== '' ? (int) $filters['month'] : null,
            'service_id' => isset($filters['service_id']) && $filters['service_id'] !== '' ? (int) $filters['service_id'] : null,
            'universite' => isset($filters['universite']) ? trim((string) $filters['universite']) : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function filteredDemandesQuery(array $filters): Builder
    {
        $query = DemandeStage::query()
            ->when($filters['year'], fn (Builder $query, int $year) => $query->whereYear('created_at', $year))
            ->when($filters['month'], fn (Builder $query, int $month) => $query->whereMonth('created_at', $month))
            ->when($filters['service_id'], function (Builder $query, int $serviceId): void {
                $query->whereHas('affectation', fn (Builder $affectation) => $affectation->where('service_id', $serviceId));
            })
            ->when($filters['universite'], function (Builder $query, string $universite): void {
                $query->whereHas('user.stagiaire', function (Builder $stagiaire) use ($universite): void {
                    $stagiaire->where('universite', 'like', '%'.$universite.'%');
                });
            });

        return $query;
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function filteredAffectationsQuery(array $filters): Builder
    {
        return Affectation::query()
            ->when($filters['year'], fn (Builder $query, int $year) => $query->whereYear('created_at', $year))
            ->when($filters['month'], fn (Builder $query, int $month) => $query->whereMonth('created_at', $month))
            ->when($filters['service_id'], fn (Builder $query, int $serviceId) => $query->where('service_id', $serviceId))
            ->when($filters['universite'], function (Builder $query, string $universite): void {
                $query->whereHas('demandeStage.user.stagiaire', function (Builder $stagiaire) use ($universite): void {
                    $stagiaire->where('universite', 'like', '%'.$universite.'%');
                });
            });
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function stagiairesCount(array $filters): int
    {
        return Stagiaire::query()
            ->when($filters['universite'], fn (Builder $query, string $universite) => $query->where('universite', 'like', '%'.$universite.'%'))
            ->count();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function encadreursCount(array $filters): int
    {
        return Encadreur::query()
            ->when($filters['service_id'], fn (Builder $query, int $serviceId) => $query->where('service_id', $serviceId))
            ->count();
    }

    /**
     * @return array{label: string, total: int}[]
     */
    private function groupDemandesByField(array $filters, string $field): array
    {
        return DemandeStage::query()
            ->join('users', 'demandes_stage.user_id', '=', 'users.id')
            ->join('stagiaires', 'users.id', '=', 'stagiaires.user_id')
            ->when($filters['year'], fn (Builder $query, int $year) => $query->whereYear('demandes_stage.created_at', $year))
            ->when($filters['month'], fn (Builder $query, int $month) => $query->whereMonth('demandes_stage.created_at', $month))
            ->when($filters['service_id'], function (Builder $query, int $serviceId): void {
                $query->whereHas('affectation', fn (Builder $affectation) => $affectation->where('service_id', $serviceId));
            })
            ->when($filters['universite'], function (Builder $query, string $universite): void {
                $query->where('stagiaires.universite', 'like', '%'.$universite.'%');
            })
            ->selectRaw("{$field} as label, COUNT(*) as total")
            ->groupBy($field)
            ->orderByDesc('total')
            ->limit(8)
            ->get()
            ->map(fn ($item) => [
                'label' => (string) $item->label,
                'total' => (int) $item->total,
            ])
            ->all();
    }

    /**
     * @return array{label: string, total: int}[]
     */
    private function groupAffectationsByField(array $filters, string $field): array
    {
        return Affectation::query()
            ->join('services', 'affectations.service_id', '=', 'services.id')
            ->join('demandes_stage', 'affectations.demande_stage_id', '=', 'demandes_stage.id')
            ->join('users', 'demandes_stage.user_id', '=', 'users.id')
            ->join('stagiaires', 'users.id', '=', 'stagiaires.user_id')
            ->when($filters['year'], fn (Builder $query, int $year) => $query->whereYear('affectations.created_at', $year))
            ->when($filters['month'], fn (Builder $query, int $month) => $query->whereMonth('affectations.created_at', $month))
            ->when($filters['service_id'], fn (Builder $query, int $serviceId) => $query->where('affectations.service_id', $serviceId))
            ->when($filters['universite'], fn (Builder $query, string $universite) => $query->where('stagiaires.universite', 'like', '%'.$universite.'%'))
            ->selectRaw("{$field} as label, COUNT(*) as total")
            ->groupBy($field)
            ->orderByDesc('total')
            ->limit(8)
            ->get()
            ->map(fn ($item) => [
                'label' => (string) $item->label,
                'total' => (int) $item->total,
            ])
            ->all();
    }

    /**
     * @param  \Illuminate\Support\Collection<int, mixed>  $statusCounts
     * @return array<int, array{label: string, total: int}>
     */
    private function statusBreakdown(Collection $statusCounts): array
    {
        return collect([
            DemandeStage::STATUT_SOUMISE => 'Soumises',
            DemandeStage::STATUT_EN_ATTENTE_DRH => 'En attente DRH',
            DemandeStage::STATUT_ANNULEE_DRH => 'Annulées par le DRH',
            DemandeStage::STATUT_ACCEPTEE => 'Acceptées',
            DemandeStage::STATUT_REFUSEE => 'Refusées',
        ])->map(function (string $label, string $status) use ($statusCounts): array {
            return [
                'label' => $label,
                'total' => (int) ($statusCounts[$status] ?? 0),
            ];
        })->values()->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{labels: array<int, string>, totals: array<int, int>}
     */
    private function monthlyEvolution(array $filters): array
    {
        $rows = DemandeStage::query()
            ->selectRaw('MONTH(created_at) as month_number, COUNT(*) as total')
            ->whereYear('created_at', $filters['year'])
            ->when($filters['service_id'], function (Builder $query, int $serviceId): void {
                $query->whereHas('affectation', fn (Builder $affectation) => $affectation->where('service_id', $serviceId));
            })
            ->when($filters['universite'], function (Builder $query, string $universite): void {
                $query->whereHas('user.stagiaire', function (Builder $stagiaire) use ($universite): void {
                    $stagiaire->where('universite', 'like', '%'.$universite.'%');
                });
            })
            ->groupBy('month_number')
            ->orderBy('month_number')
            ->get()
            ->keyBy('month_number');

        $labels = [];
        $totals = [];

        for ($month = 1; $month <= 12; $month++) {
            $labels[] = Str::of(Carbon::create()->month($month)->locale('fr')->translatedFormat('F'))->headline()->toString();
            $totals[] = (int) ($rows[$month]->total ?? 0);
        }

        return [
            'labels' => $labels,
            'totals' => $totals,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    private function encadreurLoad(array $filters): array
    {
        return Encadreur::query()
            ->with(['user', 'service'])
            ->when($filters['service_id'], fn (Builder $query, int $serviceId) => $query->where('service_id', $serviceId))
            ->withCount([
                'affectations as affectations_count' => function (Builder $query) use ($filters): void {
                    $query->when($filters['year'], fn (Builder $q, int $year) => $q->whereYear('created_at', $year))
                        ->when($filters['month'], fn (Builder $q, int $month) => $q->whereMonth('created_at', $month))
                        ->when($filters['universite'], function (Builder $q, string $universite): void {
                            $q->whereHas('demandeStage.user.stagiaire', function (Builder $stagiaire) use ($universite): void {
                                $stagiaire->where('universite', 'like', '%'.$universite.'%');
                            });
                        });
                },
            ])
            ->orderByDesc('affectations_count')
            ->limit(10)
            ->get()
            ->map(function (Encadreur $encadreur): array {
                $capacité = max(1, (int) $encadreur->capacite_max);
                $count = (int) $encadreur->affectations_count;

                return [
                    'id' => $encadreur->id,
                    'name' => $encadreur->user?->name,
                    'service' => $encadreur->service?->nom,
                    'specialite' => $encadreur->specialite,
                    'affectations_count' => $count,
                    'capacite_max' => (int) $encadreur->capacite_max,
                    'taux' => round(($count / $capacité) * 100, 1),
                ];
            })
            ->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function averageStageDuration(array $filters): float
    {
        $query = Affectation::query()
            ->where('statut', Affectation::STATUT_TERMINE)
            ->whereNotNull('termine_at')
            ->when($filters['year'], fn (Builder $query, int $year) => $query->whereYear('termine_at', $year))
            ->when($filters['month'], fn (Builder $query, int $month) => $query->whereMonth('termine_at', $month))
            ->when($filters['service_id'], fn (Builder $query, int $serviceId) => $query->where('service_id', $serviceId))
            ->when($filters['universite'], function (Builder $query, string $universite): void {
                $query->whereHas('demandeStage.user.stagiaire', function (Builder $stagiaire) use ($universite): void {
                    $stagiaire->where('universite', 'like', '%'.$universite.'%');
                });
            });

        $average = $query->selectRaw('AVG(TIMESTAMPDIFF(DAY, created_at, termine_at)) as average_duration')->value('average_duration');

        return round((float) ($average ?? 0), 1);
    }
}
