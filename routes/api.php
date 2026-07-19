<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CandidatureController;
use App\Http\Controllers\Api\CompetenceController;
use App\Http\Controllers\Api\EntrepriseController;
use App\Http\Controllers\Api\OffreController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Authentification
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Lecture publique
Route::get('/offres', [OffreController::class, 'index']);
Route::get('/search/offres', [OffreController::class, 'search']);
Route::get('/offres/{offre}', [OffreController::class, 'show']);
Route::get('/entreprises', [EntrepriseController::class, 'index']);
Route::get('/entreprises/{entreprise}', [EntrepriseController::class, 'show']);
Route::get('/competences', [CompetenceController::class, 'index']);
Route::get('/competences/{competence}', [CompetenceController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/me/competences', [UserController::class, 'updateCompetences']);

    // Offres : écriture réservée à l'entreprise propriétaire ou à l'admin
    Route::post('/offres', [OffreController::class, 'store'])->middleware('role:entreprise,admin');
    Route::put('/offres/{offre}', [OffreController::class, 'update'])->middleware('role:entreprise,admin');
    Route::delete('/offres/{offre}', [OffreController::class, 'destroy'])->middleware('role:entreprise,admin');

    // Candidatures
    Route::post('/offres/{offre}/candidatures', [CandidatureController::class, 'store'])->middleware('role:candidat');
    Route::get('/candidatures', [CandidatureController::class, 'index']);
    Route::put('/candidatures/{candidature}/statut', [CandidatureController::class, 'updateStatut'])->middleware('role:entreprise,admin');

    // Entreprises : profil géré par son propriétaire ou l'admin
    Route::post('/entreprises', [EntrepriseController::class, 'store'])->middleware('role:entreprise,admin');
    Route::put('/entreprises/{entreprise}', [EntrepriseController::class, 'update'])->middleware('role:entreprise,admin');
    Route::delete('/entreprises/{entreprise}', [EntrepriseController::class, 'destroy'])->middleware('role:entreprise,admin');

    // Compétences : écriture réservée à l'admin
    Route::post('/competences', [CompetenceController::class, 'store'])->middleware('role:admin');
    Route::put('/competences/{competence}', [CompetenceController::class, 'update'])->middleware('role:admin');
    Route::delete('/competences/{competence}', [CompetenceController::class, 'destroy'])->middleware('role:admin');

    // Utilisateurs et statistiques : admin uniquement
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{user}', [UserController::class, 'show']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
        Route::get('/stats', [UserController::class, 'stats']);
    });
});
