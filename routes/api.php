<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\AgenceController;
use App\Http\Controllers\API\TrajetController;
use App\Http\Controllers\API\ReservationController;
use App\Http\Controllers\API\PaiementController;
use App\Http\Controllers\API\BilletController;
use App\Http\Controllers\API\AvisController;
use App\Http\Controllers\API\VoyageurController;
use App\Http\Controllers\API\AdministrationController;
use Illuminate\Support\Facades\Route;

// Route pour l'erreur 401 (évite la redirection vers /login)
Route::any('/login', function () {
    return response()->json(['message' => 'Non authentifié.'], 401);
})->name('login');

// Routes publiques
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Toutes les ressources
    Route::apiResource('agences', AgenceController::class);
    Route::apiResource('trajets', TrajetController::class);
    Route::apiResource('reservations', ReservationController::class);
    Route::apiResource('paiements', PaiementController::class);
    Route::apiResource('billets', BilletController::class);
    Route::apiResource('avis', AvisController::class);
    Route::apiResource('voyageurs', VoyageurController::class);
    Route::apiResource('administrations', AdministrationController::class);
});