<?php
namespace App\Http\Controllers;

use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function nextNumber()
    {
        $lastArticle = Article::orderByDesc('id')->first();

        $next = $lastArticle
            ? intval(substr($lastArticle->id_article, -3)) + 1
            : 1;

        return response()->json([
            'numeroArticle' => "A" . str_pad($next, 3, '0', STR_PAD_LEFT),
        ]);
    }
    
    public function index()
    {
        return Article::get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'id_article'  => 'required|unique:articles,id_article',
            'designation' => 'required',
            'unite'       => 'nullable',
            'stock_min'   => 'nullable|integer',
            'stock_hita1' => 'nullable|integer',
            'stock_hita2' => 'nullable|integer',
            'stock_tana'  => 'nullable|integer',
        ]);

        // 2. Création de l'instance
        $article = Article::create($validated);

        // 3. RETOURNER L'OBJET (Important : ne pas faire return $article->save())
        // On force une réponse JSON avec un code 201 (Created)
        return response()->json($article, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        //
    }
}
