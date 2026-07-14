<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_DRH = 'drh';
    public const ROLE_CHEF_DEPARTEMENT = 'chef_departement';
    public const ROLE_ENCADREUR = 'encadreur';
    public const ROLE_STAGIAIRE = 'stagiaire';

    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function demandesStage(): HasMany
    {
        return $this->hasMany(DemandeStage::class);
    }

    public function stagiaire(): HasOne
    {
        return $this->hasOne(Stagiaire::class);
    }

    public function historiquesDemandes(): HasMany
    {
        return $this->hasMany(HistoriqueDemande::class);
    }

    public function encadreur(): HasOne
    {
        return $this->hasOne(Encadreur::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function stageObservations(): HasMany
    {
        return $this->hasMany(StageObservation::class);
    }

    public function attestationsCreees(): HasMany
    {
        return $this->hasMany(Attestation::class, 'cree_par');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeByRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isDrh(): bool
    {
        return $this->role === self::ROLE_DRH;
    }

    public function isChefDepartement(): bool
    {
        return $this->role === self::ROLE_CHEF_DEPARTEMENT;
    }

    public function isEncadreur(): bool
    {
        return $this->role === self::ROLE_ENCADREUR;
    }

    public function isStagiaire(): bool
    {
        return $this->role === self::ROLE_STAGIAIRE;
    }

    public function activer(): void
    {
        $this->update(['is_active' => true]);
    }

    public function desactiver(): void
    {
        $this->update(['is_active' => false]);
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public function roleLabel(): string
    {
        return UserRole::tryFrom($this->role)?->label() ?? $this->role;
    }

    public function roleEnum(): ?UserRole
    {
        return UserRole::tryFrom($this->role);
    }
}
