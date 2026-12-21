
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SpecialiteController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DisponibiliteController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\MotDePasseController;


// ========================================
// 1. ROUTES PUBLIQUES
// ========================================

Route::get('/', function () {
    return view('welcome');
});

Route::get('/specialites', [SpecialiteController::class, 'index'])
    ->name('specialites.index');

Route::get('/medecins', [MedecinController::class, 'index'])
    ->name('medecins.index');

Route::get('/medecins/{id}', [MedecinController::class, 'show'])
    ->name('medecins.show');

// Disponibilités publiques d'un médecin précis
Route::get('/medecins/{medecinId}/disponibilites',
    [DisponibiliteController::class, 'index'])
    ->name('disponibilites.index');


// ========================================
// 2. AUTHENTIFICATION
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/inscription', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/inscription', [AuthController::class, 'register']);

    Route::get('/connexion', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/connexion', [AuthController::class, 'login']);

    Route::get('/mot-de-passe-oublie', [MotDePasseController::class, 'demande'])
        ->name('password.request');

    Route::post('/mot-de-passe-oublie', [MotDePasseController::class, 'envoyer'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reinitialiser/{token}', [MotDePasseController::class, 'formulaire'])
        ->name('password.reset');

    Route::post('/reinitialiser', [MotDePasseController::class, 'reinitialiser'])
        ->name('password.update');

});

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ========================================
// 3. UTILISATEURS CONNECTÉS
// ========================================

Route::middleware('auth')->group(function () {

    // Redirection selon le rôle
    Route::get('/dashboard', function () {

        $role = auth()->user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'medecin') {
            return redirect()->route('medecin.dashboard');
        }

        if ($role === 'patient') {
            return redirect()->route('patient.dashboard');
        }

        abort(403);

    })->name('dashboard');


    // Profil de l'utilisateur connecté
    Route::get('/profil', [ProfilController::class, 'edit'])
        ->name('profil.edit');

    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    Route::put('/profil/mot-de-passe', [ProfilController::class, 'password'])
        ->name('profil.password');


    // ========================================
    // 4. ESPACE ADMINISTRATEUR
    // ========================================

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'admin'])
                ->name('dashboard');


            Route::get('/rendez-vous', [DashboardController::class, 'rendezVous'])
                ->name('rendez-vous.index');


            // --------------------------------
            // GESTION DES SPÉCIALITÉS
            // --------------------------------

            Route::get('/specialites',
                [SpecialiteController::class, 'adminIndex'])
                ->name('specialites.index');

            Route::get('/specialites/create',
                [SpecialiteController::class, 'create'])
                ->name('specialites.create');

            Route::post('/specialites',
                [SpecialiteController::class, 'store'])
                ->name('specialites.store');

            Route::get('/specialites/{id}/edit',
                [SpecialiteController::class, 'edit'])
                ->name('specialites.edit');

            Route::put('/specialites/{id}',
                [SpecialiteController::class, 'update'])
                ->name('specialites.update');

            Route::delete('/specialites/{id}',
                [SpecialiteController::class, 'destroy'])
                ->name('specialites.destroy');


            // --------------------------------
            // GESTION DES MÉDECINS
            // --------------------------------

            Route::get('/medecins',
                [MedecinController::class, 'adminIndex'])
                ->name('medecins.index');

            Route::get('/medecins/create',
                [MedecinController::class, 'create'])
                ->name('medecins.create');

            Route::post('/medecins',
                [MedecinController::class, 'store'])
                ->name('medecins.store');

            Route::get('/medecins/{id}/edit',
                [MedecinController::class, 'edit'])
                ->name('medecins.edit');

            Route::put('/medecins/{id}',
                [MedecinController::class, 'update'])
                ->name('medecins.update');

            Route::delete('/medecins/{id}',
                [MedecinController::class, 'destroy'])
                ->name('medecins.destroy');

        });


    // ========================================
    // 5. ESPACE MÉDECIN
    // ========================================

    Route::middleware('role:medecin')
        ->prefix('medecin')
        ->name('medecin.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'medecin'])
                ->name('dashboard');

            // Gestion des disponibilités
            Route::get('/disponibilites',
                [DisponibiliteController::class, 'mesDisponibilites'])
                ->name('disponibilites.index');

            Route::post('/disponibilites',
                [DisponibiliteController::class, 'store'])
                ->name('disponibilites.store');

            Route::delete('/disponibilites/{id}',
                [DisponibiliteController::class, 'destroy'])
                ->name('disponibilites.destroy');

            // Rendez-vous du médecin
            Route::get('/rendez-vous',
                [RendezVousController::class, 'medecinIndex'])
                ->name('rendez-vous.index');

            // Modifier le statut d'un rendez-vous
            Route::patch('/rendez-vous/{id}/statut',
                [RendezVousController::class, 'updateStatus'])
                ->name('rendez-vous.updateStatus');

        });


    // ========================================
    // 6. ESPACE PATIENT
    // ========================================

    Route::middleware('role:patient')->group(function () {

        Route::get('/patient/dashboard', [DashboardController::class, 'patient'])
            ->name('patient.dashboard');

        Route::get('/patients/{id}', [PatientController::class, 'show'])
            ->name('patients.show');


        // Formulaire de réservation
        Route::get('/rendez-vous/create',
            [RendezVousController::class, 'create'])
            ->name('rendez-vous.create');

        // Créneaux disponibles
        Route::get('/rendez-vous/available-slots',
            [RendezVousController::class, 'availableSlots'])
            ->name('rendez-vous.availableSlots');

        // Rendez-vous du patient
        Route::get('/rendez-vous', [RendezVousController::class, 'index'])
            ->name('rendez-vous.index');

        // Enregistrer un rendez-vous
        Route::post('/rendez-vous', [RendezVousController::class, 'store'])
            ->name('rendez-vous.store');

        // Annuler un rendez-vous
        Route::delete('/rendez-vous/{id}',
            [RendezVousController::class, 'cancel'])
            ->name('rendez-vous.cancel');

    });

});
