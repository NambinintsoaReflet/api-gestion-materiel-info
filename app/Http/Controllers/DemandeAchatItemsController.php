<?php

namespace App\Http\Controllers;

use App\Models\DemandeAchat;
use App\Models\DemandeAchatItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemandeAchatItemsController extends Controller
{
    /**
     * Met à jour les statuts des items d'une DA
     */
    public function updateItems(Request $request, $daId)
    {
        // Validation des données reçues du frontend
        $data = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:demande_achat_items,id',
            'items.*.status' => 'required|integer|in:0,1,2', // 0: Attente, 1: Acheté, 2: Refusé
            'items.*.motif_refus' => 'nullable|string',
            'items.*.date_facture' => 'nullable|date',
            'items.*.date_bc' => 'nullable|date',
            'items.*.num_bc' => 'nullable|string',
            'items.*.categorie' => 'required|string',
            'items.*.prix_unitaire' => 'nullable|numeric',
            'items.*.remise' => 'nullable|numeric',
            'items.*.tva' => 'nullable|numeric',
            'items.*.frais_livraison' => 'nullable|numeric',
            'items.*.fournisseur' => 'nullable|string'
        ]);

        return DB::transaction(function () use ($data, $daId) {
            // 1. Mise à jour de chaque item
            foreach ($data['items'] as $itemData) {
                DemandeAchatItem::where('id', $itemData['id'])
                    ->where('demande_achat_id', $daId) // Sécurité supplémentaire
                    ->update([
                        'status' => $itemData['status'],
                        'motif_refus' => $itemData['status'] == 2 ? ($itemData['motif_refus'] ?? null) : null,
                    ]);
            }

            // 2. Optionnel : Recalcul du statut global de la DA
            $da = DemandeAchat::with('items')->findOrFail($daId);
            $total = $da->items->count();
            $traites = $da->items->filter(fn($i) => $i->status > 0)->count();

            // Si tout est traité, on peut marquer la DA comme terminée (statut 2)
            if ($total > 0 && $traites === $total) {
                $da->update(['status' => 2]);
            }

            return response()->json([
                'message' => 'Statuts mis à jour avec succès',
                'items' => $da->items
            ]);
        });
    }
}