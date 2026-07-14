<?php

namespace Tests\Feature\Drh;

use App\Enums\DemandeStageStatus;
use App\Enums\UserRole;
use App\Models\Affectation;
use App\Models\DemandeStage;
use App\Models\HistoriqueDemande;
use App\Models\Encadreur;
use App\Models\Service;
use App\Models\Stagiaire;
use App\Models\User;
use App\Notifications\DepartmentAssignedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AffectationDepartmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_drh_can_list_validated_unassigned_demands(): void
    {
        $drh = $this->createDrhUser();
        $expectedDemand = $this->createValidatedDemand();
        $this->createAssignedDemand();

        $response = $this->actingAs($drh)->get(route('drh.affectations.index'));

        $response->assertOk();
        $response->assertSee($expectedDemand->reference);
    }

    public function test_drh_can_view_details_of_validated_unassigned_demand(): void
    {
        $drh = $this->createDrhUser();
        $demand = $this->createValidatedDemand();

        $response = $this->actingAs($drh)->get(route('drh.affectations.show', $demand));

        $response->assertOk();
        $response->assertSee($demand->reference);
        $response->assertSee($demand->objet);
    }

    public function test_drh_can_assign_department_to_validated_demand(): void
    {
        Notification::fake();

        $drh = $this->createDrhUser();
        $stagiaire = $this->createStagiaireUser();
        $chefDepartement = $this->createChefDepartementUser();
        $service = $this->createService();
        $demand = $this->createValidatedDemand($stagiaire);

        $response = $this->actingAs($drh)->post(route('drh.affectations.store'), [
            'demande_stage_id' => $demand->id,
            'service_id' => $service->id,
        ]);

        $response->assertRedirect(route('drh.affectations.index'));
        $response->assertSessionHas('status', 'Affectation créée avec succès.');

        $demand->refresh();

        $this->assertSame(DemandeStageStatus::Affectee->value, $demand->statut);
        $this->assertDatabaseHas('affectations', [
            'demande_stage_id' => $demand->id,
            'service_id' => $service->id,
            'encadreur_id' => null,
        ]);
        $this->assertDatabaseHas('historiques_demande', [
            'demande_stage_id' => $demand->id,
            'statut_avant' => DemandeStageStatus::Acceptee->value,
            'statut_apres' => DemandeStageStatus::Affectee->value,
        ]);

        Notification::assertSentTo($stagiaire, DepartmentAssignedNotification::class);
        Notification::assertSentTo($chefDepartement, DepartmentAssignedNotification::class);
    }

    public function test_drh_cannot_assign_the_same_demand_twice(): void
    {
        $drh = $this->createDrhUser();
        $service = $this->createService();
        $encadreur = $this->createEncadreur($service);
        $demand = $this->createValidatedDemand();

        $this->actingAs($drh)->post(route('drh.affectations.store'), [
            'demande_stage_id' => $demand->id,
            'service_id' => $service->id,
        ])->assertRedirect(route('drh.affectations.index'));

        $this->actingAs($drh)->post(route('drh.affectations.store'), [
            'demande_stage_id' => $demand->id,
            'service_id' => $service->id,
        ])->assertSessionHasErrors('demande_stage_id');
    }

    private function createDrhUser(): User
    {
        Role::findOrCreate(UserRole::Drh->value, 'web');

        $user = User::factory()->create([
            'name' => 'DRH Test',
            'email' => fake()->unique()->safeEmail(),
            'role' => UserRole::Drh->value,
            'is_active' => true,
        ]);

        $user->syncRoles([UserRole::Drh->value]);

        return $user;
    }

    private function createChefDepartementUser(): User
    {
        Role::findOrCreate(UserRole::ChefDepartement->value, 'web');

        $user = User::factory()->create([
            'name' => 'Chef Département Test',
            'email' => fake()->unique()->safeEmail(),
            'role' => UserRole::ChefDepartement->value,
            'is_active' => true,
        ]);

        $user->syncRoles([UserRole::ChefDepartement->value]);

        return $user;
    }

    private function createStagiaireUser(): User
    {
        Role::findOrCreate(UserRole::Stagiaire->value, 'web');

        $user = User::factory()->create([
            'name' => 'Stagiaire Test',
            'email' => fake()->unique()->safeEmail(),
            'role' => UserRole::Stagiaire->value,
            'is_active' => true,
        ]);

        $user->syncRoles([UserRole::Stagiaire->value]);

        $user->stagiaire()->create([
            'telephone' => '+243811111111',
            'adresse' => 'Lubumbashi',
            'universite' => 'Université de Lubumbashi',
            'faculte' => 'Sciences Economiques',
            'filiere' => 'Gestion',
            'promotion' => 'L3',
            'date_naissance' => '2000-01-01',
            'sexe' => 'homme',
            'photo' => 'stagiaires/photos/photo.jpg',
        ]);

        return $user;
    }

    private function createService(): Service
    {
        return Service::create([
            'nom' => 'Ressources Humaines',
            'description' => 'Département de ressources humaines',
        ]);
    }

    private function createEncadreur(Service $service): Encadreur
    {
        $user = User::factory()->create([
            'name' => 'Encadreur Test',
            'email' => fake()->unique()->safeEmail(),
            'role' => UserRole::Encadreur->value,
            'is_active' => true,
        ]);

        $user->syncRoles([UserRole::Encadreur->value]);

        return Encadreur::create([
            'user_id' => $user->id,
            'service_id' => $service->id,
            'specialite' => 'Gestion des stages',
            'capacite_max' => 5,
        ]);
    }

    private function createValidatedDemand(?User $stagiaire = null): DemandeStage
    {
        $stagiaire ??= $this->createStagiaireUser();

        $demande = DemandeStage::create([
            'reference' => 'TJG-2026-'.fake()->unique()->numberBetween(10000, 99999),
            'user_id' => $stagiaire->id,
            'objet' => 'demande de stage',
            'date_debut' => now()->addMonth()->toDateString(),
            'date_fin' => now()->addMonths(3)->toDateString(),
            'statut' => DemandeStageStatus::Acceptee->value,
            'motif' => null,
        ]);

        HistoriqueDemande::create([
            'demande_stage_id' => $demande->id,
            'user_id' => $stagiaire->id,
            'statut_avant' => DemandeStageStatus::Soumise->value,
            'statut_apres' => DemandeStageStatus::Acceptee->value,
            'motif' => 'Validation DRH.',
        ]);

        return $demande->refresh();
    }

    private function createAssignedDemand(): DemandeStage
    {
        $stagiaire = $this->createStagiaireUser();
        $service = $this->createService();
        $encadreur = $this->createEncadreur($service);

        $demande = DemandeStage::create([
            'reference' => 'TJG-2026-'.fake()->unique()->numberBetween(10000, 99999),
            'user_id' => $stagiaire->id,
            'objet' => 'Demande déjà affectée',
            'date_debut' => now()->addMonth()->toDateString(),
            'date_fin' => now()->addMonths(3)->toDateString(),
            'statut' => DemandeStageStatus::Affectee->value,
            'motif' => null,
        ]);

        Affectation::create([
            'demande_stage_id' => $demande->id,
            'service_id' => $service->id,
            'encadreur_id' => $encadreur->id,
            'statut' => \App\Models\Affectation::STATUT_EN_COURS,
        ]);

        return $demande->refresh();
    }
}
