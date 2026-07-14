<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Seed the default application roles.
     */
    public function run(): void
    {
        foreach ([
            User::ROLE_ADMIN,
            User::ROLE_DRH,
            User::ROLE_ENCADREUR,
            User::ROLE_STAGIAIRE,
            'chef_departement',
        ] as $role) {
            Role::findOrCreate($role, 'web');
        }
    }
}
