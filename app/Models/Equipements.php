<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipements extends Model
{
    use HasFactory;

    protected $fillable = [
        'demande_achat_id',
        'user_id',
        'dateReception',
        'type',
        'marque',
        'site',
        'model',
        'numeroSerie',
        'quantity',
        'description',
        'config',
        'etat',
    ];


    public function demandeAchat()
    {
        return $this->belongsTo(DemandeAchat::class, 'demande_achat_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
