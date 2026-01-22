<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    /** @use HasFactory<\Database\Factories\ArticleFactory> */
    use HasFactory;

    protected $fillable = [
        'id_article',
        'designation',
        'unite',
        'stock_min',
        'stock_hita1',
        'stock_hita2',
        'stock_tana',
    ];
}
