<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class ArticleController extends Controller implements HasMiddleware
{
    /**
     * Middleware per proteggere la creazione degli articoli
     */
    public static function middleware(): array
    {
        return [
            new Middleware('auth', only: ['create']),
        ];
    }

    /**
     * Mostra la lista di tutti gli articoli
     */
    public function index()
    {
        // Recupera gli articoli più recenti
        $articles = Article::latest()->paginate(10);

        // Restituisce la vista "article.index"
        return view('article.index', compact('articles'));
    }

    /**
     * Mostra il form di creazione di un articolo
     */
    public function create()
    {
        return view('article.create');
    }

    public function homepage(){
        $articles = Article::take(6)->orderBy('created_at', 'desc')->get();
        return view('welcome', compact('articles'));
     }




    /**
     * Mostra il dettaglio di un singolo articolo
     */
    public function show(Article $article)
    {
        return view('article.show', compact('article'));
    }

    /**
     * Mostra gli articoli filtrati per categoria
     */
   public function byCategory(Category $category)
{
    $articles = $category->articles->where('is_accepted', true);
    return view('article.byCategory', compact('articles', 'category'));
}





}
