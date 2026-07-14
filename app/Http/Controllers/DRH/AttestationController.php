<?php

namespace App\Http\Controllers\DRH;

use App\Http\Controllers\Controller;
use App\Http\Requests\DRH\StoreAttestationRequest;
use App\Models\Affectation;
use App\Models\Attestation;
use App\Services\DRH\AttestationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AttestationController extends Controller
{
    public function __construct(
        private readonly AttestationService $attestationService
    ) {
    }

    public function index(): View
    {
        $this->authorize('viewAny', Affectation::class);

        $affectations = Affectation::query()
            ->with(['demandeStage.user.stagiaire', 'service', 'encadreur.user'])
            ->where('statut', Affectation::STATUT_TERMINE)
            ->whereDoesntHave('attestation')
            ->latest()
            ->get();

        $attestations = Attestation::query()
            ->with(['affectation.demandeStage.user.stagiaire', 'affectation.service', 'affectation.encadreur.user', 'creePar'])
            ->latest()
            ->paginate(10);

        return view('drh.attestations.index', compact('affectations', 'attestations'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Affectation::class);

        $affectationId = $request->integer('affectation_id');

        $selectedAffectation = null;

        if ($affectationId) {
            $selectedAffectation = Affectation::query()
                ->with(['demandeStage.user.stagiaire', 'service', 'encadreur.user'])
                ->where('statut', Affectation::STATUT_TERMINE)
                ->whereDoesntHave('attestation')
                ->find($affectationId);
        }

        $affectations = Affectation::query()
            ->with(['demandeStage.user.stagiaire', 'service', 'encadreur.user'])
            ->where('statut', Affectation::STATUT_TERMINE)
            ->whereDoesntHave('attestation')
            ->latest()
            ->get();

        return view('drh.attestations.create', compact('selectedAffectation', 'affectations'));
    }

    public function store(StoreAttestationRequest $request): RedirectResponse
    {
        $affectation = Affectation::query()
            ->with(['demandeStage.user.stagiaire', 'service', 'encadreur.user'])
            ->findOrFail($request->integer('affectation_id'));

        $this->authorize('generateAttestation', $affectation);

        $attestation = $this->attestationService->create($affectation, $request->user());

        return redirect()
            ->route('drh.attestations.show', $attestation)
            ->with('status', 'Attestation generee avec succes.');
    }

    public function show(Attestation $attestation): View
    {
        $this->authorize('generateAttestation', $attestation->affectation);

        $attestation->load(['affectation.demandeStage.user.stagiaire', 'affectation.service', 'affectation.encadreur.user', 'creePar']);

        return view('drh.attestations.show', compact('attestation'));
    }

    public function download(Attestation $attestation)
    {
        $this->authorize('generateAttestation', $attestation->affectation);

        abort_unless(Storage::disk('public')->exists($attestation->chemin_pdf), 404);

        return Storage::disk('public')->download(
            $attestation->chemin_pdf,
            $attestation->numero.'.pdf'
        );
    }
}
