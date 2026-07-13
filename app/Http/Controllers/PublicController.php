<?php

namespace App\Http\Controllers;

use App\Models\Article;

class PublicController extends Controller
{
    public function home()
    {
        // Mostro solo gli articoli accettati, dal più recente
        $articles = Article::where('is_accepted', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return view('homepage', compact('articles'));
    }
}
