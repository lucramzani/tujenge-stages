<?php

namespace App\Models;

use App\Enums\DemandeStageStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DemandeStage extends Model
{
    use HasFactory;

    public const STATUT_SOUMISE = DemandeStageStatus::Soumise->value;
    public const STATUT_EN_ATTENTE_DRH = DemandeStageStatus::EnAttenteDrh->value;
    public const STATUT_ANNULEE_DRH = DemandeStageStatus::AnnuleeDrh->value;
    public const STATUT_ACCEPTEE = DemandeStageStatus::Acceptee->value;
    public const STATUT_AFFECTEE = DemandeStageStatus::Affectee->value;
    public const STATUT_REFUSEE = DemandeStageStatus::Refusee->value;

    protected $table = 'demandes_stage';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reference',
        'user_id',
        'objet',
        'date_debut',
        'date_fin',
        'date_debut_stage',
        'statut',
        'motif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'date_debut_stage' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $demandeStage): void {
            $demandeStage->active_submission_key = in_array($demandeStage->statut, DemandeStageStatus::activeValues(), true)
                ? $demandeStage->user_id
                : null;
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function historiques(): HasMany
    {
        return $this->hasMany(HistoriqueDemande::class);
    }

    public function affectation(): HasOne
    {
        return $this->hasOne(Affectation::class);
    }

    public function statusEnum(): ?DemandeStageStatus
    {
        return DemandeStageStatus::tryFrom((string) $this->statut);
    }

    public function isActiveSubmission(): bool
    {
        return $this->statusEnum()?->isActive() ?? false;
    }

    public function isAwaitingDrhDecision(): bool
    {
        return in_array($this->statut, [self::STATUT_SOUMISE, self::STATUT_EN_ATTENTE_DRH, 'EN_ATTENTE'], true);
    }

    public function isOnHoldByDrh(): bool
    {
        return $this->statut === self::STATUT_EN_ATTENTE_DRH;
    }

    public function isCancelledByDrh(): bool
    {
        return $this->statut === self::STATUT_ANNULEE_DRH;
    }

    public function isValidatedByDrh(): bool
    {
        return $this->statut === self::STATUT_ACCEPTEE;
    }

    public function isAssigned(): bool
    {
        return $this->statut === self::STATUT_AFFECTEE;
    }

    public function statusLabel(): string
    {
        return match ($this->statusEnum()) {
            DemandeStageStatus::Soumise => 'Soumise',
            DemandeStageStatus::EnAttenteDrh => 'En attente DRH',
            DemandeStageStatus::AnnuleeDrh => 'Annulée par le DRH',
            DemandeStageStatus::Acceptee => 'Acceptée',
            DemandeStageStatus::Affectee => 'Affectée',
            DemandeStageStatus::Refusee => 'Refusée',
            default => $this->statut === 'EN_ATTENTE' ? 'En attente DRH' : (string) $this->statut,
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->statusEnum()) {
            DemandeStageStatus::Soumise => 'bg-blue-50 text-blue-700 ring-blue-200',
            DemandeStageStatus::EnAttenteDrh => 'bg-violet-50 text-violet-700 ring-violet-200',
            DemandeStageStatus::AnnuleeDrh => 'bg-slate-100 text-slate-700 ring-slate-200',
            DemandeStageStatus::Acceptee => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            DemandeStageStatus::Affectee => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            DemandeStageStatus::Refusee => 'bg-rose-50 text-rose-700 ring-rose-200',
            default => $this->statut === 'EN_ATTENTE' ? 'bg-amber-50 text-amber-700 ring-amber-200' : 'bg-slate-50 text-slate-700 ring-slate-200',
        };
    }
}
