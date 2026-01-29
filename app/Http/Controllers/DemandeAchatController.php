<?php
namespace App\Http\Controllers;

use App\Models\DemandeAchat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemandeAchatController extends Controller
{
    public function nextNumber()
    {
        $lastDA = DemandeAchat::orderByDesc('id')->first();

        $next = $lastDA
            ? intval(substr($lastDA->numero_da, -3)) + 1
            : 1;

        return response()->json([
            'numeroDA' => "DA" . str_pad($next, 3, '0', STR_PAD_LEFT),
        ]);
    }

    public function index()
    {
        return DemandeAchat::with('items')->orderByDesc('id')->get();
    }

    public function listDa()
    {
        return DemandeAchat::with(['items:id,demande_achat_id,status'])->orderByDesc('id')->get();
    }

    public function show($id)
    {
        $da = DemandeAchat::with('items')->findOrFail($id);

        return response()->json($da);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'numeroDA'            => 'required|unique:demandes_achat,numero_da',
            'dateDa'              => 'required|date',
            'site'                => 'required|string',
            'status'              => 'integer',
            'demandeur'           => 'required|string',
            'items'               => 'required|array|min:1',
            'items.*.libelle'     => 'required|string',
            'items.*.quantite'    => 'required|integer|min:1',
            'items.*.categorie'   => 'required|string',
            'items.*.unite'       => 'required|string',
            'items.*.status'      => 'required|integer|in:0,1,2',
            'items.*.emplacement' => 'required|string',
            'items.*.projet'      => 'required|string',
        ]);

        return DB::transaction(function () use ($data) {

            $da = DemandeAchat::create([
                'numero_da' => $data['numeroDA'],
                'date_da'   => $data['dateDa'],
                'site'      => $data['site'],
                'status'    => $data['status'] ?? 0,
                'demandeur' => $data['demandeur'],
            ]);

            foreach ($data['items'] as $item) {
                $da->items()->create($item);
            }

            return response()->json($da->load('items'), 201);
        });
    }

    public function getRapportAchats()
    {
        try {
            $rapport = DB::table('demande_achat_items')
            // Jointure avec les articles pour la désignation
                ->join('equipements', 'demande_achat_items.demande_achat_id', '=', 'equipements.id')
            // Jointure avec la demande d'achat pour les infos globales (DA, BC, Demandeur, etc.)
                ->join('demandes_achat', 'demande_achat_items.demande_achat_id', '=', 'demandes_achat.id')
                ->select(
                    'equipements.type as designation',
                    'demande_achat_items.quantite',
                    'demandes_achat.date_da',
                    'demandes_achat.demandeur',
                    'demandes_achat.numero_da',
                    'demande_achat_items.num_bc',
                    'demande_achat_items.date_facture',
                    'demande_achat_items.prix_unitaire',
                    'demande_achat_items.fournisseur',
                    'demande_achat_items.remise',
                    'demande_achat_items.frais_livraison'
                )
                ->orderBy('demandes_achat.date_da', 'desc')
                ->get();

            return response()->json($rapport, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Erreur lors de la récupération du rapport',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
