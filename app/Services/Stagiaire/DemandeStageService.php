<?php

namespace App\Services\Stagiaire;

use App\Enums\DemandeStageStatus;
use App\Models\DemandeStage;
use App\Models\User;
use App\Notifications\DemandeStageSoumiseNotification;
use App\Repositories\DemandeStageRepository;
use App\Repositories\UserRepository;
use App\Services\ActivityLogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DemandeStageService
{
    public function __construct(
        private readonly DemandeStageRepository $demandes,
        private readonly UserRepository $users,
        private readonly ActivityLogService $activityLogs,
    ) {
    }

    public function canSubmit(User $user): bool
    {
        return ! $this->demandes->hasActiveSubmissionForUser($user->id);
    }

    /**
     * @param array{date_debut:string,date_fin:string} $data
     */
    public function submit(User $user, array $data, UploadedFile $lettre): DemandeStage
    {
        if (! $this->canSubmit($user)) {
            throw ValidationException::withMessages([
                'demande' => 'Une seule demande active est autorisée par stagiaire jusqu’à la clôture du dossier en cours.',
            ]);
        }

        $storedPath = null;

        for ($attempt = 1; $attempt <= 3; $attempt++) {
            try {
                return DB::transaction(function () use ($user, $data, $lettre, &$storedPath): DemandeStage {
                    $this->assertCanStillSubmit($user);

                $reference = $this->generateReference();
                $storedPath = $this->storeLetter($reference, $lettre);

                $demande = $this->demandes->create([
                    'reference' => $reference,
                    'user_id' => $user->id,
                    'objet' => 'demande de stage',
                    'date_debut' => $data['date_debut'],
                    'date_fin' => $data['date_fin'],
                    'statut' => DemandeStageStatus::Soumise->value,
                    'motif' => null,
                ]);

                $this->demandes->createDocument($demande, [
                    'type_document' => 'lettre_recommandation',
                    'nom_original' => $lettre->getClientOriginalName(),
                    'chemin_fichier' => $storedPath,
                    'extension' => strtolower($lettre->getClientOriginalExtension() ?: $lettre->extension() ?: 'pdf'),
                    'taille' => $lettre->getSize() ?: 0,
                ]);

                $this->demandes->createHistorique($demande, $user, [
                    'statut_avant' => 'AUCUN',
                    'statut_apres' => DemandeStageStatus::Soumise->value,
                ]);

                $demande = $this->demandes->findWithRelations($demande);

                $this->activityLogs->logDemandeCreation(
                    $demande->id,
                    $user->id,
                    $demande->reference
                );

                DB::afterCommit(function () use ($demande, $user): void {
                    try {
                        $this->notifyDrh($demande, $user);
                    } catch (\Throwable) {
                        // La demande reste valide même si la notification échoue.
                    }
                });

                return $demande;
                });
            } catch (QueryException $exception) {
                if ($storedPath) {
                    Storage::disk('public')->delete($storedPath);
                }

                if ($this->isDuplicateActiveSubmission($exception)) {
                    throw ValidationException::withMessages([
                        'demande' => 'Une seule demande active est autorisée par stagiaire.',
                    ]);
                }

                if ($this->isDuplicateReference($exception) && $attempt < 3) {
                    continue;
                }

                throw $exception;
            } catch (\Throwable $throwable) {
                if ($storedPath) {
                    Storage::disk('public')->delete($storedPath);
                }

                throw $throwable;
            }
        }

        throw new \RuntimeException('Unable to submit the stage request.');
    }

    public function generateReference(): string
    {
        $year = now()->year;
        $lastReference = DemandeStage::query()
            ->where('reference', 'like', "TJG-{$year}-%")
            ->orderByDesc('reference')
            ->value('reference');

        $sequence = $lastReference ? ((int) substr($lastReference, -5)) + 1 : 1;

        return sprintf('TJG-%d-%05d', $year, $sequence);
    }

    private function storeLetter(string $reference, UploadedFile $letter): string
    {
        $directory = sprintf('demandes-stage/%s/lettre', $reference);
        $filename = (string) Str::uuid().'.'.($letter->getClientOriginalExtension() ?: $letter->extension() ?: 'pdf');

        return $letter->storeAs($directory, $filename, 'public');
    }

    private function notifyDrh(DemandeStage $demandeStage, User $stagiaire): void
    {
        $this->users
            ->activeByRole(User::ROLE_DRH)
            ->each(fn (User $drh) => $drh->notify(new DemandeStageSoumiseNotification(
                reference: $demandeStage->reference,
                stagiaireNom: $stagiaire->name,
                url: route('drh.demandes.show', $demandeStage)
            )));
    }

    private function isDuplicateActiveSubmission(QueryException $exception): bool
    {
        return (int) $exception->getCode() === 23000
            && str_contains($exception->getMessage(), 'demandes_stage_active_submission_key_unique');
    }

    private function isDuplicateReference(QueryException $exception): bool
    {
        return (int) $exception->getCode() === 23000
            && (
                str_contains($exception->getMessage(), 'demandes_stage_reference_unique')
                || str_contains($exception->getMessage(), 'Duplicate entry')
            );
    }

    private function assertCanStillSubmit(User $user): void
    {
        if ($this->canSubmit($user)) {
            return;
        }

        throw ValidationException::withMessages([
            'demande' => 'Une seule demande active est autorisée par stagiaire jusqu’à la clôture du dossier en cours.',
        ]);
    }
}
