<?php

namespace App\Http\Controllers\DRH;

use App\Actions\DRH\AssignDepartmentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\DRH\StoreAffectationRequest;
use App\Models\Affectation;
use App\Models\DemandeStage;
use App\Services\ActivityLogService;
use App\Services\DRH\AffectationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AffectationController extends Controller
{
    public function __construct(
        private readonly AffectationService $affectationService,
        private readonly AssignDepartmentAction $assignDepartmentAction,
        private readonly ActivityLogService $activityLogService
    ) {
    }

    public function index(): View
    {
        $this->authorize('viewAny', Affectation::class);

        $demandes = $this->affectationService->paginateValidatedWithoutAssignment(10);
        $affectations = $this->affectationService->latestAssignments(10);

        return view('drh.affectations.index', compact('demandes', 'affectations'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Affectation::class);

        $demandeStageId = $request->integer('demande_stage_id');
        $selectedDemande = $demandeStageId
            ? $this->affectationService->findValidatedWithoutAssignmentOrFail($demandeStageId)
            : $this->affectationService->firstValidatedWithoutAssignment();

        $demandes = $this->affectationService->paginateValidatedWithoutAssignment(10);
        $services = $this->affectationService->servicesForAssignment();

        return view('drh.affectations.create', compact('selectedDemande', 'demandes', 'services'));
    }

    public function show(DemandeStage $demandeStage): View
    {
        $this->authorize('view', $demandeStage);

        $selectedDemande = $this->affectationService->findValidatedWithoutAssignmentOrFail($demandeStage->id);

        return view('drh.affectations.show', compact('selectedDemande'));
    }

    public function store(StoreAffectationRequest $request): RedirectResponse
    {
        $this->authorize('create', Affectation::class);

        $this->assignDepartmentAction->execute($request->user(), $request->validated());

        return redirect()
            ->route('drh.affectations.index')
            ->with('status', 'Affectation créée avec succès.');
    }

    public function terminer(Affectation $affectation): RedirectResponse
    {
        $this->authorize('terminate', $affectation);

        if ($affectation->statut === Affectation::STATUT_TERMINE) {
            return redirect()
                ->route('drh.affectations.index')
                ->with('status', 'Ce stage est deja marque comme termine.');
        }

        $affectation->update([
            'statut' => Affectation::STATUT_TERMINE,
            'termine_at' => now(),
        ]);

        $this->activityLogService->logAffectationTermination(
            $affectation->id,
            auth()->id() ?? 0,
            $affectation->demandeStage?->reference ?? 'N/A'
        );

        return redirect()
            ->route('drh.affectations.index')
            ->with('status', 'Stage marque comme termine. Vous pouvez generer l\'attestation.');
    }
}
