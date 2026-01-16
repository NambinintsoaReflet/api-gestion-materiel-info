<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeAchatItem extends Model
{
    protected $fillable = [
        'libelle',
        'quantite',
        'unite',
        'emplacement',
        'status',
        'motif_refus',
        'date_facture',
        'date_bc',
        'categorie',
        'num_bc',
        'prix_unitaire',
        'remise',
        'tva',
        'frais_livraison',
        'fournisseur'
    ];

    public function demandeAchat()
    {
        return $this->belongsTo(DemandeAchat::class);
    }
}
