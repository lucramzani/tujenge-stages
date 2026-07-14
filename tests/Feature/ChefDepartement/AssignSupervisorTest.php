<?php

namespace Tests\Feature\ChefDepartement;

use App\Enums\DemandeStageStatus;
use App\Enums\UserRole;
use App\Models\Affectation;
use App\Models\DemandeStage;
use App\Models\Encadreur;
use App\Models\Service;
use App\Models\Stagiaire;
use App\Models\User;
use App\Notifications\SupervisorAssignedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AssignSupervisorTest extends TestCase
{
    use RefreshDatabase;

    public function test_chef_can_list_stages_without_supervisor(): void
    {
        $chef = $this->createChefUser();
        $stage = $this->createStageWithoutSupervisor();

        $response = $this->actingAs($chef)->get(route('chef-departement.stages.index'));

        $response->assertOk();
        $response->assertSee($stage->demandeStage?->reference);
    }

    public function test_chef_can_view_stage_details(): void
    {
        $chef = $this->createChefUser();
        $stage = $this->createStageWithoutSupervisor();

        $response = $this->actingAs($chef)->get(route('chef-departement.stages.show', $stage));

        $response->assertOk();
        $response->assertSee($stage->demandeStage?->reference);
        $response->assertSee($stage->service?->nom);
    }

    public function test_chef_can_assign_supervisor_to_stage(): void
    {
        Notification::fake();

        $chef = $this->createChefUser();
        $drh = $this->createDrhUser();
        $stagiaire = $this->createStagiaireUser();
        $service = $this->createService('Ressources Humaines');
        $encadreur = $this->createEncadreur($service);
        $stage = $this->createStageWithoutSupervisor($stagiaire, $service);

        $response = $this->actingAs($chef)->post(route('chef-departement.stages.supervisor.store', $stage), [
            'encadreur_id' => $encadreur->id,
        ]);

        $response->assertRedirect(route('chef-departement.stages.show', $stage));
        $response->assertSessionHas('status', 'Encadreur affecté avec succès.');

        $stage->refresh();

        $this->assertSame(Affectation::STATUT_EN_ATTENTE_DEBUT, $stage->statut);
        $this->assertSame($encadreur->id, $stage->encadreur_id);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'stage.supervisor_assigned',
            'model_type' => Affectation::class,
            'model_id' => $stage->id,
        ]);

        Notification::assertSentTo($stagiaire, SupervisorAssignedNotification::class);
        Notification::assertSentTo($encadreur->user, SupervisorAssignedNotification::class);
        Notification::assertSentTo($drh, SupervisorAssignedNotification::class);
    }

    public function test_chef_cannot_assign_supervisor_from_another_department(): void
    {
        $chef = $this->createChefUser();
        $serviceA = $this->createService('Ressources Humaines');
        $serviceB = $this->createService('Finance');
        $encadreur = $this->createEncadreur($serviceB);
        $stage = $this->createStageWithoutSupervisor(null, $serviceA);

        $response = $this->actingAs($chef)->post(route('chef-departement.stages.supervisor.store', $stage), [
            'encadreur_id' => $encadreur->id,
        ]);

        $response->assertSessionHasErrors('encadreur_id');
    }

    private function createChefUser(): User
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

    private function createService(string $name): Service
    {
        return Service::create([
            'nom' => $name,
            'description' => 'Département '.$name,
        ]);
    }

    private function createEncadreur(Service $service): Encadreur
    {
        $user = User::factory()->create([
            'name' => 'Encadreur '.$service->nom,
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

    private function createStageWithoutSupervisor(?User $stagiaire = null, ?Service $service = null): Affectation
    {
        $stagiaire ??= $this->createStagiaireUser();
        $service ??= $this->createService('Crédit');

        $demande = DemandeStage::create([
            'reference' => 'TJG-2026-'.fake()->unique()->numberBetween(10000, 99999),
            'user_id' => $stagiaire->id,
            'objet' => 'Demande validée',
            'date_debut' => now()->addMonth()->toDateString(),
            'date_fin' => now()->addMonths(3)->toDateString(),
            'statut' => DemandeStageStatus::Affectee->value,
            'motif' => null,
        ]);

        return Affectation::create([
            'demande_stage_id' => $demande->id,
            'service_id' => $service->id,
            'encadreur_id' => null,
            'statut' => Affectation::STATUT_EN_ATTENTE_ENCADREUR,
        ])->refresh()->load(['demandeStage.user.stagiaire', 'service']);
    }
}
