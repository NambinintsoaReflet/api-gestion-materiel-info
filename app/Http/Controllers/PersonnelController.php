<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePersonnelRequest;
use App\Models\Personnel;
use Illuminate\Http\Request;

class PersonnelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Personnel::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'nom_personnel'      => 'required|string|max:255',
            'fonction_personnel' => 'required|string|max:255',
            'service'            => 'required|string|max:255',
            'poste'              => 'required|string|max:255',
            'matricule'          => 'required|string|max:100',
            'site'               => 'required|string|max:255',
            'telephone'          => 'nullable|string|max:50',
            'email'              => 'nullable|email|max:255',
        ]);

        // Création
        $personnel = Personnel::create($validated);

        return response()->json($personnel, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Personnel $personnel)
    {
        // Grâce au route model binding,
        // si le personnel n’existe pas → 404 automatique
        return response()->json($personnel, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePersonnelRequest $request, Personnel $personnel)
    {
        $validated = $request->validated();

        $personnel->update($validated);

        return response()->json([
            'message' => 'Personnel mis à jour avec succès',
            'data'    => $personnel
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personnel $personnel)
    {
        $personnel->delete();

        return response()->json(['message' => 'Personnel supprimé avec succès'], 200);
    }
}
