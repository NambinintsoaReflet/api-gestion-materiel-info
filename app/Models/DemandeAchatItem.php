<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeAchatItem extends Model
{
    protected $fillable = [
        'libelle',
        'quantite',
        'unite',
        'emplacement'
    ];

    public function demandeAchat()
    {
        return $this->belongsTo(DemandeAchat::class);
    }
}
