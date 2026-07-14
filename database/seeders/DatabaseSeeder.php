<?php

namespace Database\Seeders;

use App\Models\Encadreur;
use App\Models\Service;
use App\Models\Stagiaire;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $admin = User::firstOrCreate(
            ['email' => 'admin@tujenge.local'],
            [
                'name' => 'Admin Tujenge',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );
        $admin->syncRoles([User::ROLE_ADMIN]);

        $drh = User::firstOrCreate(
            ['email' => 'drh@tujenge.local'],
            [
                'name' => 'DRH Tujenge',
                'password' => Hash::make('password'),
                'role' => User::ROLE_DRH,
                'is_active' => true,
            ]
        );
        $drh->syncRoles([User::ROLE_DRH]);

        $chefDepartement = User::firstOrCreate(
            ['email' => 'chef.departement@tujenge.local'],
            [
                'name' => 'Chef Departement Tujenge',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CHEF_DEPARTEMENT,
                'is_active' => true,
            ]
        );
        $chefDepartement->syncRoles([User::ROLE_CHEF_DEPARTEMENT]);

        $service = Service::firstOrCreate(
            ['nom' => 'Ressources Humaines'],
            ['description' => 'Service de ressources humaines']
        );

        $encadreurUser = User::firstOrCreate(
            ['email' => 'encadreur@tujenge.local'],
            [
                'name' => 'Encadreur Tujenge',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ENCADREUR,
                'is_active' => true,
            ]
        );
        $encadreurUser->syncRoles([User::ROLE_ENCADREUR]);

        Encadreur::firstOrCreate(
            ['user_id' => $encadreurUser->id],
            [
                'service_id' => $service->id,
                'specialite' => 'Gestion des stages',
                'capacite_max' => 5,
            ]
        );

        $stagiaireUser = User::firstOrCreate(
            ['email' => 'stagiaire@tujenge.local'],
            [
                'name' => 'Stagiaire Tujenge',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STAGIAIRE,
                'is_active' => true,
            ]
        );
        $stagiaireUser->syncRoles([User::ROLE_STAGIAIRE]);

        Stagiaire::firstOrCreate(
            ['user_id' => $stagiaireUser->id],
            [
                'telephone' => '+243000000000',
                'adresse' => 'Lubumbashi',
                'universite' => 'Université de Lubumbashi',
                'faculte' => 'Sciences Economiques',
                'filiere' => 'Gestion',
                'promotion' => 'L3',
                'date_naissance' => '2000-01-01',
                'sexe' => 'homme',
                'photo' => null,
            ]
        );

        $this->command?->info('Comptes de test créés:');
        $this->command?->line('admin@tujenge.local / password');
        $this->command?->line('drh@tujenge.local / password');
        $this->command?->line('chef.departement@tujenge.local / password');
        $this->command?->line('encadreur@tujenge.local / password');
        $this->command?->line('stagiaire@tujenge.local / password');
    }
}
