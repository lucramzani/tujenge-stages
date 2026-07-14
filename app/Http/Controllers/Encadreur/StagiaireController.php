<?php

namespace App\Http\Controllers\Encadreur;

use App\Actions\Encadreur\AbandonStageAction;
use App\Actions\Encadreur\AddObservationAction;
use App\Actions\Encadreur\CompleteStageAction;
use App\Actions\Encadreur\StartStageAction;
use App\Http\Controllers\Controller;
use App\Models\Affectation;
use App\Http\Requests\Encadreur\AbandonStageRequest;
use App\Http\Requests\Encadreur\CompleteStageRequest;
use App\Http\Requests\Encadreur\StartStageRequest;
use App\Http\Requests\Encadreur\StoreStageObservationRequest;
use App\Http\Requests\Stagiaire\StoreDailyNoteRequest;
use App\Models\StageObservation;
use App\Services\Encadreur\StageService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class StagiaireController extends Controller
{
    public function __construct(
        private readonly StageService $stageService,
        private readonly StartStageAction $startStageAction,
        private readonly AddObservationAction $addObservationAction,
        private readonly CompleteStageAction $completeStageAction,
        private readonly AbandonStageAction $abandonStageAction
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Affectation::class);

        $affectations = $this->stageService->paginateForEncadreur($request->user(), 10);

        return view('encadreur.stagiaires.index', compact('affectations'));
    }

    public function show(Request $request, Affectation $affectation): View
    {
        $this->authorize('view', $affectation);

        $stage = $this->stageService->findForEncadreurOrFail($request->user(), $affectation->id);

        return view('encadreur.stagiaires.show', ['affectation' => $stage]);
    }

    public function start(StartStageRequest $request, Affectation $affectation): RedirectResponse
    {
        $updatedStage = $this->startStageAction->execute($request->user(), $affectation->id);

        return redirect()
            ->route('encadreur.stagiaires.show', $updatedStage)
            ->with('status', 'Le stage a été démarré avec succès.');
    }

    public function storeObservation(StoreStageObservationRequest $request, Affectation $affectation): RedirectResponse
    {
        $observation = $this->addObservationAction->execute(
            $request->user(),
            $affectation->id,
            $request->validated()['contenu']
        );

        return redirect()
            ->route('encadreur.stagiaires.show', $observation->affectation_id)
            ->with('status', 'L’observation a été ajoutée avec succès.');
    }

    public function exportDailyNotesPdf(Request $request, Affectation $affectation)
    {
        $this->authorize('view', $affectation);

        $notes = $affectation->observations()
            ->where('source', 'stagiaire')
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at')
            ->get();

        $filename = 'notes-'.($affectation->demandeStage?->reference ?? 'stage').'-'.now()->format('Y-m-d_His').'.pdf';

        return Pdf::loadView('stagiaire.notes.pdf', [
            'affectation' => $affectation->load(['demandeStage.user', 'service', 'encadreur.user']),
            'notes' => $notes,
            'generatedAt' => now(),
        ])->download($filename);
    }

    public function storeDailyNote(StoreDailyNoteRequest $request, Affectation $affectation): RedirectResponse
    {
        $this->authorize('createDailyNote', $affectation);

        $payload = [
            'user_id' => $request->user()->id,
            'contenu' => $request->validated()['contenu'],
        ];

        if (Schema::hasColumn('stage_observations', 'source')) {
            $payload['source'] = 'stagiaire';
        }

        if (Schema::hasColumn('stage_observations', 'is_approved')) {
            $payload['is_approved'] = false;
        }

        $observation = $affectation->observations()->create($payload);

        return redirect()
            ->route('stagiaire.dashboard')
            ->with('status', 'Ta note du jour a été envoyée à l’encadreur pour validation.');
    }

    public function approveDailyNote(Request $request, Affectation $affectation, StageObservation $observation): RedirectResponse
    {
        $this->authorize('approveDailyNote', $affectation);

        if ((int) $observation->affectation_id !== (int) $affectation->id) {
            abort(404);
        }

        $observation->update([
            'is_approved' => true,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('status', 'La note du jour a été approuvée.');
    }

    public function complete(CompleteStageRequest $request, Affectation $affectation): RedirectResponse
    {
        $updatedStage = $this->completeStageAction->execute($request->user(), $affectation->id);

        return redirect()
            ->route('encadreur.stagiaires.show', $updatedStage)
            ->with('status', 'Le stage a été terminé avec succès.');
    }

    public function abandon(AbandonStageRequest $request, Affectation $affectation): RedirectResponse
    {
        $updatedStage = $this->abandonStageAction->execute(
            $request->user(),
            $affectation->id,
            $request->validated()['motif_fin']
        );

        return redirect()
            ->route('encadreur.stagiaires.show', $updatedStage)
            ->with('status', 'L’abandon du stage a été enregistré avec succès.');
    }
}
