<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Affectation extends Model
{
    public const STATUT_EN_COURS = 'EN_COURS';
    public const STATUT_EN_ATTENTE_ENCADREUR = 'EN_ATTENTE_ENCADREUR';
    public const STATUT_EN_ATTENTE_DEBUT = 'EN_ATTENTE_DEBUT';
    public const STATUT_TERMINE = 'TERMINE';
    public const STATUT_ABANDONNE = 'ABANDONNE';
    public const STATUT_AUTRE = 'AUTRE';

    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'demande_stage_id',
        'service_id',
        'encadreur_id',
        'statut',
        'started_at',
        'termine_at',
        'motif_fin',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'termine_at' => 'datetime',
        ];
    }

    public function demandeStage(): BelongsTo
    {
        return $this->belongsTo(DemandeStage::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function encadreur(): BelongsTo
    {
        return $this->belongsTo(Encadreur::class)->withTrashed();
    }

    public function attestation(): HasOne
    {
        return $this->hasOne(Attestation::class);
    }

    public function observations(): HasMany
    {
        return $this->hasMany(StageObservation::class);
    }

    public function statusBadgeClass(): string
    {
        return match (strtoupper((string) $this->statut)) {
            self::STATUT_EN_ATTENTE_ENCADREUR => 'bg-violet-50 text-violet-700 ring-violet-200',
            self::STATUT_EN_ATTENTE_DEBUT => 'bg-cyan-50 text-cyan-700 ring-cyan-200',
            self::STATUT_EN_COURS => 'bg-blue-50 text-blue-700 ring-blue-200',
            self::STATUT_TERMINE => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            self::STATUT_ABANDONNE => 'bg-rose-50 text-rose-700 ring-rose-200',
            self::STATUT_AUTRE => 'bg-amber-50 text-amber-800 ring-amber-200',
            default => 'bg-slate-50 text-slate-700 ring-slate-200',
        };
    }

    public function statusLabel(): string
    {
        return match (strtoupper((string) $this->statut)) {
            self::STATUT_EN_ATTENTE_ENCADREUR => 'En attente d\'encadreur',
            self::STATUT_EN_ATTENTE_DEBUT => 'En attente de démarrage',
            self::STATUT_EN_COURS => 'En cours',
            self::STATUT_TERMINE => 'Terminé',
            self::STATUT_ABANDONNE => 'Abandonné',
            self::STATUT_AUTRE => 'Autre interruption',
            default => (string) $this->statut,
        };
    }

    public function isClosed(): bool
    {
        return in_array($this->statut, [
            self::STATUT_TERMINE,
            self::STATUT_ABANDONNE,
            self::STATUT_AUTRE,
        ], true);
    }

    public function needsSupervisor(): bool
    {
        return $this->statut === self::STATUT_EN_ATTENTE_ENCADREUR && blank($this->encadreur_id);
    }

    public function isAwaitingStart(): bool
    {
        return $this->statut === self::STATUT_EN_ATTENTE_DEBUT;
    }

    public function isInProgress(): bool
    {
        return $this->statut === self::STATUT_EN_COURS;
    }

    public function canStart(): bool
    {
        return $this->isAwaitingStart() && filled($this->encadreur_id);
    }

    public function canReceiveObservations(): bool
    {
        return $this->isInProgress();
    }
}
