<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeAchat extends Model
{
    protected $table = 'demandes_achat';

    protected $fillable = [
        'numero_da',
        'date_reception',
        'site',
        'status',
        'demandeur'
    ];

    public function items()
    {
        return $this->hasMany(DemandeAchatItem::class);
    }
}
