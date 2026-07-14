<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Drh = 'drh';
    case ChefDepartement = 'chef_departement';
    case Encadreur = 'encadreur';
    case Stagiaire = 'stagiaire';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrateur',
            self::Drh => 'DRH',
            self::ChefDepartement => 'Chef de Département',
            self::Encadreur => 'Encadreur',
            self::Stagiaire => 'Stagiaire',
        };
    }

    public function dashboardRouteName(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::Drh => 'drh.dashboard',
            self::ChefDepartement => 'chef-departement.dashboard',
            self::Encadreur => 'encadreur.dashboard',
            self::Stagiaire => 'stagiaire.dashboard',
        };
    }
}
