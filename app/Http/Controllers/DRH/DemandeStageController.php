<?php

namespace App\Http\Controllers\DRH;

use App\Http\Controllers\Controller;
use App\Http\Requests\DRH\AcceptDemandeRequest;
use App\Http\Requests\DRH\CancelDemandeRequest;
use App\Http\Requests\DRH\HoldDemandeRequest;
use App\Http\Requests\DRH\RejectDemandeRequest;
use App\Models\DemandeStage;
use App\Services\DRH\DemandeStageDecisionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemandeStageController extends Controller
{
    public function __construct(
        private readonly DemandeStageDecisionService $decisionService
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', DemandeStage::class);

        $statut = $request->string('statut')->toString();

        $demandes = DemandeStage::query()
            ->with(['user.stagiaire', 'documents', 'historiques.user'])
            ->withCount('documents')
            ->when($statut, fn (Builder $query) => $query->where('statut', $statut))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => DemandeStage::count(),
            'soumise' => DemandeStage::where('statut', DemandeStage::STATUT_SOUMISE)->count(),
            'en_attente_drh' => DemandeStage::where('statut', DemandeStage::STATUT_EN_ATTENTE_DRH)->count(),
            'annulee_drh' => DemandeStage::where('statut', DemandeStage::STATUT_ANNULEE_DRH)->count(),
            'acceptee' => DemandeStage::where('statut', DemandeStage::STATUT_ACCEPTEE)->count(),
            'refusee' => DemandeStage::where('statut', DemandeStage::STATUT_REFUSEE)->count(),
        ];

        return view('drh.demandes.index', compact('demandes', 'stats', 'statut'));
    }

    public function show(DemandeStage $demandeStage): View
    {
        $this->authorize('view', $demandeStage);

        $demandeStage->load(['user.stagiaire', 'documents', 'historiques.user']);

        return view('drh.demandes.show', compact('demandeStage'));
    }

    public function valider(AcceptDemandeRequest $request, DemandeStage $demandeStage): RedirectResponse
    {
        $this->authorize('decide', $demandeStage);

        $this->decisionService->accepter($demandeStage, $request->user());

        return redirect()
            ->route('drh.demandes.show', $demandeStage)
            ->with('status', 'Demande validée avec succès.');
    }

    public function mettreEnAttente(HoldDemandeRequest $request, DemandeStage $demandeStage): RedirectResponse
    {
        $this->authorize('decide', $demandeStage);

        $this->decisionService->mettreEnAttente($demandeStage, $request->user(), $request->validated()['motif']);

        return redirect()
            ->route('drh.demandes.show', $demandeStage)
            ->with('status', 'Demande mise en attente avec succes.');
    }

    public function refuser(RejectDemandeRequest $request, DemandeStage $demandeStage): RedirectResponse
    {
        $this->authorize('decide', $demandeStage);

        $this->decisionService->refuser($demandeStage, $request->user(), $request->validated()['motif']);

        return redirect()
            ->route('drh.demandes.show', $demandeStage)
            ->with('status', 'Demande refusée avec succès.');
    }

    public function annuler(CancelDemandeRequest $request, DemandeStage $demandeStage): RedirectResponse
    {
        $this->authorize('decide', $demandeStage);

        $this->decisionService->annuler($demandeStage, $request->user(), $request->validated()['motif']);

        return redirect()
            ->route('drh.demandes.show', $demandeStage)
            ->with('status', 'Demande annulée avec succès.');
    }
}
