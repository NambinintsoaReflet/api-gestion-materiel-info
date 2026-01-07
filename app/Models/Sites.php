<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sites extends Model
{
    /** @use HasFactory<\Database\Factories\SitesFactory> */
    use HasFactory;

    protected $fillable = [
        'nom_site',
        'adresse_site',
        'contact_site',
    ];
}
