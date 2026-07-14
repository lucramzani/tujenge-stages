<?php

namespace App\Enums;

enum DemandeStageStatus: string
{
    case Soumise = 'SOUMISE';
    case EnAttenteDrh = 'EN_ATTENTE_DRH';
    case AnnuleeDrh = 'ANNULEE_DRH';
    case Acceptee = 'ACCEPTEE';
    case Affectee = 'AFFECTEE';
    case Refusee = 'REFUSEE';

    public function label(): string
    {
        return match ($this) {
            self::Soumise => 'Soumise',
            self::EnAttenteDrh => 'En attente DRH',
            self::AnnuleeDrh => 'Annulée par le DRH',
            self::Acceptee => 'Acceptée',
            self::Affectee => 'Affectée',
            self::Refusee => 'Refusée',
        };
    }

    public function isActive(): bool
    {
        return in_array($this, [
            self::Soumise,
            self::EnAttenteDrh,
            self::Acceptee,
            self::Affectee,
        ], true);
    }

    /**
     * @return array<int, string>
     */
    public static function activeValues(): array
    {
        return array_map(
            static fn (self $status): string => $status->value,
            [self::Soumise, self::EnAttenteDrh, self::Acceptee, self::Affectee]
        );
    }
}
