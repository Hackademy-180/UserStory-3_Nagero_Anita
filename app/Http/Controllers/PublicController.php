<?php

namespace App\Http\Controllers;

use App\Models\Article;

class PublicController extends Controller
{

// HOMEPAGE a mostrare gli annunci
   public function homepage()
    {
        $articles = Article::latest()->take(6)->get();
        return view('welcome', compact('articles'));
    }
    


    
    // AGGIUNTA AI: Questo è il metodo che ti dava errore!
    // Mostra tutti gli annunci accettati (US#2)
    public function index()
    {
        // $articles = Article::where('is_accepted', true)->latest()->paginate(12);

        $articles = Article::latest()->paginate(12);
        return view('articles.index', compact('articles')); // Punta a articles/index.blade.php
    }

    // Dettaglio di un singolo annuncio (US#2)
    public function show(Article $article)
    {
        return view('articles.show', compact('article')); // Punta a articles/show.blade.php
    }

    // Filtro per categoria (US#2)
    public function category(Category $category)
    {
        $articles = $category->articles()->where('is_accepted', true)->latest()->paginate(12);
        return view('articles.index', compact('articles', 'category'));
    }
  
}
