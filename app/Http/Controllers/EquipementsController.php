<?php
namespace App\Http\Controllers;

use App\Models\Equipements;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
        return Equipements::select(
            'id',
            'type',
            'marque',
            'model',
            'site',
            'quantity',
            'etat'
        )
            ->orderBy('id', 'DESC')
            ->get();
    }

    /**
     * Création d'un équipement
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'demande_achat_id' => 'nullable|exists:demandes_achat,id',
            'dateReception'    => 'required|date',
            'type'             => 'required|string|max:255',
            'marque'           => 'nullable|string|max:255',
            'site'             => 'nullable|string|max:255',
            'model'            => 'nullable|string|max:255',
            'numeroSerie'      => 'nullable|string|max:255',
            'quantity'         => 'required|integer|min:1',
            'description'      => 'nullable|string',
            'config'           => 'nullable|string', // 🔥 pour caractéristiques dynamiques
            'etat'             => 'nullable|string|max:255',
        ]);

        $fields['user_id'] = Auth::id();

        $equipement = Equipements::create($fields);

        return response()->json([
            'status' => 'created',
            'data'   => $equipement,
        ], 201);
    }

    /**
     * Affiche un équipement
     */
    public function show(Equipements $equipement)
    {
        return response()->json([
            'status' => 'success',
            'data'   => $equipement->load(['demandeAchat', 'user']),
        ]);
    }

    // Récupère les statistiques par site (HITA1, HITA2, HITA TANA)
    public function statsParSite()
    {
        try {
            // On force l'utilisation du chemin complet pour DB pour éviter les soucis d'import
            $stats = Equipements::select('site', DB::raw('count(*) as total'))
                ->groupBy('site')
                ->get();

            return response()->json([
                'status' => 'success',
                'data'   => $stats,
            ]);
        } catch (\Exception $e) {
            // Si ça plante, on affiche l'erreur réelle au lieu d'une 500 vide
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    /**
     * Mise à jour d'un équipement
     */
    public function update(Request $request, Equipements $equipement)
    {
        $fields = $request->validate([
            'demande_achat_id' => 'nullable|exists:demandes_achat,id',
            'dateReception'    => 'required|date',
            'type'             => 'required|string|max:255',
            'marque'           => 'nullable|string|max:255',
            'site'             => 'nullable|string|max:255',
            'model'            => 'nullable|string|max:255',
            'numeroSerie'      => 'nullable|string|max:255',
            'quantity'         => 'required|integer|min:1',
            'description'      => 'nullable|string',
            'config'           => 'nullable|string',
            'etat'             => 'nullable|string|max:255',
        ]);

        $equipement->update($fields);

        return response()->json([
            'status' => 'updated',
            'data'   => $equipement,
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
            'message' => 'Équipement supprimé avec succès',
        ]);
    }
}
