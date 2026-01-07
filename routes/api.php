<?php

use App\Http\Controllers\DemandeAchatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipementsController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\SitesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('sites', SitesController::class);
Route::apiResource('/equipements', EquipementsController::class);
Route::apiResource('/personnels', PersonnelController::class);
// Route::apiResource('suivi_affectation', SuiviAffectationController::class);
Route::post('/auth/register', [AuthController::class, 'register'])->name('user.register');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::prefix('da')->group(function () {
    Route::get('next-number', [DemandeAchatController::class, 'nextNumber']);
    Route::post('/', [DemandeAchatController::class, 'store']);
    Route::get('/', [DemandeAchatController::class, 'index']);
    Route::get('{id}', [DemandeAchatController::class, 'show']);
});

