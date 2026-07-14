<?php

namespace Tests\Feature\Stagiaire;

use App\Enums\DemandeStageStatus;
use App\Enums\UserRole;
use App\Models\Affectation;
use App\Models\DemandeStage;
use App\Models\Encadreur;
use App\Models\Service;
use App\Models\StageObservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DailyNoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_stagiaire_can_submit_daily_note_for_active_stage(): void
    {
        Role::findOrCreate(UserRole::Stagiaire->value, 'web');
        Role::findOrCreate(UserRole::Encadreur->value, 'web');

        $stagiaire = User::factory()->create([
            'name' => 'Stagiaire Note',
            'email' => fake()->unique()->safeEmail(),
            'role' => UserRole::Stagiaire->value,
            'is_active' => true,
        ]);
        $stagiaire->syncRoles([UserRole::Stagiaire->value]);

        $encadreurUser = User::factory()->create([
            'name' => 'Encadreur Note',
            'email' => fake()->unique()->safeEmail(),
            'role' => UserRole::Encadreur->value,
            'is_active' => true,
        ]);
        $encadreurUser->syncRoles([UserRole::Encadreur->value]);

        $service = Service::create(['nom' => 'Informatique']);
        $encadreur = Encadreur::create([
            'user_id' => $encadreurUser->id,
            'service_id' => $service->id,
            'specialite' => 'Dev',
            'capacite_max' => 3,
        ]);

        $demandeStage = DemandeStage::create([
            'reference' => 'TJG-2026-00099',
            'user_id' => $stagiaire->id,
            'objet' => 'Stage de développement',
            'date_debut' => now()->subWeek()->toDateString(),
            'date_fin' => now()->addWeek()->toDateString(),
            'statut' => DemandeStageStatus::Acceptee->value,
            'motif' => null,
        ]);

        $affectation = Affectation::create([
            'demande_stage_id' => $demandeStage->id,
            'service_id' => $service->id,
            'encadreur_id' => $encadreur->id,
            'statut' => Affectation::STATUT_EN_COURS,
            'started_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($stagiaire)->post(route('stagiaire.notes.store', $affectation), [
            'contenu' => 'J’ai finalisé la première tâche du jour.',
        ]);

        $response->assertRedirect(route('stagiaire.dashboard'));
        $response->assertSessionHas('status');
        $this->assertDatabaseHas('stage_observations', [
            'affectation_id' => $affectation->id,
            'user_id' => $stagiaire->id,
            'contenu' => 'J’ai finalisé la première tâche du jour.',
        ]);
        $this->assertSame(1, StageObservation::count());
    }

    public function test_stagiaire_can_download_his_notes_as_pdf(): void
    {
        Role::findOrCreate(UserRole::Stagiaire->value, 'web');
        Role::findOrCreate(UserRole::Encadreur->value, 'web');

        $stagiaire = User::factory()->create([
            'name' => 'Stagiaire PDF',
            'email' => fake()->unique()->safeEmail(),
            'role' => UserRole::Stagiaire->value,
            'is_active' => true,
        ]);
        $stagiaire->syncRoles([UserRole::Stagiaire->value]);

        $service = Service::create(['nom' => 'Informatique']);
        $encadreurUser = User::factory()->create([
            'name' => 'Encadreur PDF',
            'email' => fake()->unique()->safeEmail(),
            'role' => UserRole::Encadreur->value,
            'is_active' => true,
        ]);
        $encadreurUser->syncRoles([UserRole::Encadreur->value]);
        $encadreur = Encadreur::create([
            'user_id' => $encadreurUser->id,
            'service_id' => $service->id,
            'specialite' => 'Dev',
            'capacite_max' => 3,
        ]);

        $demandeStage = DemandeStage::create([
            'reference' => 'TJG-2026-00100',
            'user_id' => $stagiaire->id,
            'objet' => 'Stage de développement',
            'date_debut' => now()->subWeek()->toDateString(),
            'date_fin' => now()->addWeek()->toDateString(),
            'statut' => DemandeStageStatus::Acceptee->value,
            'motif' => null,
        ]);

        $affectation = Affectation::create([
            'demande_stage_id' => $demandeStage->id,
            'service_id' => $service->id,
            'encadreur_id' => $encadreur->id,
            'statut' => Affectation::STATUT_EN_COURS,
            'started_at' => now()->subDay(),
        ]);

        StageObservation::create([
            'affectation_id' => $affectation->id,
            'user_id' => $stagiaire->id,
            'contenu' => 'Première journée de travail',
            'source' => 'stagiaire',
            'is_approved' => false,
        ]);

        $response = $this->actingAs($stagiaire)->get(route('stagiaire.notes.export-pdf', $affectation));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
    }
}
