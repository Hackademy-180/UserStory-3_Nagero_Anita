<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class ArticleController extends Controller
{
    public function index()
    {
        Paginator::useBootstrapFive();
        $articles = Article::where('is_accepted', true)
            ->orderBy('created_at', 'desc')
            ->paginate(6);
        return view('articles.index', compact('articles'));
    }

    public function byCategory(Category $category)
    {
        Paginator::useBootstrapFive();
        $articles = $category->articles()
            ->where('is_accepted', true)
            ->orderBy('created_at', 'desc')
            ->paginate(6);
        return view('articles.byCategory', compact('articles', 'category'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|min:3',
            'price'       => 'required|numeric',
            'description' => 'required|min:3',
            'category_id' => 'required',
        ]);

        Article::create([
            'title'       => $request->title,
            'price'       => $request->price,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'user_id'     => 1,
        ]);

        return redirect()->route('article.index')->with('success', 'Articolo creato con successo!');
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }
}
