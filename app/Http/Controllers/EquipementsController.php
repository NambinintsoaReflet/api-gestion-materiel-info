<?php

namespace App\Http\Controllers;

use App\Models\Equipements;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class EquipementsController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show']),
        ];
    }

    /**
     * Liste des équipements
     */
    public function index()
    {
        $equipements = Equipements::with(['demandeAchat', 'user'])->orderBy('id', 'DESC')->get();
        return response()->json([
            'status' => 'success',
            'data'   => $equipements
        ]);
    }

    /**
     * Création d'un équipement
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'demande_achat_id' => 'nullable|exists:demandes_achats,id',
            'dateReception'    => 'required|date',
            'type'             => 'required|string|max:255',
            'marque'           => 'nullable|string|max:255',
            'site'             => 'required|string|max:255',
            'model'            => 'required|string|max:255',
            'numeroSerie'      => 'required|string|max:255',
            'quantity'         => 'required|integer|min:1',
            'description'      => 'nullable|string',
            'config'           => 'nullable|string', // 🔥 pour caractéristiques dynamiques
        ]);

        $fields['user_id'] = Auth::id();

        $equipement = Equipements::create($fields);

        return response()->json([
            'status' => 'created',
            'data'   => $equipement
        ], 201);
    }

    /**
     * Affiche un équipement
     */
    public function show(Equipements $equipement)
    {
        return response()->json([
            'status' => 'success',
            'data'   => $equipement->load(['demandeAchat', 'user'])
        ]);
    }

    /**
     * Mise à jour d'un équipement
     */
    public function update(Request $request, Equipements $equipement)
    {
        $fields = $request->validate([
            'demande_achat_id' => 'nullable|exists:demandes_achats,id',
            'dateReception'    => 'required|date',
            'type'             => 'required|string|max:255',
            'marque'           => 'nullable|string|max:255',
            'site'             => 'required|string|max:255',
            'model'            => 'required|string|max:255',
            'numeroSerie'      => 'required|string|max:255',
            'quantity'         => 'required|integer|min:1',
            'description'      => 'nullable|string',
            'config'           => 'nullable|string',
        ]);

        $equipement->update($fields);

        return response()->json([
            'status' => 'updated',
            'data'   => $equipement
        ]);
    }

    /**
     * Suppression
     */
    public function destroy(Equipements $equipement)
    {
        $equipement->delete();

        return response()->json([
            'status'  => 'deleted',
            'message' => 'Équipement supprimé avec succès'
        ]);
    }
}
