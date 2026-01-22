<?php
namespace App\Http\Controllers;

use App\Http\Requests\UpdateMouvementArticlesRequest;
use App\Models\Article;
use App\Models\MouvementArticles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MouvementArticlesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return MouvementArticles::with('article')
            ->orderBy('dateReception', 'desc') // Tri par date de réception
            ->orderBy('created_at', 'desc')    // Sécurité : tri par date de création si même date de réception
            ->get();
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_article'       => 'required|exists:articles,id',
            'quantity'         => 'required|integer|min:1',
            'dateReception'    => 'required|date',
            'site'             => 'required|string',
            'type'             => 'required|string',
            'affectation'      => 'nullable|string',
            'demande_achat_id' => 'nullable',
        ]);

        try {
            return DB::transaction(function () use ($validated) {
                // 1. Déterminer la colonne de stock
                $siteNettoye  = strtoupper(trim($validated['site']));
                $colonneStock = match ($siteNettoye) {
                    'HITA1'     => 'stock_hita1',
                    'HITA2'     => 'stock_hita2',
                    'HITA TANA' => 'stock_tana', // Vérifie bien si c'est stock_tana ou stock_tanan
                    default     => null,
                };

                if (! $colonneStock) {
                    throw new \Exception("Le site '$siteNettoye' n'est pas reconnu.");
                }

                // 2. Récupérer l'article
                $article = Article::lockForUpdate()->findOrFail($validated['id_article']);

                // 3. Mise à jour de la table Article (Stock)
                if ($validated['type'] === 'entrée stock') {
                    $article->increment($colonneStock, $validated['quantity']);
                } else {
                    if ($article->$colonneStock < $validated['quantity']) {
                        throw new \Exception("Stock insuffisant sur $siteNettoye (Disponible: " . $article->$colonneStock . ")");
                    }
                    $article->decrement($colonneStock, $validated['quantity']);
                }

                // 4. Création manuelle du mouvement pour éviter les erreurs de mapping
                $mouvement                   = new MouvementArticles();
                $mouvement->id_article       = $validated['id_article'];
                $mouvement->quantity         = $validated['quantity'];
                $mouvement->dateReception    = $validated['dateReception'];
                $mouvement->site             = $validated['site'];
                $mouvement->type             = $validated['type'];
                $mouvement->affectation      = $validated['affectation'];
                $mouvement->demande_achat_id = $validated['demande_achat_id'];

                // On sauvegarde réellement
                $mouvement->save();

                // 5. Vérification de sécurité finale
                if (! $mouvement->id_article) {
                    throw new \Exception("Erreur : Les données n'ont pas été persistées correctement.");
                }

                return response()->json([
                    'status'  => 'success',
                    'message' => 'Stock mis à jour et mouvement enregistré !',
                    'data'    => $mouvement,
                ], 201);
            });
        } catch (\Exception $e) {
            return response()->json([
                'status'        => 'error',
                'error_message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(MouvementArticles $mouvementArticles)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMouvementArticlesRequest $request, MouvementArticles $mouvementArticles)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MouvementArticles $mouvementArticles)
    {
        //
    }
}
