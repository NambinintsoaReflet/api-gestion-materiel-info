<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MouvementArticles extends Model
{
    /** @use HasFactory<\Database\Factories\MouvementArticlesFactory> */
    use HasFactory;

    protected $fillable = [
        'id_article',
        'demande_achat_id',
        'quantity',
        'dateReception',
        'site',
        'type',
        'affectation',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class, 'id_article');
    }
}
