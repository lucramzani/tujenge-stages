<?php

namespace App\Http\Controllers\ChefDepartement;

use App\Actions\ChefDepartement\AssignSupervisorAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChefDepartement\AssignSupervisorRequest;
use App\Models\Affectation;
use App\Services\ChefDepartement\StageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StageController extends Controller
{
    public function __construct(
        private readonly StageService $stageService,
        private readonly AssignSupervisorAction $assignSupervisorAction
    ) {
    }

    public function index(): View
    {
        $this->authorize('viewAny', Affectation::class);

        $stages = $this->stageService->paginateWithoutSupervisor(10);

        return view('chef-departement.stages.index', compact('stages'));
    }

    public function show(Affectation $affectation): View
    {
        $this->authorize('view', $affectation);

        $stage = $this->stageService->findForChefOrFail($affectation->id);
        $encadreurs = $this->stageService->availableEncadreursForStage($stage);

        return view('chef-departement.stages.show', compact('stage', 'encadreurs'));
    }

    public function store(AssignSupervisorRequest $request, Affectation $affectation): RedirectResponse
    {
        $this->authorize('assignSupervisor', $affectation);

        $updatedStage = $this->assignSupervisorAction->execute(
            $request->user(),
            $affectation->id,
            (int) $request->validated()['encadreur_id']
        );

        return redirect()
            ->route('chef-departement.stages.show', $updatedStage)
            ->with('status', 'Encadreur affecté avec succès.');
    }
}
