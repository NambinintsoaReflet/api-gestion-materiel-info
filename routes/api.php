<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DemandeAchatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DemandeAchatItemsController;
use App\Http\Controllers\EquipementsController;
use App\Http\Controllers\MouvementArticlesController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\SitesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('sites', SitesController::class);

// Equipements
Route::get('equipements/stats-sites', [EquipementsController::class, 'statsParSite']);
Route::apiResource('/equipements', EquipementsController::class);



Route::apiResource('/personnels', PersonnelController::class);
// Route::apiResource('suivi_affectation', SuiviAffectationController::class);
Route::post('/auth/register', [AuthController::class, 'register'])->name('user.register');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::prefix('da')->group(function () {
    Route::get('list-da', [DemandeAchatController::class, 'listDa']);
    Route::get('next-number', [DemandeAchatController::class, 'nextNumber']);
    Route::post('/', [DemandeAchatController::class, 'store']);
    Route::get('/', [DemandeAchatController::class, 'index']);
    Route::get('{id}', [DemandeAchatController::class, 'show']);
    Route::put('{id}/update-items', [DemandeAchatItemsController::class, 'updateItems']);
});

Route::get('/demande-achat-items', [DemandeAchatItemsController::class, 'index']);

Route::get('/articles', [ArticleController::class, 'index']);
Route::post('/articles', [ArticleController::class, 'store']);
Route::get('/article/next-number', [ArticleController::class, 'nextNumber']);
Route::get('/mouvement-articles', [MouvementArticlesController::class, 'index']);
Route::post('/mouvement-articles', [MouvementArticlesController::class, 'store']);
Route::get('/rapport-achats', [DemandeAchatController::class, 'getRapportAchats']);
