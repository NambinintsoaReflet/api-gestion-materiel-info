<?php

namespace App\Http\Controllers;

use App\Models\Sites;
use Illuminate\Http\Request;

class SitesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Retourne tous les sites sous forme de JSON
        return response()->json(Sites::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des champs requis
        $fields = $request->validate([
            'nom_site'     => 'required|max:255',
            'adresse_site' => 'required|max:255',
            'contact_site' => 'required|max:255',
        ]);

        // Création du site
        $site = Sites::create($fields);

        // Retourne le site créé avec le code de statut 201 (Created)
        return response()->json($site, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Sites $site)
    {
        // Si le site n'est pas trouvé, retourne une erreur 404
        if (!$site) {
            return response()->json(['error' => 'Site non trouvé'], 404);
        }

        // Retourne le site spécifique sous forme de JSON
        return response()->json($site);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sites $site)
    {
        // Si le site n'est pas trouvé, retourne une erreur 404
        if (!$site) {
            return response()->json(['error' => 'Site non trouvé'], 404);
        }

        // Validation des champs requis
        $fields = $request->validate([
            'nom_site'     => 'required|max:255',
            'adresse_site' => 'required|max:255',
            'contact_site' => 'required|max:255',
        ]);

        // Mise à jour du site
        $site->update($fields);

        // Retourne le site mis à jour avec un code de statut 200 (OK)
        return response()->json($site);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sites $site)
    {
        // Si le site n'est pas trouvé, retourne une erreur 404
        if (!$site) {
            return response()->json(['error' => 'Site non trouvé'], 404);
        }

        // Supprime le site
        $site->delete();

        // Retourne une réponse de succès avec le code de statut 200 (OK)
        return response()->json(['message' => 'Site supprimé avec succès'], 200);
    }
}
