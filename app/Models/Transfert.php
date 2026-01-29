<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transfert extends Model
{
    /** @use HasFactory<\Database\Factories\TransfertFactory> */
    use HasFactory;

    protected $fillable = [
        'id_materiel',
        'date_envoi',
        'date_reception',
        'quantite',
        'status',
        'destination',
    ];
}
