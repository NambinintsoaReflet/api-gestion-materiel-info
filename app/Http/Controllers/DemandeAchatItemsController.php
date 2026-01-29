<?php
namespace App\Http\Controllers;

use App\Models\DemandeAchat;
use App\Models\DemandeAchatItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemandeAchatItemsController extends Controller
{
public function index()
{
    return DemandeAchatItem::where('demande_achat_items.status', 1)
        // Jointure avec la table parente 'demandes_achat'
        ->join('demandes_achat', 'demande_achat_items.demande_achat_id', '=', 'demandes_achat.id')

        // On sélectionne tout de l'item et tout de la demande d'achat
        // Note : On peut spécifier des alias si des colonnes portent le même nom (ex: created_at)
        ->select(
            'demande_achat_items.*', 
            'demandes_achat.numero_da',
            'demandes_achat.date_da',
            'demandes_achat.demandeur',
        )
        ->orderByDesc('demande_achat_items.id')
        ->get();
}

    /**
     * Met à jour les statuts des items d'une DA
     */
    public function updateItems(Request $request, $daId)
    {
        // 1. Validation (reste inchangée, elle est correcte)
        $data = $request->validate([
            'items'                   => 'required|array',
            'items.*.id'              => 'required|exists:demande_achat_items,id',
            'items.*.status'          => 'required|integer|in:0,1,2',
            'items.*.motif_refus'     => 'nullable|string',
            'items.*.date_facture'    => 'nullable|date',
            'items.*.date_bc'         => 'nullable|date',
            'items.*.num_bc'          => 'nullable|string',
            'items.*.categorie'       => 'required|string',
            'items.*.prix_unitaire'   => 'nullable|numeric',
            'items.*.remise'          => 'nullable|numeric',
            'items.*.tva'             => 'nullable|numeric',
            'items.*.frais_livraison' => 'nullable|numeric',
            'items.*.fournisseur'     => 'nullable|string',
            'items.*.etat_materiel'   => 'nullable|string',
        ]);

        return DB::transaction(function () use ($data, $daId) {
            // 2. Mise à jour de CHAQUE champ reçu
            foreach ($data['items'] as $itemData) {
                DemandeAchatItem::where('id', $itemData['id'])
                    ->where('demande_achat_id', $daId)
                    ->update([
                        'status'          => $itemData['status'],
                        'categorie'       => $itemData['categorie'],
                        'prix_unitaire'   => $itemData['prix_unitaire'] ?? 0,
                        'remise'          => $itemData['remise'] ?? 0,
                        'tva'             => $itemData['tva'] ?? null,
                        'frais_livraison' => $itemData['frais_livraison'] ?? 0,
                        'fournisseur'     => $itemData['fournisseur'] ?? null,
                        'etat_materiel'   => $itemData['etat_materiel'] ?? null,
                        'num_bc'          => $itemData['num_bc'] ?? null,
                        'date_bc'         => $itemData['date_bc'] ?? null,
                        'date_facture'    => $itemData['date_facture'] ?? null,
                        // Si refusé (status 2), on garde le motif, sinon on l'efface
                        'motif_refus'     => $itemData['status'] == 2 ? ($itemData['motif_refus'] ?? null) : null,
                    ]);
            }

            // 3. Recalcul du statut global de la DA
            $da      = DemandeAchat::with('items')->findOrFail($daId);
            $total   = $da->items->count();
            $traites = $da->items->filter(fn($i) => $i->status > 0)->count();

            if ($total > 0 && $traites === $total) {
                $da->update(['status' => 2]);
            }

            return response()->json([
                'message' => 'Mise à jour réussie',
                'items'   => $da->items,
            ]);
        });
    }
}
