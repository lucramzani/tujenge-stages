<?php

namespace App\Http\Controllers\Stagiaire;

use App\Actions\SubmitDemandeStageAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Stagiaire\StoreDemandeStageRequest;
use App\Models\DemandeStage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemandeStageController extends Controller
{
    public function index(Request $request, SubmitDemandeStageAction $action): View
    {
        $canSubmit = $request->user() !== null
            ? $action->canSubmit($request->user())
            : false;

        $demandes = $request->user()
            ->demandesStage()
            ->withCount('documents')
            ->latest()
            ->paginate(10);

        return view('stagiaire.demandes.index', compact('demandes', 'canSubmit'));
    }

    public function create(Request $request, SubmitDemandeStageAction $action): View
    {
        $this->authorize('create', DemandeStage::class);

        return view('stagiaire.demandes.create', [
            'canSubmit' => $action->canSubmit($request->user()),
        ]);
    }

    public function store(StoreDemandeStageRequest $request, SubmitDemandeStageAction $action): RedirectResponse
    {
        $this->authorize('create', DemandeStage::class);

        $action->execute(
            $request->user(),
            $request->validated(),
            $request->file('lettre')
        );

        return redirect()
            ->route('stagiaire.demandes.index')
            ->with('status', 'Demande de stage soumise avec succes.');
    }

    public function show(DemandeStage $demandeStage): View
    {
        $this->authorize('view', $demandeStage);

        $demandeStage->load(['documents', 'user']);

        return view('stagiaire.demandes.show', compact('demandeStage'));
    }
}
