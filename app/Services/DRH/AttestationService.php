<?php

namespace App\Services\DRH;

use App\Models\Affectation;
use App\Models\Attestation;
use App\Models\User;
use App\Notifications\StageEventNotification;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AttestationService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {
    }

    public function generateNumero(): string
    {
        $year = now()->year;
        $sequence = Attestation::query()
            ->where('numero', 'like', 'ATT-TJG-'.$year.'-%')
            ->count() + 1;

        return sprintf('ATT-TJG-%d-%05d', $year, $sequence);
    }

    public function create(Affectation $affectation, User $drh): Attestation
    {
        if ($drh->role !== 'drh') {
            throw ValidationException::withMessages([
                'affectation_id' => 'Acces non autorise.',
            ]);
        }

        if ($affectation->statut !== Affectation::STATUT_TERMINE) {
            throw ValidationException::withMessages([
                'affectation_id' => 'L\'attestation ne peut etre generee que pour un stage termine.',
            ]);
        }

        if ($affectation->attestation()->exists()) {
            throw ValidationException::withMessages([
                'affectation_id' => 'Une attestation existe deja pour cette affectation.',
            ]);
        }

        return DB::transaction(function () use ($affectation, $drh): Attestation {
            $numero = $this->generateNumero();
            $dateEmission = now()->toDateString();
            $path = 'attestations/'.Str::slug($numero).'.pdf';

            $attestation = Attestation::create([
                'affectation_id' => $affectation->id,
                'numero' => $numero,
                'date_emission' => $dateEmission,
                'cree_par' => $drh->id,
                'chemin_pdf' => $path,
            ]);

            $attestation->load([
                'affectation.demandeStage.user.stagiaire',
                'affectation.service',
                'affectation.encadreur.user',
                'creePar',
            ]);

            Storage::disk('public')->put(
                $path,
                Pdf::loadView('drh.attestations.pdf', [
                    'attestation' => $attestation,
                ])->output()
            );

            $this->activityLogService->logAttestationCreation(
                $attestation->id,
                $drh->id,
                $attestation->numero
            );

            $attestation->affectation?->demandeStage?->user?->notify(new StageEventNotification(
                title: 'Attestation disponible',
                message: "Votre attestation {$attestation->numero} est disponible.",
                url: route('stagiaire.dashboard'),
                level: 'success'
            ));

            $drh->notify(new StageEventNotification(
                title: 'Attestation générée',
                message: "L'attestation {$attestation->numero} a bien été générée.",
                url: route('drh.attestations.show', $attestation),
                level: 'info'
            ));

            return $attestation->refresh()->load([
                'affectation.demandeStage.user.stagiaire',
                'affectation.service',
                'affectation.encadreur.user',
                'creePar',
            ]);
        });
    }
}
