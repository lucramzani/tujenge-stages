<?php

namespace Tests\Feature\Stagiaire;

use App\Enums\DemandeStageStatus;
use App\Enums\UserRole;
use App\Models\DemandeStage;
use App\Models\User;
use App\Notifications\DemandeStageSoumiseNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SubmitDemandeStageTest extends TestCase
{
    use RefreshDatabase;

    public function test_stagiaire_can_open_demande_form_when_profile_is_complete(): void
    {
        $stagiaire = $this->createStagiaireUser();

        $response = $this->actingAs($stagiaire)->get(route('stagiaire.demandes.create'));

        $response->assertOk();
        $response->assertSee('Nouvelle demande');
    }

    public function test_stagiaire_can_submit_demande_with_pdf_letter(): void
    {
        Storage::fake('public');
        Notification::fake();

        $stagiaire = $this->createStagiaireUser();
        $drh = $this->createDrhUser();

        $response = $this->actingAs($stagiaire)->post(route('stagiaire.demandes.store'), [
            'date_debut' => now()->addMonth()->toDateString(),
            'date_fin' => now()->addMonths(3)->toDateString(),
            'lettre' => UploadedFile::fake()->create('lettre.pdf', 400, 'application/pdf'),
        ]);

        $response->assertRedirect(route('stagiaire.demandes.index'));
        $response->assertSessionHas('status');

        $demande = DemandeStage::query()->with(['documents', 'historiques'])->firstOrFail();

        $this->assertSame($stagiaire->id, (int) $demande->user_id);
        $this->assertSame(DemandeStageStatus::Soumise->value, $demande->statut);
        $this->assertSame('demande de stage', $demande->objet);
        $this->assertCount(1, $demande->documents);
        $this->assertCount(1, $demande->historiques);
        $this->assertSame('lettre_recommandation', $demande->documents->first()->type_document);
        $this->assertSame('SOUMISE', $demande->historiques->first()->statut_apres);

        Storage::disk('public')->assertExists($demande->documents->first()->chemin_fichier);

        Notification::assertSentTo(
            $drh,
            DemandeStageSoumiseNotification::class
        );
    }

    public function test_stagiaire_cannot_submit_second_active_demande(): void
    {
        Storage::fake('public');

        $stagiaire = $this->createStagiaireUser();

        $this->actingAs($stagiaire)->post(route('stagiaire.demandes.store'), [
            'date_debut' => now()->addMonth()->toDateString(),
            'date_fin' => now()->addMonths(2)->toDateString(),
            'lettre' => UploadedFile::fake()->create('lettre.pdf', 400, 'application/pdf'),
        ])->assertRedirect(route('stagiaire.demandes.index'));

        $response = $this->actingAs($stagiaire)->post(route('stagiaire.demandes.store'), [
            'date_debut' => now()->addMonths(2)->toDateString(),
            'date_fin' => now()->addMonths(4)->toDateString(),
            'lettre' => UploadedFile::fake()->create('lettre2.pdf', 400, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('demande');
        $this->assertSame(1, DemandeStage::count());
    }

    public function test_stagiaire_cannot_submit_new_demande_while_previous_is_accepted(): void
    {
        Storage::fake('public');

        $stagiaire = $this->createStagiaireUser();

        DemandeStage::create([
            'reference' => 'TJG-2026-00042',
            'user_id' => $stagiaire->id,
            'objet' => 'demande de stage',
            'date_debut' => now()->addMonth()->toDateString(),
            'date_fin' => now()->addMonths(3)->toDateString(),
            'statut' => DemandeStageStatus::Acceptee->value,
            'motif' => null,
        ]);

        $response = $this->actingAs($stagiaire)->post(route('stagiaire.demandes.store'), [
            'date_debut' => now()->addMonths(2)->toDateString(),
            'date_fin' => now()->addMonths(4)->toDateString(),
            'lettre' => UploadedFile::fake()->create('lettre.pdf', 400, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('demande');
        $this->assertSame(1, DemandeStage::count());
    }

    public function test_stagiaire_cannot_submit_demande_with_past_start_date(): void
    {
        $stagiaire = $this->createStagiaireUser();

        $response = $this->actingAs($stagiaire)->post(route('stagiaire.demandes.store'), [
            'date_debut' => now()->subDay()->toDateString(),
            'date_fin' => now()->addMonth()->toDateString(),
            'lettre' => UploadedFile::fake()->create('lettre.pdf', 400, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('date_debut');
        $response->assertSessionHasErrors(['date_debut' => 'La date de début de stage ne peut pas être dans le passé.']);
    }

    public function test_letter_must_be_pdf_and_not_exceed_five_megabytes(): void
    {
        $stagiaire = $this->createStagiaireUser();

        $response = $this->actingAs($stagiaire)->post(route('stagiaire.demandes.store'), [
            'date_debut' => now()->addMonth()->toDateString(),
            'date_fin' => now()->addMonths(2)->toDateString(),
            'lettre' => UploadedFile::fake()->create('lettre.txt', 50, 'text/plain'),
        ]);

        $response->assertSessionHasErrors('lettre');
    }

    private function createStagiaireUser(): User
    {
        Role::findOrCreate(UserRole::Stagiaire->value, 'web');
        Role::findOrCreate(UserRole::Drh->value, 'web');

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
}
