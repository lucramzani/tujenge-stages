<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EncadreurController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ChefDepartement\DashboardController as ChefDepartementDashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DRH\AttestationController as DRHAttestationController;
use App\Http\Controllers\DRH\DashboardController as DRHDashboardController;
use App\Http\Controllers\DRH\AffectationController as DRHAffectationController;
use App\Http\Controllers\DRH\DemandeStageController as DRHDemandeStageController;
use App\Http\Controllers\Encadreur\StagiaireController as EncadreurStagiaireController;
use App\Http\Controllers\Encadreur\DashboardController as EncadreurDashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Stagiaire\DemandeStageController;
use App\Http\Controllers\Stagiaire\ProfileController as StagiaireProfileController;
use App\Http\Controllers\Stagiaire\DashboardController as StagiaireDashboardController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'active', 'redirect.dashboard'])
    ->name('dashboard');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::patch('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
});

Route::middleware(['auth', 'active', 'role:admin'])
    ->delete('/profile', [ProfileController::class, 'destroy'])
    ->name('profile.destroy');

Route::middleware(['auth', 'active', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/rapports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/rapports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');

        // Gestion des utilisateurs
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/activer', [UserController::class, 'activer'])->name('users.activer');
        Route::patch('/users/{user}/desactiver', [UserController::class, 'desactiver'])->name('users.desactiver');
        Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        // Gestion des services
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::patch('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

        // Gestion des encadreurs
        Route::get('/encadreurs', [EncadreurController::class, 'index'])->name('encadreurs.index');
        Route::get('/encadreurs/create', [EncadreurController::class, 'create'])->name('encadreurs.create');
        Route::post('/encadreurs', [EncadreurController::class, 'store'])->name('encadreurs.store');
        Route::get('/encadreurs/{encadreur}/edit', [EncadreurController::class, 'edit'])->name('encadreurs.edit');
        Route::patch('/encadreurs/{encadreur}', [EncadreurController::class, 'update'])->name('encadreurs.update');
        Route::delete('/encadreurs/{encadreur}', [EncadreurController::class, 'destroy'])->name('encadreurs.destroy');

        // Journal des activités
        Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');
    });

Route::middleware(['auth', 'active', 'role:drh'])
    ->prefix('drh')
    ->name('drh.')
    ->group(function () {
        Route::get('/dashboard', [DRHDashboardController::class, 'index'])->name('dashboard');
        Route::get('/rapports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/rapports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
        Route::get('/demandes', [DRHDemandeStageController::class, 'index'])->name('demandes.index');
        Route::get('/demandes/{demandeStage}', [DRHDemandeStageController::class, 'show'])->name('demandes.show');
        Route::patch('/demandes/{demandeStage}/valider', [DRHDemandeStageController::class, 'valider'])->name('demandes.valider');
        Route::patch('/demandes/{demandeStage}/attente', [DRHDemandeStageController::class, 'mettreEnAttente'])->name('demandes.attente');
        Route::patch('/demandes/{demandeStage}/refuser', [DRHDemandeStageController::class, 'refuser'])->name('demandes.refuser');
        Route::patch('/demandes/{demandeStage}/annuler', [DRHDemandeStageController::class, 'annuler'])->name('demandes.annuler');
        Route::get('/affectations', [DRHAffectationController::class, 'index'])->name('affectations.index');
        Route::get('/affectations/create', [DRHAffectationController::class, 'create'])->name('affectations.create');
        Route::get('/affectations/{demandeStage}', [DRHAffectationController::class, 'show'])
            ->whereNumber('demandeStage')
            ->name('affectations.show');
        Route::post('/affectations', [DRHAffectationController::class, 'store'])->name('affectations.store');
        Route::get('/attestations', [DRHAttestationController::class, 'index'])->name('attestations.index');
        Route::get('/attestations/create', [DRHAttestationController::class, 'create'])->name('attestations.create');
        Route::post('/attestations', [DRHAttestationController::class, 'store'])->name('attestations.store');
        Route::get('/attestations/{attestation}', [DRHAttestationController::class, 'show'])->name('attestations.show');
        Route::get('/attestations/{attestation}/download', [DRHAttestationController::class, 'download'])->name('attestations.download');
    });

Route::middleware(['auth', 'active', 'role:chef_departement'])
    ->prefix('chef-departement')
    ->name('chef-departement.')
    ->group(function () {
        Route::get('/dashboard', [ChefDepartementDashboardController::class, 'index'])->name('dashboard');
        Route::get('/stages', [\App\Http\Controllers\ChefDepartement\StageController::class, 'index'])->name('stages.index');
        Route::get('/stages/{affectation}', [\App\Http\Controllers\ChefDepartement\StageController::class, 'show'])->name('stages.show');
        Route::post('/stages/{affectation}/supervisor', [\App\Http\Controllers\ChefDepartement\StageController::class, 'store'])->name('stages.supervisor.store');
    });

Route::middleware(['auth', 'active', 'role:encadreur'])
    ->prefix('encadreur')
    ->name('encadreur.')
    ->group(function () {
        Route::get('/dashboard', [EncadreurDashboardController::class, 'index'])->name('dashboard');
        Route::get('/stagiaires', [EncadreurStagiaireController::class, 'index'])->name('stagiaires.index');
        Route::get('/stagiaires/{affectation}', [EncadreurStagiaireController::class, 'show'])->name('stagiaires.show');
        Route::post('/stagiaires/{affectation}/start', [EncadreurStagiaireController::class, 'start'])->name('stagiaires.start');
        Route::post('/stagiaires/{affectation}/observations', [EncadreurStagiaireController::class, 'storeObservation'])->name('stagiaires.observations.store');
        Route::patch('/stagiaires/{affectation}/complete', [EncadreurStagiaireController::class, 'complete'])->name('stagiaires.complete');
        Route::patch('/stagiaires/{affectation}/abandon', [EncadreurStagiaireController::class, 'abandon'])->name('stagiaires.abandon');
        Route::patch('/stages/{affectation}/notes/{observation}/approve', [EncadreurStagiaireController::class, 'approveDailyNote'])->name('notes.approve');
    });

Route::middleware(['auth', 'active', 'role:stagiaire'])
    ->prefix('stagiaire')
    ->name('stagiaire.')
    ->group(function () {
        Route::get('/dashboard', [StagiaireDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [StagiaireProfileController::class, 'index'])->name('profil.index');
        Route::get('/profil/create', [StagiaireProfileController::class, 'create'])->name('profil.create');
        Route::post('/profil', [StagiaireProfileController::class, 'store'])->name('profil.store');
        Route::get('/profil/edit', [StagiaireProfileController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil', [StagiaireProfileController::class, 'update'])->name('profil.update');

        Route::get('/demandes', [DemandeStageController::class, 'index'])->name('demandes.index');
        Route::middleware('stagiaire.profile.complete')->group(function () {
            Route::get('/demandes/create', [DemandeStageController::class, 'create'])->name('demandes.create');
            Route::post('/demandes', [DemandeStageController::class, 'store'])->name('demandes.store');
        });
        Route::get('/demandes/{demandeStage}', [DemandeStageController::class, 'show'])->name('demandes.show');
        Route::get('/stages/{affectation}/notes/export-pdf', [EncadreurStagiaireController::class, 'exportDailyNotesPdf'])->name('notes.export-pdf');
        Route::post('/stages/{affectation}/notes', [EncadreurStagiaireController::class, 'storeDailyNote'])->name('notes.store');
    });

require __DIR__.'/auth.php';
