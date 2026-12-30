<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    DashboardController,
    DepartmentController,
    SiteController,
    RessourceController,
    EquipementController,
    AttributionController,
    RestitutionController,
    AccesWifiController,
    CameraController,
    AlarmeController,
    MissionController,
    InterventionController,
    StockController,
    PdfController
};
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\MissionDepenseController;
use App\Http\Controllers\Admin\RoleController;


// ======================================================
// DASHBOARD
// ======================================================

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// ======================================================
// ROUTES PROTÉGÉES PAR AUTHENTIFICATION
// ======================================================

Route::middleware('auth')->group(function () {

    // ==================================================
    // PROFIL UTILISATEUR
    // ==================================================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // ==================================================
    // ADMINISTRATION DES COMPTES UTILISATEURS
    // ==================================================

    // Administration des comptes utilisateurs - Super Admin uniquement
    Route::middleware('role:Super Admin')->prefix('admin')->name('admin.')->group(function () {

;       Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::patch('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');



        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });




    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');


    // ==================================================
    // DEPARTEMENTS
    // ==================================================

    Route::get('departments', [DepartmentController::class, 'index'])
        ->name('departments.index')
        ->middleware('permission:departments.view');

    Route::get('departments/create', [DepartmentController::class, 'create'])
        ->name('departments.create')
        ->middleware('permission:departments.create');

    Route::post('departments', [DepartmentController::class, 'store'])
        ->name('departments.store')
        ->middleware('permission:departments.create');

    Route::get('departments/{department}/edit', [DepartmentController::class, 'edit'])
        ->name('departments.edit')
        ->middleware('permission:departments.update');

    Route::put('departments/{department}', [DepartmentController::class, 'update'])
        ->name('departments.update')
        ->middleware('permission:departments.update');

    Route::patch('departments/{department}/toggle-active', [DepartmentController::class, 'toggleActive'])
        ->name('departments.toggle-active')
        ->middleware('permission:departments.update');

        

    // ==================================================
    // SITES
    // ==================================================

    Route::resource('sites', SiteController::class)
        ->only(['create', 'store'])
        ->middleware('permission:sites.create');

    Route::resource('sites', SiteController::class)
        ->only(['index', 'show'])
        ->middleware('permission:sites.view');

    Route::resource('sites', SiteController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:sites.update');

    Route::resource('sites', SiteController::class)
        ->only(['destroy'])
        ->middleware('permission:sites.delete');

    Route::patch('sites/{site}/activate', [SiteController::class, 'activate'])
        ->name('sites.activate')
        ->middleware('permission:sites.update');


    // ==================================================
    // STOCKS
    // ==================================================

    Route::resource('stocks', StockController::class)
        ->only(['create', 'store'])
        ->middleware('permission:stocks.create');

    Route::resource('stocks', StockController::class)
        ->only(['index', 'show'])
        ->middleware('permission:stocks.view');


    Route::resource('stocks', StockController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:stocks.update');

    Route::resource('stocks', StockController::class)
        ->only(['destroy'])
        ->middleware('permission:stocks.delete');

    // ==================================================
    // RESTITUTIONS
    // ==================================================
    Route::resource('restitutions', RestitutionController::class)
        ->only(['create', 'store'])
        ->middleware('permission:restitutions.create');

    Route::resource('restitutions', RestitutionController::class)
        ->only(['index', 'show'])
        ->middleware('permission:restitutions.view');

    Route::resource('restitutions', RestitutionController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:restitutions.update');

    Route::resource('restitutions', RestitutionController::class)
        ->only(['destroy'])
        ->middleware('permission:restitutions.delete');

    // ==================================================
    // ATTRIBUTIONS
    // ==================================================
    Route::resource('attributions', AttributionController::class)
        ->only(['create', 'store'])
        ->middleware('permission:attributions.create');
        
    Route::resource('attributions', AttributionController::class)
        ->only(['index', 'show'])
        ->middleware('permission:attributions.view');

    Route::resource('attributions', AttributionController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:attributions.update');

    Route::resource('attributions', AttributionController::class)
        ->only(['destroy'])
        ->middleware('permission:attributions.delete');

    // ==================================================
    // INTERVENTIONS
    // ==================================================

    Route::resource('interventions', InterventionController::class)
        ->only(['create', 'store'])
        ->middleware('permission:interventions.create');

    Route::resource('interventions', InterventionController::class)
        ->only(['index', 'show'])
        ->middleware('permission:interventions.view');

    Route::resource('interventions', InterventionController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:interventions.update');

    Route::resource('interventions', InterventionController::class)
        ->only(['destroy'])
        ->middleware('permission:interventions.delete');



    // ==================================================
    // MISSIONS
    // ==================================================

    Route::resource('missions', MissionController::class)
        ->only(['create', 'store'])
        ->middleware('permission:missions.create');

    Route::resource('missions', MissionController::class)
        ->only(['index', 'show'])
        ->middleware('permission:missions.view');

    Route::resource('missions', MissionController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:missions.update');

    Route::resource('missions', MissionController::class)
        ->only(['destroy'])
        ->middleware('permission:missions.delete');

    // Validation des missions : Super Admin uniquement
    Route::patch('missions/{mission}/valider',
        [MissionController::class, 'valider'])
        ->middleware('role:Super Admin')
        ->name('missions.valider');

    // Démarrage d'une mission
    Route::patch('missions/{mission}/demarrer',
        [MissionController::class, 'demarrer'])
        ->middleware('permission:missions.update')
        ->name('missions.demarrer');

    // Clôture d'une mission
    Route::patch('missions/{mission}/terminer',
        [MissionController::class, 'terminer'])
        ->middleware('permission:missions.update')
        ->name('missions.terminer');

    // Annulation d'une mission
    Route::patch('missions/{mission}/annuler',
        [MissionController::class, 'annuler'])
        ->middleware('role:Super Admin')
        ->name('missions.annuler');


    // ==================================================
    // DEPENSES DES MISSIONS
    // ==================================================

    Route::get('mission-depenses/{id}/justificatif', [MissionDepenseController::class, 'justificatif'])
    ->name('mission-depenses.justificatif')
    ->middleware('permission:mission-depenses.view');

    // Création et enregistrement des dépenses
    Route::resource('mission-depenses', MissionDepenseController::class)
        ->only(['create', 'store'])
        ->middleware('permission:mission-depenses.create');

    // Consultation de l'historique et des détails
    Route::resource('mission-depenses', MissionDepenseController::class)
        ->only(['index', 'show'])
        ->middleware('permission:mission-depenses.view');

    // Modification des dépenses
    Route::resource('mission-depenses', MissionDepenseController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:mission-depenses.update');

    // Suppression des dépenses
    Route::resource('mission-depenses', MissionDepenseController::class)
        ->only(['destroy'])
        ->middleware('permission:mission-depenses.delete');
    

    // ==================================================
    // ALARMES
    // ==================================================

    // Création : à déclarer avant la route dynamique {alarme}
    Route::resource('alarmes', AlarmeController::class)
        ->only(['create', 'store'])
        ->middleware('permission:alarmes.create');

    // Consultation
    Route::resource('alarmes', AlarmeController::class)
        ->only(['index', 'show'])
        ->middleware('permission:alarmes.view');

    // Modification
    Route::resource('alarmes', AlarmeController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:alarmes.update');

    // Suppression
    Route::resource('alarmes', AlarmeController::class)
        ->only(['destroy'])
        ->middleware('permission:alarmes.delete');

    // ==================================================
    // CAMERAS
    // ==================================================
    Route::resource('cameras', CameraController::class)
        ->only(['create', 'store'])
        ->middleware('permission:cameras.create');

    Route::resource('cameras', CameraController::class)
        ->only(['index', 'show'])
        ->middleware('permission:cameras.view');


    Route::resource('cameras', CameraController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:cameras.update');

    Route::resource('cameras', CameraController::class)
        ->only(['destroy'])
        ->middleware('permission:cameras.delete');

    // ==================================================
    // ACCÈS WI-FI
    // ==================================================
    Route::resource('acces-wifis', AccesWifiController::class)
        ->only(['create', 'store'])
        ->middleware('permission:acces-wifis.create');

    Route::resource('acces-wifis', AccesWifiController::class)
        ->only(['index', 'show'])
        ->middleware('permission:acces-wifis.view');



    Route::resource('acces-wifis', AccesWifiController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:acces-wifis.update');

    Route::resource('acces-wifis', AccesWifiController::class)
        ->only(['destroy'])
        ->middleware('permission:acces-wifis.delete');

    // ==================================================
    // RESSOURCES
    // ==================================================

    Route::resource('ressources', RessourceController::class)
        ->only(['create', 'store'])
        ->middleware('permission:ressources.create');

        
    Route::resource('ressources', RessourceController::class)
        ->only(['index', 'show'])
        ->middleware('permission:ressources.view');


    Route::resource('ressources', RessourceController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:ressources.update');

    Route::resource('ressources', RessourceController::class)
        ->only(['destroy'])
        ->middleware('permission:ressources.delete');

    Route::patch('ressources/{ressource}/activate', [RessourceController::class, 'activate'])
    ->name('ressources.activate')
    ->middleware('permission:ressources.update');

    // ==================================================
    // ÉQUIPEMENTS
    // ==================================================

    Route::resource('equipements', EquipementController::class)
        ->only(['create', 'store'])
        ->middleware('permission:equipements.create');

    Route::resource('equipements', EquipementController::class)
        ->only(['index', 'show'])
        ->middleware('permission:equipements.view');

    Route::resource('equipements', EquipementController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:equipements.update');

    Route::resource('equipements', EquipementController::class)
        ->only(['destroy'])
        ->middleware('permission:equipements.delete');

    // ==================================================
    // EXPORTS PDF - PROTECTION PAR PERMISSION
    // ==================================================

    Route::prefix('pdf')->name('pdf.')->group(function () {

        Route::get('attribution/{attribution}',
            [PdfController::class, 'ficheAttribution'])
            ->middleware('permission:attributions.view')
            ->name('attribution');

        Route::get('restitution/{attribution}',
            [PdfController::class, 'ficheRestitution'])
            ->middleware('permission:restitutions.view')
            ->name('restitution');

        Route::get('inventaire',
            [PdfController::class, 'ficheInventaire'])
            ->middleware('permission:equipements.view')
            ->name('inventaire');

        Route::get('acces-wifi/{site}',
            [PdfController::class, 'ficheAccesWifi'])
            ->middleware('permission:acces-wifis.view')
            ->name('acces_wifi');

        Route::get('ressources/{site?}',
            [PdfController::class, 'ficheRessources'])
            ->middleware('permission:ressources.view')
            ->name('ressources');

        Route::get('interventions',
            [PdfController::class, 'ficheInterventions'])
            ->middleware('permission:interventions.view')
            ->name('interventions');
    });

    // ==================================================
    // QR CODE DES ÉQUIPEMENTS
    // ==================================================

    // Consultation du QR code
    Route::get('equipements/{equipement}/qrcode',
        [EquipementController::class, 'qrCode'])
        ->middleware('permission:equipements.view')
        ->name('equipements.qrcode');

    // Régénération du QR code
    Route::post('equipements/{equipement}/regenerer-qr',
        [EquipementController::class, 'regenererQr'])
        ->middleware('permission:equipements.update')
        ->name('equipements.regenerer-qr');

    // ==================================================
    // CHANGEMENT DU STATUT D'UNE INTERVENTION
    // ==================================================

    Route::patch('interventions/{intervention}/statut',
        [InterventionController::class, 'changerStatut'])
        ->middleware('permission:interventions.update')
        ->name('interventions.statut');

});

// ======================================================
// ROUTE PUBLIQUE DE CONSULTATION PAR QR CODE
// PAS D'AUTHENTIFICATION REQUISE
// ======================================================

Route::get('equipements/info/{code}',
    [EquipementController::class, 'publicInfo']
)->name('equipements.public-info');

// ======================================================
// ROUTES D'AUTHENTIFICATION LARAVEL
// ======================================================

require __DIR__.'/auth.php';